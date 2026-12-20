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
                        <h2 class="body-title">Update Cat post</h2>
                        <form action="{{url('/update_catpost_confirm',$catpost->id )}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="title"> Name:</label>
                                <input type="text" value="{{$catpost->cat_name}}" class="form-control text-dark" name="new_name"
                                    placeholder="Enter title" id="title">
                            </div>
                            <div class="form-group">
                                <label for="desc"> Description</label>
                                <input type="text" value="{{$catpost->description}}" class="form-control text-dark" name="new_desc"
                                    placeholder="Enter desc" id="desc">
                            </div>


                           
                            
                            
                            

                            <div class="form-group">
                                <label for="image"> Current Tmage:</label>
                                <img src="post/{{ $catpost->image }}" name="#"
                                   style="width:200px;height:200px;border-radius:100px;">
                            </div>

                            <div class="form-group">
                                <label for="image"> Old Image:</label>
                                <input type="text" value="{{ $catpost->image }}" class="form-control text-dark" name="old_image"
                                    placeholder="Enter image" id="image">
                            </div>

                            <div class="form-group">
                                <label for="image">Image:</label>
                                <input type="file"  class="form-control text-dark" name="new_image"
                                    placeholder="Enter image" id="image">
                            </div>

                            <button type="submit" class="btn btn-primary" >Update Catpost</button>
                        </form>
                        <br>
                        <br>
                    </div>
                    <h1 class="body-title">
                        Cat Post Data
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