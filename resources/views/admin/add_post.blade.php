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
                        <h2 class="body-title">Add Post</h2>
                        <form action="{{url('/add_post_data')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="title"> Name:</label>
                                <input type="text" class="form-control text-light" name="post_name"
                                    placeholder="Enter title" id="title">
                            </div>
                            <div class="form-group">
                                <label for="desc">Small Description</label><br>
                                <textarea name="post_small_desc" id="" cols="40" rows="2" placeholder=""></textarea>
                            </div>


                            <div class="form-group">
                                <label for="quan"> Post:</label><br>
                                <textarea name="p_post" id="" cols="40" rows="4" placeholder=""></textarea>
                            </div>
                             
                            <div class="form-group">
                                <label for="catagory"> Catagory:</label>
                                <select name="p_cat" id="" class="form-control text-light">
                                    <option value="">Select Catagory</option>
                                    @foreach($catagory as $cat)
                                    <option value="{{$cat->id}}">{{$cat->cat_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="image"> Image Featured:</label>
                                <input type="file" class="form-control text-light" name="p_image_featured"
                                    placeholder="Enter image" id="image">
                            </div>

                            <div class="form-group">
                                <label for="image"> Image Post:</label>
                                <input type="file" class="form-control text-light" name="p_image"
                                    placeholder="Enter image" >
                            </div>



                            <button type="submit" class="btn btn-primary">Add Posts</button>
                        </form>
                        <br>
                        <br>
                    </div>
                    <h1 class="body-title">
                        Posts Data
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