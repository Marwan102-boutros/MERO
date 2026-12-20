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
           
            <div class="col-4 offset-4">
            @if(session()->has('message'))
            <div class="alert alert-info">
              {{session()->get('message')}}
            </div>
            @endif
            <h2 class="body-title">Add Catagories</h2>
            <form action="{{url('/add_catagory')}}" method="post">
              @csrf
  <div class="form-group">
    <label for="cat">catagory:</label>
    <input type="text" class="form-control text-light" name="catagory_name" placeholder="Enter Catagory" id="cat">
  </div>
 
  
  <button type="submit" class="btn btn-primary">Add Catagory</button>
</form>
<br>
<br>
<h1 class="body-title">
  Catagory Data
</h1>
 <table class="table table-stripped text-light">
  <tr>
    <td>Catagory Name</td>
    <td>Action</td>
  </tr>
  @foreach($data as $data )
  <tr>
    <td>{{$data->catagory_name}}</td>
    <td><form class="d-inline" method="post" action="{{url('delete_catagory',$data->id)}}">@csrf<button type="submit" onclick="return confirm('are you sure you want to delete wlak?')"  class="btn btn-danger">Delete</button></form></td>
  </tr>
  @endforeach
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