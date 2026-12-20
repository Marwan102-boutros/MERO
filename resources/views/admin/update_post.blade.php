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
                        <h2 class="body-title">Update post</h2>
                        <form action="{{url('/update_post_confirm',$upost->id )}}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="title"> Name:</label>
                                <input type="text" value="{{$upost->post_name}}" class="form-control text-dark"
                                    name="new_name" placeholder="Enter title" id="title">
                            </div>

                            <div class="form-group">
                                <label for="post_content">Full Post Content:</label>

                                <textarea class="form-control text-dark"
                                    name="new_post_content"
                                    id="post_content"
                                    rows="12"
                                    placeholder="Enter full post content">{{ $upost->post_opject }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="desc"> Description</label>
                                <input type="text" value="{{$upost->post_small_desc}}" class="form-control text-dark"
                                    name="new_desc" placeholder="Enter desc" id="desc">
                            </div>
                            <div class="form-group">
                                <label for="desc"> Catagory</label>
                                <select name="up_catagory" id="" class="form-control text-light">
                                    <!-- <option value="{{$upost->p_cat}}">{{$upost->p_cat}}</option> -->
                                    @foreach($cpost as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ $upost->p_cat == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->cat_name }}
                                    </option> @endforeach
                                </select>
                            </div>





                            <!-- Featured Image -->
                            <div class="form-group">
                                <label>Current Featured Image:</label>
                                <br>

                                <img src="{{ asset('post/' . $upost->post_image_featured) }}"
                                    alt="Featured Image"
                                    style="width:200px;height:200px;border-radius:100px;">
                            </div>

                            <!-- Upload New Featured Image -->
                            <div class="form-group">
                                <label for="featured_image">New Featured Image:</label>

                                <input type="file"
                                    class="form-control text-dark"
                                    name="new_featured_image"
                                    id="featured_image">
                            </div>


                            <!-- Current Post Image -->
                            <div class="form-group">
                                <label>Current Post Image:</label>
                                <br>

                                <img src="{{ asset('post/' . $upost->post_image) }}"
                                    alt="Post Image"
                                    style="width:200px;height:200px;border-radius:100px;">
                            </div>

                            <!-- Keep Current Post Image -->
                            <input type="hidden"
                                name="old_image"
                                value="{{ $upost->post_image }}">

                            <!-- Upload New Post Image -->
                            <div class="form-group">
                                <label for="post_image">New Post Image:</label>

                                <input type="file"
                                    class="form-control text-dark"
                                    name="new_image"
                                    id="post_image">
                            </div>

                            <button type="submit" class="btn btn-primary">Update post</button>
                        </form>
                        <br>
                        <br>
                    </div>
                    <h1 class="body-title">
                        Post Data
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