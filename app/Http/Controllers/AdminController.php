<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\catagory;
use App\Models\products;
use App\Models\order;
use App\Models\Cat_post;
use App\Models\Post;
use App\Models\size;
use App\Models\color;
use App\Models\pro_details;
use App\Models\ProductImage;
use App\Models\VariantImage;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use Illuminate\Support\Facades\Mail;

use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Services\Checkout;
use Notification;
use App\Notifications\SendEmailNotification;




class AdminController extends Controller
{
    // View Catagory 
    public function __construct(private Checkout $checkout)
    {
        $this->middleware(['auth', 'can:access-admin']);
        // Uploaded files must be validated before moving them under public/.
        $this->middleware(function ($request, $next) {
            foreach (\Illuminate\Support\Arr::dot($request->allFiles()) as $field => $file) {
                if ($request->route()->getActionMethod() !== 'import_products_excel') {
                    validator(['image' => $file], ['image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096'])->validate();
                }
            }
            return $next($request);
        });
    }

    public function view_catagory()
    {
        $data = catagory::all();
        return view('admin.Catagory', compact('data'));
    }
    // delete catagory
    public function delete_catagory($id)
    {
        $data = catagory::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('message', 'catagory are deleted');
    }


    // view product 

    public function view_product()
    {
        $catagory = catagory::all();
        $size = size::all();
        return view('admin.product', compact('catagory', 'size'));
    }

    // Add Product

    public function add_product(Request $request)
    {
        $request->validate([
            'p_title' => 'required',
            'p_desc' => 'required',
            'p_catagory' => 'required',
            'p_price' => 'required|numeric|min:0',
            'p_discount' => 'nullable|numeric|min:0|max:100',
            'p_quan' => 'required|integer|min:0',
            'p_image' => 'required|image'
        ]);

        $p_data = new products;

        $p_data->title = $request->p_title;
        $p_data->desc = $request->p_desc;
        $p_data->catagory = $request->p_catagory;
        $p_data->price = $request->p_price;
        $p_data->discount = $request->p_discount;
        $p_data->quan = $request->p_quan;

        $image = $request->p_image;
        $image_name = $image->hashName();
        $image->move(public_path('product'), $image_name);

        $p_data->image = $image_name;

        $p_data->save();

        return redirect()->back()->with('message', 'New product added successfully');
    }

    // import products

    public function import_products()
    {
        return view('admin.import_products');
    }


    // import products excel


