<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\catagory;
use App\Models\products;
use App\Models\cart;
use App\Models\order;
use App\Models\Cat_post;
use App\Models\Post;
use App\Models\size;
use App\Models\color;
use App\Models\pro_details;
use App\Models\ProductImage;
use App\Models\VariantImage;
use Illuminate\Support\Facades\DB;
use App\Services\Checkout;
use App\Models\comment;
use App\Models\reply;
use App\Models\Review;
use Illuminate\Support\Facades\Mail;



class HomeController extends Controller
{
    public function __construct(private Checkout $checkout)
    {
        $this->middleware('auth')->only([
            'redirect','submit_review','show_cart','add_cart','remove_cart','update_cart_quan',
            'cash_order','stripe','stripeSuccess','stripeCancel','show_order','cancel_order',
            'delete_selected_orders','add_comment','add_reply',
        ]);
    }

    public function sort_home_products()
    {
        return $this->index();
    }

    public function index()
    {
        $query = products::query();
        if (in_array(request('sort'), ['low_high','high_low'], true)) {
            $query->orderByRaw('CAST(price AS DECIMAL(12,2)) '.(request('sort') === 'low_high' ? 'ASC' : 'DESC'));
        }
        $products = $query->orderBy('id')->paginate(3)->withQueryString();
        $p_details = pro_details::all();
        $comment = comment::all();
        $reply = reply::all();
        $reply_one = reply::paginate(1);
        $reply_count = reply::all()->count();
        $size = size::all();
        $cart_count = 0;
        $catagories = catagory::all();

        if (Auth::id()) {
            $cart_count = cart::where('user_id', Auth::id())->count();
        }
        return view('front.userpage', compact('products', 'comment', 'reply', 'reply_one', 'reply_count', 'size', 'p_details', 'cart_count', 'catagories'));
    }


    // redirect function
    public function redirect()
    {
        $usertybe = Auth::user()->usertybe;
        if ($usertybe == '1') {
            $total_product = products::all()->count();

            $total_order = order::all()->count();
            $total_user = User::all()->count();

            // Unit prices are stored per line. Count only settled sales.
            $total_revenue = order::whereRaw("lower(payment_status) = 'paid' AND lower(delivery_status) != 'canceled'")
                ->get()->sum(fn ($row) => round($row->price * 100) * $row->quantity) / 100;
            $total_processing = order::whereRaw("lower(delivery_status) = 'processing'")->count();
            $total_delivery = order::whereRaw("lower(delivery_status) = 'delivered'")->count();

            return view('admin/home', compact('total_product', 'total_order', 'total_user', 'total_revenue', 'total_processing', 'total_delivery'));
        } else {
            return $this->index();
        }
    }

    // show product detailes


    public function product_detailes($id)
    {
        $p_details = pro_details::where('pro_id', $id)->get();

        $p_details_first = pro_details::where('pro_id', $id)->first();

        $products = products::findOrFail($id);

        $size = size::all();

        $color = color::all();

        $gallery = ProductImage::where('product_id', $id)->get();
        $reviews = Review::with('user')
            ->where('product_id', $id)
            ->latest()
            ->get();

        $averageRating = Review::where('product_id', $id)
            ->avg('rating');

        $reviewCount = Review::where('product_id', $id)
            ->count();
        $ratingDistribution = [];

        for ($i = 5; $i >= 1; $i--) {
            $count = Review::where('product_id', $id)
                ->where('rating', $i)
                ->count();

            $percentage = $reviewCount > 0
                ? round(($count / $reviewCount) * 100)
                : 0;

            $ratingDistribution[$i] = [
                'count' => $count,
                'percentage' => $percentage,
            ];
            $canReview = false;

            if (Auth::check()) {
                $canReview = order::where('user_id', Auth::id())
                    ->where('product_id', $id)
                    ->whereRaw('LOWER(delivery_status) = ?', ['delivered'])
                    ->exists();
            }
        }
        $userReview = null;

        if (Auth::check()) {
            $userReview = Review::where('product_id', $id)
                ->where('user_id', Auth::id())
                ->first();
        }
        //color Galleries

        $colorGalleries = VariantImage::where('product_id', $id)
            ->orderBy('color_id')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('color_id');


        return view(
            "front.product_detailes",
            compact(
                'products',
                'size',
                'p_details',
                'p_details_first',
                'color',
                'gallery',
                'reviews',
                'averageRating',
                'reviewCount',
                'ratingDistribution',
                'canReview',
                'userReview',
                'colorGalleries',

            )
        );
    }

    // submit review

