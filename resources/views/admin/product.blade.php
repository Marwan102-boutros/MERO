<!DOCTYPE html>
<html lang="en">

<head>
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
                        <h2 class="body-title">Add Product</h2>
                        <form action="{{url('/add_product')}}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="title">Title:</label>
                                <input type="text" class="form-control text-light" name="p_title"
                                    placeholder="Enter title" id="title" required>
                            </div>

                            <div class="form-group">
                                <label for="desc">Description:</label>
                                <input type="text" class="form-control text-light" name="p_desc"
                                    placeholder="Enter desc" id="desc" required>
                            </div>

                            <div class="form-group">
                                <label for="catagory">Category:</label>
                                <select name="p_catagory" class="form-control text-light" required>
                                    <option value="">Select Category</option>
                                    @foreach($catagory as $cat)
                                    <option value="{{$cat->catagory_name}}">
                                        {{$cat->catagory_name}}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="price">Price:</label>
                                <input type="number" class="form-control text-light" name="p_price"
                                    placeholder="Enter price" id="price" min="0" step="0.01" required>
                            </div>

                            <div class="form-group">
                                <label for="discount">Discount:</label>
                                <input type="number" class="form-control text-light" name="p_discount"
                                    placeholder="Enter discount price optional" id="discount" min="0" step="0.01">
                            </div>

                            <div class="form-group">
                                <label for="quantity">Quantity:</label>
                                <input type="number" class="form-control text-light" name="p_quan"
                                    placeholder="Enter stock quantity" id="quantity" min="0" required>
                            </div>

                            <div class="form-group">
                                <label for="image">Image:</label>
                                <input type="file" class="form-control text-light" name="p_image"
                                    id="image" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Add Product</button>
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