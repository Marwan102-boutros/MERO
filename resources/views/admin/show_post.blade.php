<!DOCTYPE html>
<html lang="en">
  <head>
    @include('admin.css');
    <style>
        .body-title{
            text-align: center ;
            font: size 25px;
        }
    </style>
  </head>
  <body>
    <div class="container-scroller">
      <div class="row p-0 m-0 proBanner" id="proBanner">
        <!-- <div class="col-md-12 p-0 m-0">
          <div class="card-body card-body-padding d-flex align-items-center justify-content-between">
            <div class="ps-lg-1">
              <div class="d-flex align-items-center justify-content-between">
                <p class="mb-0 font-weight-medium me-3 buy-now-text">Free 24/7 customer support, updates, and more with this template!</p>
                <a href="https://www.bootstrapdash.com/product/corona-free/?utm_source=organic&utm_medium=banner&utm_campaign=buynow_demo" target="_blank" class="btn me-2 buy-now-btn border-0">Get Pro</a>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
              <a href="https://www.bootstrapdash.com/product/corona-free/"><i class="mdi mdi-home me-3 text-white"></i></a>
              <button id="bannerClose" class="btn border-0 p-0">
                <i class="mdi mdi-close text-white me-0"></i>
              </button>
            </div>
          </div>
        </div> -->
      </div>
      <!-- partial:partials/_sidebar.html -->
     @include('admin.sidebar');
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_navbar.html -->
        @include('admin.header');
        <div class="main-panel">
          <div class="content-wrapper">
            <!-- alert message -->
           
          <div class="col-12">
            @if(session()->has('message'))
            <div class="alert alert-info">
              {{session()->get('message')}}
            </div>
            @endif
            
              @csrf
  
 
  
<br>
<br>
<h1 class="body-title">
  Post's Data
</h1>
<table class="table posts-table">
    <thead>
        <tr>
            <th class="post-name-col">Post Name</th>
            <th class="post-desc-col">Small Desc</th>
            <th class="post-image-col">Featured</th>
            <th class="post-image-col">Image</th>
            <th class="post-category-col">Category</th>
            <th class="post-action-col">Delete</th>
            <th class="post-action-col">Update</th>
        </tr>
    </thead>

    <tbody>
        @foreach($post as $postdata)
            <tr>

                <td class="post-name-col">
                    {{ $postdata->post_name }}
                </td>

                <td class="post-desc-col">
                    {{ $postdata->post_small_desc }}
                </td>

                <td class="post-image-col">
                    <img src="{{ asset('post/' . $postdata->post_image_featured) }}" alt="">
                </td>

                <td class="post-image-col">
                    <img src="{{ asset('post/' . $postdata->post_image) }}" alt="">
                </td>

                <td class="post-category-col">
                    @foreach($catpost as $catdata)
                        @if($catdata->id == $postdata->p_cat)
                            {{ $catdata->cat_name }}
                        @endif
                    @endforeach
                </td>

                <td class="post-action-col">
                    <form class="d-inline" method="post" action="{{ url('delete_post', $postdata->id) }}">@csrf<button type="submit" onclick="return confirm('Are you sure you want to delete this post?')"
                       
                       class="btn btn-danger">
                        Delete
                    </button></form>
                </td>

                <td class="post-action-col">
                    <a href="{{ url('update_post', $postdata->id) }}"
                       class="btn btn-primary">
                        Update
                    </a>
                </td>

            </tr>
        @endforeach
    </tbody>
</table>

   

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