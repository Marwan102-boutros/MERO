<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/public">
    @include('admin.css');
    <style>
        .body-title {
            text-align: center;
            font: size 25px;
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        <div class="row p-0 m-0 proBanner" id="proBanner">

        </div>
        <!-- partial:partials/_sidebar.html -->
        @include('admin.sidebar');
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_navbar.html -->
            @include('admin.header');
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-6">
                            @if(session()->has('message'))
                            <div class="alert alert-info">
                                {{session()->get('message')}}
                            </div>
                            @endif

                            <h2 class="body-title">Add Product's Details for {{$product->title}}</h2>

                            <form action="{{ url('/add_pro_details', $product->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="catagory"> Size:</label>
                                    <select name="p_size" id="" class="form-control text-light">
                                        <option value="">Select Size</option>
                                        @foreach($sizedata as $size1)
                                        <option value="{{$size1->id}}">{{$size1->type}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="desc"> Price:</label>
                                    <input type="text" class="form-control text-light" name="p_price"
                                        placeholder="Enter price" id="desc">
                                </div>
                                <div class="form-group">
                                    <label for="desc"> Quantity:</label>
                                    <input type="text" class="form-control text-light" name="p_quan"
                                        placeholder="Enter quantity" id="desc">
                                </div>
                                <div class="form-group">
                                    <label for="desc"> Discount:</label>
                                    <input type="text" class="form-control text-light" name="p_discount"
                                        placeholder="Enter discount" id="desc">
                                </div>


                                <div class="form-group">
                                    <label for="catagory"> Color:</label>
                                    <select name="p_color" id="" class="form-control text-light">
                                        <option value="">Select Color</option>
                                        @foreach($colors as $color1)
                                        <option value="{{$color1->id}}">{{$color1->color_name}}</option>
                                        @endforeach
                                    </select>
                                </div>





                                <button type="submit" class="btn btn-primary">
                                    Add Variant
                                </button>
                            </form>
                            <br>
                            <br>
                        </div>
                        <!-- pro data -->
                        <div class="col">
                            <div class="box py-5">
                                <h4 style="font-size:30px;">
                                    <span style="color:red;">
                                        Product title:</span>{{$product->title}}

                                </h4>
                                <hr>
                                <h6>
                                    <span style="color:blue;font-size:20px;"> Descreption : <br></span>
                                </h6>
                                <p> {{$product->desc}}</p>

                                <hr>
                                <div class="img-box">
                                    <img src="product/{{$product->image}}" alt="">
                                </div>


                                <br>

                            </div>


                        </div>
                        <!-- end pro data -->
                    </div>
                    <h1 class="body-title">
                        Details Data
                    </h1>
                    <form action="{{url('/generate_variants', $product->id)}}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Select Sizes:</label>
                            <select name="sizes[]" class="form-control text-light" multiple required>
                                @foreach($sizedata as $size1)
                                <option value="{{$size1->id}}">{{$size1->type}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Select Colors:</label>
                            <select name="colors[]" class="form-control text-light" multiple required>
                                @foreach($colors as $color1)
                                <option value="{{$color1->id}}">{{$color1->color_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Price:</label>
                            <input type="number" name="price" class="form-control text-light" required>
                        </div>

                        <div class="form-group">
                            <label>Quantity per Variant:</label>
                            <input type="number" name="quantity" class="form-control text-light" required>
                        </div>

                        <div class="form-group">
                            <label>Discount %:</label>
                            <input type="number" name="discount" class="form-control text-light" min="0" max="100">
                        </div>

                        <button type="submit" class="btn btn-success">
                            Generate Variants
                        </button>
                    </form>
                    <form action="{{url('add_product_image',$product->id)}}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <input type="file"
                            name="images[]"
                            multiple
                            class="form-control text-light">

                        <button type="submit"
                            class="btn btn-success mt-2">
                            Add Gallery Image
                        </button>

                    </form>
                    <!-- images -->
                    <div class="row mt-4">

                        @foreach($gallery as $img)

                        <div class="col-md-2 text-center mb-3">

                            <img src="{{asset('product_gallery/'.$img->image)}}"
                                style="
                width:100px;
                height:100px;
                object-fit:cover;
                border-radius:10px;
             ">

                            <br><br>

                            <form class="d-inline" method="post" action="{{url('delete_product_image',$img->id)}}">@csrf<button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete image?')">
                                Delete
                            </button></form>

                        </div>

                        @endforeach

                    </div>
                    <table class="table table-stripped text-light">
                        <tr>
                            <td>Size</td>
                            <td>Discount</td>
                            <td>Quantity</td>
                            <td>Price</td>
                            <td>Color</td>
                            <td>Variant Image</td>
                            <td>Actions</td>
                        </tr>
                        @foreach($pro_details as $data )
                        <tr>
                            @foreach($sizedata as $size_data)
                            @if($data->size==$size_data->id)
                            <td>{{$size_data->type}}</td>
                            @endif
                            @endforeach
                            <td>{{$data->discount}}</td>
                            <td>{{$data->quantity}}</td>
                            <td>{{$data->price}}</td>

                            @foreach($colors as $color_data)
                            @if($data->color==$color_data->id)

                            <td>{{$color_data->color_name}}</td>
                            @endif
                            @endforeach
<td>
    @if($data->variant_image)
        <img src="{{ asset('variant_images/' . $data->variant_image) }}"
             alt="Variant Image"
             style="width:70px;height:70px;object-fit:cover;border-radius:6px;">
    @else
        <span class="text-warning">No image</span>
    @endif
</td>

                            <td>
    <form action="{{ url('/upload_variant_image', $data->id) }}"
          method="POST"
          enctype="multipart/form-data"
          style="margin-bottom:8px;">

        @csrf

        <input type="file"
               name="variant_image"
               accept="image/*"
               class="form-control mb-2"
               required>

        <button type="submit" class="btn btn-primary btn-sm">
            Upload Image
        </button>
    </form>

    <form class="d-inline" method="post" action="{{ url('delete_pro_detail', $data->id) }}">@csrf<button type="submit" onclick="return confirm('Delete this variant?')"
       
       class="btn btn-danger btn-sm">
        Delete
    </button></form>
</td>

                        </tr>
                        @endforeach
                    </table>
                    <hr>

<h3 class="mt-4">Color Galleries</h3>

@foreach($colors as $colorItem)

    <div class="card p-3 mb-3">

        <h5>
            {{ $colorItem->color_name }}
        </h5>

        <form action="{{ url('/upload_color_gallery') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <input type="hidden"
                   name="product_id"
                   value="{{ $product->id }}">

            <input type="hidden"
                   name="color_id"
                   value="{{ $colorItem->id }}">

            <div class="form-group">
                <label>Select Images</label>

                <input type="file"
                       name="images[]"
                       multiple
                       class="form-control">
            </div>

            <button type="submit"
                    class="btn btn-success">
                Upload Gallery
            </button>

        </form>
<!-- show  color gallery -->
        @php
    $galleryImages = \App\Models\VariantImage::where(
        'product_id',
        $product->id
    )
    ->where(
        'color_id',
        $colorItem->id
    )
    ->orderBy('sort_order')
    ->get();
@endphp

@if($galleryImages->count())

    <div class="row mt-3">

        @foreach($galleryImages as $galleryImage)

            <div class="col-md-2 text-center mb-3">

                <img
                    src="{{ asset('variant_galleries/'.$galleryImage->image) }}"
                    style="
                        width:100%;
                        height:120px;
                        object-fit:cover;
                        border-radius:8px;
                    ">

                <form class="d-inline" method="post" action="{{ url('delete_variant_gallery_image', $galleryImage->id) }}">@csrf<button type="submit" onclick="return confirm('Delete image?')"
                    class="btn btn-danger btn-sm mt-2">

                    Delete

                </button></form>

            </div>

        @endforeach

    </div>

@endif

    </div>

@endforeach
                </div>
            </div>
        </div>
        <!-- partial -->
        <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    @include('admin.script');

    <!-- End custom js for this page -->
</body>

</html>