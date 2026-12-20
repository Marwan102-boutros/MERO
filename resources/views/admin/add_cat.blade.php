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
             
                    <div class="col-6 offset-3">0
                        @if(session()->has('message'))
                        <div class="alert alert-info">
                            {{session()->get('message')}}
                        </div>
                        @endif
                        <h2 class="body-title">Add Category</h2>
                        <form action="{{url('/add_post_cat')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="title"> Name:</label>
                                <input type="text" class="form-control text-light" name="cat_name"
                                    placeholder="Enter title" id="title">
                            </div>
                            <div class="form-group">
                                <label for="desc"> Description</label>
                                <input type="text" class="form-control text-light" name="cat_desc"
                                    placeholder="Enter desc" id="desc">
                            </div>

                            <div class="form-group">
                                <label for="image"> Image:</label>
                                <input type="file" class="form-control text-light" name="cat_image"
                                    placeholder="Enter image" id="image">
                            </div>

                            <button type="submit" class="btn btn-primary">Add Catagpry </button>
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