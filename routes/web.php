<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GoogleController;
use App\Models\VariantImage;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index']);


Route::get('/redirect', [HomeController::class, 'redirect'])->middleware('auth', 'verified');


// google

Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
    

Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']) ->name('google.callback');
   

// Admin Controller Route
Route::get('/view_catagory', [AdminController::class, 'view_catagory']);
Route::post('/add_catagory', [AdminController::class, 'add_catagory']);


// delete catagory

Route::post('/delete_catagory/{id}', [AdminController::class, 'delete_catagory']);


// category filter


Route::get('/filter_category/{catagory}', [HomeController::class, 'filter_category']);



// Add product


// Add product page

Route::post('/add_product', [AdminController::class, 'add_product']);
Route::get('/view_product', [AdminController::class, 'view_product']);

// sort products

Route::get('/sort_products', [HomeController::class, 'sort_products']);

// sort home products

Route::get('/sort_home_products', [HomeController::class, 'sort_home_products']);

// price filter

Route::get('/filter_price', [HomeController::class, 'filter_price']);

// show product

Route::get('/show_product', [AdminController::class, 'show_product']);


// import products

Route::get('/import_products', [AdminController::class, 'import_products']);

Route::post('/import_products_excel', [AdminController::class, 'import_products_excel']);


// export products excel

Route::get('/export_products_excel', [AdminController::class, 'export_products_excel']);

    
   

//  download products template

Route::get('/download_products_template',[AdminController::class, 'download_products_template']);
    
    


// delete product

Route::post('/delete_product/{id}', [AdminController::class, 'delete_product']);


// delete pro detail

Route::post('/delete_pro_detail/{id}', [AdminController::class, 'delete_pro_detail']);

// update product

Route::get('/update_product/{id}', [AdminController::class, 'update_product']);

// update pro final

Route::post('/update_pro_confirm/{id}', [AdminController::class, 'update_pro_confirm']);


// Bulk Admin Product Actions

Route::post('/bulk_product_action', [AdminController::class, 'bulk_product_action']);


// upload color gallery

Route::post('/upload_color_gallery', [AdminController::class, 'upload_color_gallery']);


//delete variant gallery image

Route::post('/delete_variant_gallery_image/{id}',    [AdminController::class, 'delete_variant_gallery_image']);






// order

Route::get('/order', [AdminController::class, 'order']);

// show and cancel order

Route::get('/show_order', [HomeController::class, 'show_order']);

//  cancel order

Route::post('/cancel_order/{id}', [HomeController::class, 'cancel_order']);

// order actions

Route::post('/admin_bulk_orders', [AdminController::class, 'admin_bulk_orders']);

//select orders to delete

Route::post(
    '/delete_selected_orders',
    [HomeController::class, 'delete_selected_orders']
);


// search store

Route::get('/search_product', [HomeController::class, 'search_product']);

// search index

Route::get('/live_search', [HomeController::class, 'live_search']);


// comments 

Route::post('/add_comment', [HomeController::class, 'add_comment']);


// add reply 

Route::post('/add_reply', [HomeController::class, 'add_reply']);


//  posts and cat posts 

Route::get('/show_add_post_cat', [AdminController::class, 'show_add_post_cat']);

//  add cat 

Route::post('/add_post_cat', [AdminController::class, 'add_post_cat']);


// show post cat 

Route::get('/show_post_cat', [AdminController::class, 'show_post_cat']);

// add post 

Route::get('/add_post', [AdminController::class, 'add_post']);

// save add post 

Route::post('/add_post_data', [AdminController::class, 'add_post_data']);

// show posts 

Route::get('/show_post', [AdminController::class, 'show_post']);

//  delete post 

Route::post('/delete_post/{id}', [AdminController::class, 'delete_post']);

//  update post 

Route::get('/update_post/{id}', [AdminController::class, 'update_post']);

// final update post

Route::post('/update_post_confirm/{id}', [AdminController::class, 'update_post_confirm']);

// post cat 

Route::get('/post_cat', [HomeController::class, 'post_cat']);


//  delete postcat

Route::post('/delete_postcat/{id}', [AdminController::class, 'delete_postcat']);

// update post cat 

Route::get('/update_postcat/{id}', [AdminController::class, 'update_postcat']);

//  final update catpost 

Route::post('/update_catpost_confirm/{id}', [AdminController::class, 'update_catpost_confirm']);


// show post 

Route::get('/show_post/{id}', [HomeController::class, 'show_post']);

// Show single blog post details

Route::get('/post_details/{id}', [HomeController::class, 'post_details']);

// add details 

Route::get('/pro_details/{id}', [AdminController::class, 'pro_details']);


// add details*

Route::post('/add_pro_details/{id}', [AdminController::class, 'add_pro_details']);

// Generate Variants

Route::post('/generate_variants/{id}', [AdminController::class, 'generate_variants']);

// upload variant image

Route::post('/upload_variant_image/{id}', [AdminController::class, 'upload_variant_image']);

// submit review

Route::post('/submit_review', [HomeController::class, 'submit_review'])->middleware(['auth', 'verified']);


// add product image


Route::post('/add_product_image/{id}', [AdminController::class, 'add_product_image']);


// delete product image

Route::post('/delete_product_image/{id}', [AdminController::class, 'delete_product_image']);



//  delivered

Route::post('/delivered/{id}', [AdminController::class, 'delivered']);

//  pdf

Route::get('/print_pdf/{id}', [AdminController::class, 'print_pdf']);


// send_email
Route::get('/send_email/{id}', [AdminController::class, 'send_email']);

// send user email
Route::post('/send_user_email/{id}', [AdminController::class, 'send_user_email']);

// search
Route::get('/search', [AdminController::class, 'searchdata']);


// update pro


// product detailes

Route::get('/product_detailes/{id}', [HomeController::class, 'product_detailes']);


// add to cart 
Route::post('/add_cart/{id}', [HomeController::class, 'add_cart']);

// update cart quan
Route::post('/update_cart_quan/{id}', [HomeController::class, 'update_cart_quan']);



// show cart


Route::get('/show_cart', [HomeController::class, 'show_cart']);


// remove cart


Route::post('/remove_cart/{id}', [HomeController::class, 'remove_cart']);


//  cash order

Route::post('/cash_order', [HomeController::class, 'cash_order']);


// stripe 

Route::post('/stripe', [HomeController::class, 'stripe']);
Route::get('/stripe_success', [HomeController::class, 'stripeSuccess']);
Route::post('/stripe_cancel', [HomeController::class, 'stripeCancel']);
// Route::post('stripe/{all}',[HomeController::class, 'stripePost'])->name('stripe.post');

// products page 
Route::get('/pro', [HomeController::class, 'pro']);


// contact 

Route::get('/contact', [HomeController::class, 'contact']);


//  send contact

Route::post('/contact/send', [HomeController::class, 'send_contact'])->name('contact.send');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
