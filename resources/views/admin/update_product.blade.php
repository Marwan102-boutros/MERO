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
             
                    <div class="col-6 offset-3">
                        @if(session()->has('message'))
                        <div class="alert alert-info">
                            {{session()->get('message')}}
                        </div>
                        @endif
                        <h2 class="body-title">Update Product</h2>
                        <form action="{{url('/update_pro_confirm',$product->id )}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="title"> Title:</label>
                                <input type="text" value="{{$product->title}}" class="form-control text-dark" name="up_title"
                                    placeholder="Enter title" id="title">
                            </div>
                            <div class="form-group">
                                <label for="desc"> Description</label>
                                <input type="text" value="{{$product->desc}}" class="form-control text-dark" name="up_desc"
                                    placeholder="Enter desc" id="desc">
                            </div>


                            <div class="form-group">
                                <label for="quan"> Quantity:</label>
                                <input type="text" value="{{$product->quan}}" class="form-control text-dark" name="up_quan"
                                    placeholder="Enter quan" id="quan">
                            </div>
                            <div class="form-group">
                                <label for="price"> Price:</label>
                                <input type="text" value="{{$product->price}}" class="form-control text-dark" name="up_price"
                                    placeholder="Enter Price" id="price">
                            </div>
                            <div class="form-group">
                                <label for="discount"> Discount:</label>
                                <input type="text" value="{{$product->discount}}" class="form-control text-dark" name="up_discount"
                                    placeholder="Enter discount" id="discount">
                            </div>
                            <div class="form-group">
                                <label for="catagory"> Catagory:</label>
                                <select name="up_catagory" id="" class="form-control text-light">
                                    <option value="{{$product->catagory}}">{{$product->catagory}}</option>
                                    @foreach($catagory as $cat)
                                    <option value="{{$cat->catagory_name}}">{{$cat->catagory_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="desc"> Current Tmage:</label>
                                <img src="product/{{$product->image}}" name="#"
                                   style="width:200px;height:200px;border-radius:100px;">
                            </div>

                            <div class="form-group">
                                <label for="image"> Image:</label>
                                <input type="file" value="{{$product->image}}" class="form-control text-dark" name="up_image"
                                    placeholder="Enter image" id="image">
                            </div>

                            <button type="submit" class="btn btn-primary" >Update Products</button>
                        </form>
                        <br>
                        <br>
                    </div>
                    <h1 class="body-title">
                        Products Data
                    </h1>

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