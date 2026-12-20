<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\StripeGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    private $buyer;
    private $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->buyer = User::factory()->create();
        $this->admin = User::factory()->create(['usertybe'=>1]);
    }

    /** @dataProvider pages */
    public function test_pages($path, $role)
    {
        if ($role) $this->actingAs($this->$role);
        $this->get($path)->assertOk();
    }

    public function pages()
    {
        foreach (['/','/pro','/product_detailes/1','/product_detailes/2','/sort_products?sort=high_low',
            '/filter_category/Shirts','/sort_home_products?sort=low_high','/filter_price?min_price=23',
            '/search_product?search=Shirt','/live_search?search=Shirt','/contact','/post_cat'] as $url) yield $url => [$url,null];
        foreach (['/show_cart','/show_order','/redirect'] as $url) yield $url => [$url,'buyer'];
        foreach (['/redirect','/order','/show_product','/pro_details/2','/view_catagory','/view_product','/show_post_cat','/import_products'] as $url) yield 'admin'.$url => [$url,'admin'];
    }

    public function test_demo_and_access()
    {
        $this->seed();
        $this->assertDatabaseCount('products', 12);
        $this->get('/order')->assertRedirect('/login');
        $this->actingAs($this->buyer)->get('/order')->assertForbidden();
        $this->post('/delete_product/1')->assertForbidden();
        $this->get('/delete_product/1')->assertStatus(405);
        $this->get('/cash_order')->assertStatus(405);
        $this->get('/live_search?search=Classic')->assertSee('Classic Shirt');
        $this->get('/product_detailes/2')->assertSee('Original');
    }

    public function test_cart_ownership_and_cancellation()
    {
        $this->actingAs($this->buyer);
        $this->post('/add_cart/2')->assertSessionHasErrors();
        $this->post('/add_cart/2',['variant_id'=>1,'uquan'=>3])->assertRedirect();
        $this->post('/add_cart/2',['variant_id'=>1,'uquan'=>3])->assertSessionHasErrors();
        $this->assertDatabaseHas('carts',['p_quan'=>3]);
        $this->actingAs($this->admin)->post('/remove_cart/1')->assertNotFound();
        $this->post('/update_cart_quan/1',['new_quan'=>1])->assertNotFound();
        $this->actingAs($this->buyer)->post('/cash_order')->assertRedirect('/show_order');
        $this->assertDatabaseHas('pro_details',['id'=>1,'quantity'=>2]);
        $this->actingAs($this->admin)->post('/cancel_order/1')->assertNotFound();
        $this->actingAs($this->buyer)->post('/cancel_order/1')->assertRedirect();
        $this->post('/cancel_order/1')->assertRedirect();
        $this->assertDatabaseHas('products',['id'=>2,'quan'=>15]);
        $this->assertDatabaseHas('pro_details',['id'=>1,'quantity'=>5]);
        $this->actingAs($this->admin)->post('/delivered/1');
        $this->assertDatabaseHas('orders',['delivery_status'=>'Canceled']);
    }

    public function test_cash_order_pdf_revenue_and_review()
    {
        $this->actingAs($this->buyer);
        $review = ['product_id'=>3,'rating'=>5];
        $this->post('/submit_review',$review);
        $this->assertDatabaseCount('reviews',0);
        $this->post('/add_cart/3',['uquan'=>2,'price'=>1]);
        $this->post('/update_cart_quan/1',['new_quan'=>3]);
        $this->get('/show_cart')->assertOk();
        $this->post('/cash_order')->assertRedirect('/show_order');
        $this->assertDatabaseHas('orders',['price'=>'22.4','quantity'=>'3']);
        $this->get('/show_order')->assertOk();
        $this->actingAs($this->admin)->get('/order')->assertOk();
        $this->post('/delivered/1')->assertRedirect();
        $this->get('/redirect')->assertViewHas('total_revenue',67.2);
        $this->get('/print_pdf/1')->assertOk()->assertHeader('content-type','application/pdf');
        $this->actingAs($this->buyer)->post('/submit_review',$review);
        $this->assertDatabaseCount('reviews',1);
        $this->post('/delete_selected_orders',['order_ids'=>[1]]);
        $this->assertDatabaseCount('orders',1);
    }

    public function test_stock_failure_rolls_back_whole_order()
    {
        $this->actingAs($this->buyer)->post('/add_cart/1');
        $this->post('/add_cart/3');
        DB::table('products')->where('id',3)->update(['quan'=>0]);
        $this->post('/cash_order')->assertSessionHasErrors();
        $this->assertDatabaseHas('products',['id'=>1,'quan'=>15]);
        $this->assertDatabaseCount('orders',0);
        $this->assertDatabaseCount('carts',2);
    }

    public function test_stripe_checks_owner_total_and_duplicate_return()
    {
        $gateway = $this->mock(StripeGateway::class);
        $session = (object) ['id'=>'cs_test_demo','client_reference_id'=>$this->buyer->id,
            'url'=>'https://example.test/checkout','status'=>'complete','payment_status'=>'paid',
            'currency'=>'usd','amount_total'=>1];
        $gateway->shouldReceive('create')->once()->with(4400,$this->buyer->id)->andReturn($session);
        $gateway->shouldReceive('retrieve')->twice()->andReturn($session);
        $return = '/stripe_success?session_id=cs_test_demo';
        $this->actingAs($this->buyer)->get($return)->assertNotFound();
        $this->post('/add_cart/1',['uquan'=>2]);
        $this->post('/stripe',['all'=>1])->assertRedirect($session->url);
        $this->post('/cash_order')->assertSessionHasErrors();
        $this->actingAs($this->admin)->get($return)->assertNotFound();
        $this->actingAs($this->buyer)->get($return)->assertForbidden();
        $this->assertDatabaseCount('orders',0);
        $session->amount_total = 4400;
        $this->get($return)->assertRedirect('/show_order');
        $this->get($return)->assertRedirect('/show_order');
        $this->assertDatabaseCount('orders',1);
        $this->assertDatabaseCount('carts',0);
        $this->assertDatabaseHas('products',['id'=>1,'quan'=>13]);
    }

    public function test_expired_payment_restores_reserved_stock_once()
    {
        $gateway = $this->mock(StripeGateway::class);
        $session = (object) ['id'=>'cs_test_expired', 'client_reference_id'=>$this->buyer->id,
            'url'=>'https://example.test/checkout','status'=>'expired','payment_status'=>'unpaid'];
        $gateway->shouldReceive('create')->once()->andReturn($session);
        $gateway->shouldReceive('retrieve')->once()->andReturn($session);
        $this->actingAs($this->buyer)->post('/add_cart/1');
        $this->post('/stripe')->assertRedirect($session->url);
        $this->assertDatabaseHas('products',['id'=>1,'quan'=>14]);
        $this->artisan('payments:sync')->assertExitCode(0);
        $this->artisan('payments:sync')->assertExitCode(0);
        $this->assertDatabaseHas('products',['id'=>1,'quan'=>15]);
        $this->assertDatabaseCount('orders',0);
        $this->assertDatabaseCount('carts',1);
    }
}