    public function import_products_excel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:20480',
        ]);

        $file = $request->file('file');

        $allowedExtensions = [
            'xlsx',
            'xls',
            'csv',
        ];

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        if (!in_array($extension, $allowedExtensions)) {
            return redirect()
                ->back()
                ->withErrors([
                    'file' => 'Only XLSX, XLS, and CSV files are allowed.',
                ]);
        }

        $import = new ProductsImport();

        Excel::import($import, $file);

        $failures = $import->failures();

        if ($failures->isNotEmpty()) {
            $errorMessages = [];

            foreach ($failures as $failure) {
                $errorMessages[] =
                    'Row ' . $failure->row() . ': ' .
                    implode(', ', $failure->errors());
            }

            return redirect()
                ->back()
                ->withErrors($errorMessages);
        }

        return redirect()
            ->back()
            ->with(
                'message',
                'Products imported successfully.'
            );
    }


    // export products excel

    public function export_products_excel()
    {
        return Excel::download(
            new ProductsExport(),
            'products_' . now()->format('Y-m-d_H-i-s') . '.xlsx'
        );
    }


    //  download products template

    public function download_products_template()
    {
        $filePath = public_path(
            'templates/products_import_template.xlsx'
        );

        if (!file_exists($filePath)) {
            return redirect()->back()->withErrors([
                'template' => 'Products import template was not found.',
            ]);
        }

        return response()->download(
            $filePath,
            'products_import_template.xlsx'
        );
    }

    // add pro details

    public function add_pro_details(Request $request, $id)
    {
        $request->validate([
            'p_size' => 'required',
            'p_color' => 'required',
            'p_price' => 'required|numeric|min:0',
            'p_quan' => 'required|integer|min:0',
            'p_discount' => 'nullable|numeric|min:0|max:100',
        ]);

        $exists = pro_details::where('pro_id', $id)
            ->where('size', $request->p_size)
            ->where('color', $request->p_color)
            ->first();

        if ($exists) {
            return redirect()->back()->with('message', 'This variant already exists');
        }

        $data = new pro_details;
        $data->pro_id = $id;
        $data->size = $request->p_size;
        $data->color = $request->p_color;
        $data->price = $request->p_price;
        $data->quantity = $request->p_quan;
        $data->discount = $request->p_discount;
        $data->save();

        return redirect()->back()->with('message', 'Variant added successfully');
    }


    // upload variant image

    public function upload_variant_image(Request $request, $id)
    {
        $request->validate([
            'variant_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $variant = pro_details::findOrFail($id);

        // Get all variants with the same product and color
        $sameColorVariants = pro_details::where('pro_id', $variant->pro_id)
            ->where('color', $variant->color)
            ->get();

        // Store old image names before updating
        $oldImages = $sameColorVariants
            ->pluck('variant_image')
            ->filter()
            ->unique();

        $image = $request->file('variant_image');

        $imageName = time()
            . '_product_' . $variant->pro_id
            . '_color_' . $variant->color
            . '.' . $image->extension();

        $image->move(
            public_path('variant_images'),
            $imageName
        );

        // Apply the same image to all variants with the same color
        pro_details::where('pro_id', $variant->pro_id)
            ->where('color', $variant->color)
            ->update([
                'variant_image' => $imageName,
                'updated_at' => now(),
            ]);

        // Remove old unused images
        foreach ($oldImages as $oldImage) {

            $stillUsed = pro_details::where(
                'variant_image',
                $oldImage
            )->exists();

            if (!$stillUsed) {

                $oldImagePath = public_path(
                    'variant_images/' . $oldImage
                );

                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
        }

        return redirect()->back()->with(
            'message',
            'Image applied to all variants with the same color.'
        );
    }


    // upload color gallery


    public function upload_color_gallery(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'color_id' => 'required|exists:colors,id',
            'images' => 'required',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $lastSortOrder = VariantImage::where('product_id', $request->product_id)
            ->where('color_id', $request->color_id)
            ->max('sort_order');

        $sortOrder = $lastSortOrder ? $lastSortOrder + 1 : 1;

        foreach ($request->file('images') as $image) {

            $imageName = time()
                . '_' . uniqid()
                . '_product_' . $request->product_id
                . '_color_' . $request->color_id
                . '.' . $image->extension();

            $image->move(
                public_path('variant_galleries'),
                $imageName
            );

            VariantImage::create([
                'product_id' => $request->product_id,
                'color_id' => $request->color_id,
                'image' => $imageName,
                'sort_order' => $sortOrder,
            ]);

            $sortOrder++;
        }

        return redirect()->back()->with(
            'message',
            'Color gallery images uploaded successfully.'
        );
    }


    // delete variant gallery image

    public function delete_variant_gallery_image($id)
    {
        $image = VariantImage::findOrFail($id);

        $path = public_path(
            'variant_galleries/' . $image->image
        );

        if (file_exists($path)) {
            unlink($path);
        }

        $image->delete();

        return redirect()->back()->with(
            'message',
            'Gallery image deleted successfully.'
        );
    }

    // delete pro detail

    public function delete_pro_detail($id)
    {
        $detail = pro_details::findOrFail($id);

        if ($detail) {
            $detail->delete();
        }

        return redirect()->back()->with('message', 'Variant deleted successfully');
    }

    // pro_details

    public function pro_details($id)
    {
        $product = products::findOrFail($id);

        $sizedata = size::all();

        $colors = color::all();

        $pro_details = pro_details::where('pro_id', $id)->get();

        $gallery = ProductImage::where('product_id', $id)->get();

        return view(
            'admin.pro_details',
            compact(
                'product',
                'sizedata',
                'colors',
                'pro_details',
                'gallery'
            )
        );
    }





    // Generate Variants

    public function generate_variants(Request $request, $id)
    {
        $request->validate([
            'sizes' => 'required|array',
            'colors' => 'required|array',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);

        foreach ($request->sizes as $size_id) {
            foreach ($request->colors as $color_id) {

                $exists = pro_details::where('pro_id', $id)
                    ->where('size', $size_id)
                    ->where('color', $color_id)
                    ->first();

                if (!$exists) {
                    $variant = new pro_details;
                    $variant->pro_id = $id;
                    $variant->size = $size_id;
                    $variant->color = $color_id;
                    $variant->price = $request->price;
                    $variant->quantity = $request->quantity;
                    $variant->discount = $request->discount;
                    $variant->save();
                }
            }
        }

        return redirect()->back()->with('message', 'Variants generated successfully');
    }


    // add product image


    public function add_product_image(Request $request, $id)
    {
        $request->validate([
            'images.*' => 'required|image'
        ]);

        foreach ($request->images as $image) {

            $image_name = time() . '_' . uniqid() . '.' . $image->extension();

            $image->move(public_path('product_gallery'), $image_name);

            $gallery = new ProductImage();

            $gallery->product_id = $id;
            $gallery->image = $image_name;


            $gallery->save();
        }

        return redirect()->back()
            ->with('message', 'Images added successfully');
    }




    //   delete product image


    public function delete_product_image($id)
    {
        $image = ProductImage::findOrFail($id);

        if ($image) {
            $image->delete();
        }

        return redirect()->back();
    }

    // show add post cat

    public function show_add_post_cat()
    {
        return view('admin.add_cat');
    }

    //  add post cat 

    public function add_post_cat(Request $request)
    {
        $cat_post = new cat_post;
        $cat_post->cat_name = $request->cat_name;
        $cat_post->description = $request->cat_desc;

        $image = $request->cat_image;
        $image_name = $image->hashName();
        $request->cat_image->move(public_path('post'), $image_name);
        $cat_post->image = $image_name;
        $cat_post->save();
        return redirect()->back()->with('message', 'new cat are added');
    }

    // show post cat

    public function show_post_cat()
    {
        $postcat = Cat_post::all();
        return view('admin.show_postcat', compact('postcat'));
    }

    //  delete postcat 

    public function delete_postcat($id)
    {
        $data = Cat_post::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('message', ('Post is deleted'));
    }

    //  update post cat update_postcat

    public function update_postcat($id)
    {
        $catpost = Cat_post::findOrFail($id);

        return view("admin.update_catpost", compact('catpost'));
    }

    // final update catpost 

    public function update_catpost_confirm(Request $request, $id)
    {
        $up_data = Cat_post::findOrFail($id);

        $up_data->cat_name = $request->new_name;
        $up_data->description = $request->new_desc;


        $image = $request->new_image;
        if ($image) {
            $image_name = $image->hashName();
            $request->new_image->move(public_path('post'), $image_name);
            $up_data->image = $image_name;
        } else {
            $up_data->image = $request->old_image;
        }
        $up_data->save();
        return redirect()->back()->with('message', ' catpost are updated');
    }

    // add post

    public function add_post()
    {
        $catagory = Cat_post::all();
        return view('admin.add_post', compact('catagory'));
    }

    // save add post

    public function add_post_data(Request $request)
    {
        $post = new post();
        $post->post_name = $request->post_name;
        $post->post_small_desc = $request->post_small_desc;
        $post->post_opject = $request->p_post;
        $post->p_cat = $request->p_cat;

        $postimage = $request->p_image;

        $postimage_name = $postimage->hashName();
        $request->p_image->move(public_path('post'), $postimage_name);
        $post->post_image = $postimage_name;

        $postfimage = $request->p_image_featured;

        $postimagef_name = $postfimage->hashName();
        $request->p_image_featured->move(public_path('post'), $postimagef_name);
        $post->post_image_featured = $postimagef_name;

        $post->save();
        return redirect()->back()->with('message', ' Post is Added');
    }

    // Show all blog posts in Admin Dashboard
    public function show_post()
    {
        // Get all posts
        $post = Post::all();

        // Get all post categories
        $catpost = Cat_post::all();

        return view('admin.show_post', compact('post', 'catpost'));
    }
    // delete post 

    public function delete_post($id)
    {
        $data = Post::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('message', ('Post is deleted'));
    }



    //  update post

    public function update_post($id)
    {
        $upost = Post::findOrFail($id);
        $cpost = Cat_post::all();

        return view("admin.update_post", compact('upost', 'cpost'));
    }


    // final update post

    public function update_post_confirm(Request $request, $id)
    {
        $up_pdata = Post::findOrFail($id);

        $up_pdata->post_name = $request->new_name;
        $up_pdata->post_small_desc = $request->new_desc;
        // Update post category
        $up_pdata->p_cat = $request->up_catagory;
        // Update the full post content
        $up_pdata->post_opject = $request->new_post_content;
        $image = $request->new_image;

        if ($image) {
            $image_name = $image->hashName();
            $request->new_image->move(public_path('post'), $image_name);
            $up_pdata->post_image = $image_name;
        } else {
            $up_pdata->post_image = $request->old_image;
        }

        // Update featured image if a new one was selected
        $featured_image = $request->new_featured_image;

        if ($featured_image) {
            $featured_image_name = $featured_image->hashName();

            $featured_image->move(public_path('post'), $featured_image_name);

            $up_pdata->post_image_featured = $featured_image_name;
        }

        $up_pdata->save();

        return redirect()->back()->with('message', 'Post is updated');
    }




    // show product

    public function show_product()
    {
        $product = products::all();
        $size = size::all();
        return view('admin.show_product', compact('product', 'size'));
    }

    //  delete product

    public function delete_product($id)
    {
        $data = products::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('message', ('product is deleted'));
    }

    // update product


    public function update_product($id)
    {
        $product = products::findOrFail($id);
        $catagory = catagory::all();
        return view("admin.update_product", compact('product', 'catagory'));
    }


    // update product final


    public function update_pro_confirm(Request $request, $id)
    {
        $request->validate([
            'up_title'=>'required|string|max:255', 'up_desc'=>'required|string|max:255',
            'up_catagory'=>'required|string|max:255', 'up_quan'=>'required|integer|min:0',
            'up_price'=>'required|numeric|min:0', 'up_discount'=>'nullable|numeric|min:0|max:100',
        ]);
        $up_data = products::findOrFail($id);
        $up_data->title = $request->up_title;
        $up_data->desc = $request->up_desc;
        $up_data->catagory = $request->up_catagory;
        $up_data->quan = $request->up_quan;
        $up_data->price = $request->up_price;
        $up_data->discount = $request->up_discount;
        $image = $request->up_image;
        if ($image) {
            $image_name = $image->hashName();
            $request->up_image->move(public_path('product'), $image_name);
            $up_data->image = $image_name;
        }
        $up_data->save();
        return redirect()->back()->with('message', ' product are updated');
    }


    // Bulk Admin Product Actions

    public function bulk_product_action(Request $request)
    {
        if (!$request->product_ids) {
            return redirect()->back()->with('message', 'No products selected');
        }

        if ($request->action == 'delete') {
            products::whereIn('id', $request->product_ids)->delete();
        }

        if ($request->action == 'discount') {
            $request->validate([
                'discount_value' => 'required|numeric|min:0|max:100'
            ]);

            products::whereIn('id', $request->product_ids)
                ->update(['discount' => $request->discount_value]);
        }

        if ($request->action == 'clear_discount') {
            products::whereIn('id', $request->product_ids)
                ->update(['discount' => null]);
        }

        if ($request->action == 'out_stock') {
            products::whereIn('id', $request->product_ids)
                ->update(['quan' => 0]);
        }

        if ($request->action == 'update_stock') {

            $request->validate([
                'stock_value' => 'required|integer|min:0'
            ]);

            products::whereIn('id', $request->product_ids)
                ->update([
                    'quan' => $request->stock_value
                ]);
        }
        return redirect()->back()->with('message', 'Bulk action completed successfully');
    }






    // catagories
    public function add_catagory(Request $request)
    {
        $data = new catagory;
        $data->catagory_name = $request->catagory_name;
        $data->save();

        return redirect()->back()->with('message', 'new catagory are added');
    }


    public function order()
    {
        $data = order::all();
        return view("admin.order", compact('data'));
    }

    public function delivered($id)
    {

        $this->checkout->transition($id, true);
        return redirect()->back();
    }

    public function print_pdf($id)
    {
        $order = order::findOrFail($id);
        $pdf = PDF::loadview('admin.pdf', compact('order'));
        return $pdf->download('order_detailes.pdf');
    }

    //send_email

    public function send_email($id)
    {
        $order = order::findOrFail($id);

        return view('admin.email_info', compact('order'));
    }

    // send_user_email

    public function send_user_email(Request $request, $id)
    {
        $order = order::findOrFail($id);
        $details = [
            'greeting' => $request->greeting,
            'firstline' => $request->firstline,
            'body' => $request->body,
            'button' => $request->button,
            'url' => $request->url,
            'lastline' => $request->lastline,

        ];
        Notification::send($order, new SendEmailNotification($details));
        return redirect()->back();
    }

    // search admin order

    public function searchdata(Request $request)
    {
        $search = $request->sparam;
        $data = order::where('name', 'like', "%$search%")->orwhere('product_title', 'like', "%$search%")->orwhere('price', 'like', "%$search%")->orwhere('phone', 'like', "%$search%")
            ->get();
        return view("admin.order", compact('data'));
    }


    // orders actions manag
    public function admin_bulk_orders(Request $request)
    {
        $request->validate(['order_ids'=>'required|array', 'order_ids.*'=>'integer', 'action'=>'required|in:delivered,canceled']);
        foreach ($request->order_ids as $id) {
            $this->checkout->transition($id, $request->action === 'delivered');
        }
        return back()->with('message', 'Selected orders updated');
    }
}