    public function submit_review(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $hasDeliveredOrder = order::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->whereRaw('LOWER(delivery_status) = ?', ['delivered'])
            ->exists();

        if (!$hasDeliveredOrder) {
            return redirect()->back()->with(
                'message',
                'You can review this product only after receiving your order.'
            );
        }

        Review::updateOrCreate(
            [
                'product_id' => $request->product_id,
                'user_id' => Auth::id(),
            ],
            [
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );
        return redirect()->back()->with('message', 'Review submitted successfully');
    }

    // show cart 

    public function show_cart()
    {
        $id = Auth::user()->id;
        $cart = cart::where('user_id', '=', $id)->get();
        $pending = DB::table('checkouts')->where('user_id', $id)->where('status','pending')->first();
        return view("front.show_cart", compact('cart','pending'));
    }

    public function remove_cart($id)
    {
        $this->checkout->change(Auth::user(), $id, null, 0, 'remove');
        return back()->with('message', 'Item removed.');
    }

    public function update_cart_quan(Request $request, $id)
    {
        $request->validate(['new_quan' => 'required|integer|min:1|max:9999']);
        $this->checkout->change(Auth::user(), $id, null, $request->new_quan, 'update');
        return back()->with('message', 'Cart updated.');
    }

    public function pro()
    {
        $products = products::paginate(6);
        $p_details = pro_details::all();
        $size = size::all();

        $cart_count = 0;

        if (Auth::id()) {
            $cart_count = cart::where('user_id', Auth::id())->count();
        }

        return view('front.pro', compact('products', 'p_details', 'size', 'cart_count'));
    }

    //  sort products

    public function sort_products(Request $request)
    {
        $sort = $request->sort;

        if ($sort == 'low_high') {
            $products = products::orderByRaw('CAST(price AS DECIMAL(12,2)) asc')->paginate(6)->withQueryString();
        } elseif ($sort == 'high_low') {
            $products = products::orderByRaw('CAST(price AS DECIMAL(12,2)) desc')->paginate(6)->withQueryString();
        } else {
            $products = products::latest()->paginate(6)->withQueryString();
        }

        $p_details = pro_details::all();
        $size = size::all();

        $cart_count = 0;
        if (Auth::id()) {
            $cart_count = cart::where('user_id', Auth::id())->count();
        }

        return view('front.pro', compact('products', 'p_details', 'size', 'cart_count', 'sort'));
    }

    // price filter

    public function filter_price(Request $request)
    {
        $request->validate(['min_price'=>'nullable|numeric|min:0','max_price'=>'nullable|numeric|min:0']);
        $min = $request->min_price;
        $max = $request->max_price;

        $products = products::query();

        if ($min != null) {
            $products->where(DB::raw('CAST(price AS DECIMAL(12,2))'), '>=', $min);
        }

        if ($max != null) {
            $products->where(DB::raw('CAST(price AS DECIMAL(12,2))'), '<=', $max);
        }

        $products = $products->paginate(6)->withQueryString();

        $p_details = pro_details::all();
        $size = size::all();

        $cart_count = 0;
        if (Auth::id()) {
            $cart_count = cart::where('user_id', Auth::id())->count();
        }

        return view('front.pro', compact('products', 'p_details', 'size', 'cart_count', 'min', 'max'));
    }

    // search store

    public function search_product(Request $request)
    {
        $search = $request->search;

        $products = products::where('title', 'LIKE', "%{$search}%")
            ->orWhere('catagory', 'LIKE', "%{$search}%")
            ->paginate(6)->withQueryString();

        $p_details = pro_details::all();
        $size = size::all();

        $cart_count = 0;

        if (Auth::id()) {
            $cart_count = cart::where('user_id', Auth::id())->count();
        }

        return view('front.pro', compact(
            'products',
            'search',
            'size',
            'p_details',
            'cart_count'
        ));
    }

    // search index

    public function live_search(Request $request)
    {
        $search = $request->search;

        $products = products::where('title', 'LIKE', '%' . $search . '%')
            ->limit(5)
            ->get();

        return response()->json($products);
    }

    //  catagory filter

    public function filter_category($catagory)
    {
        $products = products::where('catagory', $catagory)->paginate(6)->withQueryString();
        $catagories = catagory::all();

        $p_details = pro_details::all();
        $size = size::all();

        $cart_count = 0;

        if (Auth::id()) {
            $cart_count = cart::where('user_id', Auth::id())->count();
        }

        return view('front.pro', compact(
            'products',
            'catagories',
            'catagory',
            'p_details',
            'size',
            'cart_count'
        ));
    }

    //  add to cart


    public function add_cart(Request $request, $id)
    {
        $request->validate(['uquan' => 'sometimes|integer|min:1|max:9999', 'variant_id' => 'nullable|integer|min:1']);
        $this->checkout->change(Auth::user(), $id, $request->variant_id, $request->uquan ?? 1, 'add');
        return back()->with('message', 'Product added to cart.');
    }

    public function cash_order()
    {
        $this->checkout->start(Auth::user(), false);
        return redirect('/show_order')->with('message', 'Order received.');
    }

    public function stripe()
    {
        return redirect()->away($this->checkout->start(Auth::user(), true));
    }

    public function stripeSuccess(Request $request)
    {
        $request->validate(['session_id' => 'required|string|max:255']);
        $state = $this->checkout->reconcile(Auth::id(), $request->session_id);
        return redirect($state === 'paid' ? '/show_order' : '/show_cart')->with('message', 'Payment: '.$state);
    }

    public function stripeCancel(Request $request)
    {
        $request->validate(['session_id' => 'required|string|max:255']);
        $state = $this->checkout->reconcile(Auth::id(), $request->session_id, true);
        return redirect('/show_cart')->with('message', 'Payment: '.$state);
    }

    public function show_order()
    {
        if (Auth::id()) {
            $user = Auth::user();
            $user_id = $user->id;
            $order = order::where('user_id', $user_id)->whereNull('hidden_at')
                ->latest()
                ->get();

            return view('front.show_order', compact('order'));
        } else {
            return redirect('login');
        }
    }

    // cancel order

    public function cancel_order($id)
    {
        $this->checkout->transition($id, false, Auth::id());
        return back();
    }

    public function delete_selected_orders(Request $request)
    {
        $request->validate(['order_ids' => 'required|array', 'order_ids.*' => 'integer']);
        order::whereIn('id', $request->order_ids)->where('user_id', Auth::id())
            ->whereIn('delivery_status', ['Canceled','Delivered'])->update(['hidden_at' => now()]);
        return back();
    }

    // comment
    public function add_comment(Request $request)
    {
        if (Auth::id()) {
            $request->validate(["comment"=>"required|string|max:255","post_id"=>"nullable|integer|exists:posts,id"]);
            $comment = new comment;
            $comment->name = Auth::user()->name;
            $comment->user_id = Auth::user()->id;
            $comment->comment = $request->comment;

            // Blog post ID - null for homepage comments
            $comment->post_id = $request->post_id;

            $comment->save();

            return redirect()->back();
        } else {
            return redirect('login');
        }
    }
    public function add_reply(Request $request)
    {
        if (Auth::id()) {
            $request->validate(["reply"=>"required|string|max:255","commentId"=>"required|integer|exists:comments,id"]);
            $reply = new reply;
            $reply->name = Auth::user()->name;
            $reply->user_id = Auth::user()->id;
            $reply->reply = $request->reply;
            $reply->comment_id = $request->commentId;

            $reply->save();
            return redirect()->back();
        } else {
            return redirect('login');
        }
    }


    //  blog function


    public function post_cat()
    {
        // Get all blog categories
        $cat_post = Cat_post::all();

        // Get all blog posts, newest first
        $posts = Post::orderBy('created_at', 'desc')->get();

        return view('front.cat_post', compact('cat_post', 'posts'));
    }
    // show post 
    // Show all posts that belong to a selected blog category
    public function show_post($id)
    {
        $post_data = Post::where('p_cat', $id)->get();

        return view('front.post', compact('post_data'));
    }

    // Show single blog post details
    public function post_details($id)
    {
        $post = Post::findOrFail($id);

        // Get comments for this blog post only
        $comment = comment::where('post_id', $id)
            ->latest()
            ->get();

        // Get replies for these comments
        $commentIds = $comment->pluck('id');

        $reply = reply::whereIn('comment_id', $commentIds)
            ->get();

        return view('front.post_details', compact('post', 'comment', 'reply'));
    }
    // contact

    public function contact()
    {
        return view('front.contact');
    }

    public function send_contact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        Mail::send([], [], function ($mail) use ($request) {
            $mail->to(config('mail.from.address'))
                ->replyTo($request->email, $request->name)
                ->subject('Contact Form: ' . $request->subject)
                ->setBody(
                    "Name: {$request->name}\n" .
                        "Email: {$request->email}\n\n" .
                        "Message:\n{$request->message}",
                    'text/plain'
                );
        });

        return redirect()->back()->with(
            'message',
            'Your message has been sent successfully.'
        );
    }
}
