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

          <div class="col-4 offset-">
            @if(session()->has('message'))
            <div class="alert alert-info">
              {{session()->get('message')}}
            </div>
            @endif
          </div>

          @csrf



          <br>
          <br>
          <h1 class="body-title">
            Order's Table
          </h1>
          <br>
          <div class="col-4 offset-4">
            <form action="{{url('search')}}" method="get">
              @csrf
              <div class="input-group">
                <input type="text" class="form-control rounded" placeholder="Search" name="sparam" aria-label="Search" aria-describedby="search-addon" />
                <input type="submit" class="btn btn-outline-primary" value="search">
              </div>
            </form>
          </div>


          <section style="overflow-x:auto;">
            @if(session()->has('message'))
<div class="alert alert-success">
    {{ session()->get('message') }}
</div>
@endif

<form action="{{url('admin_bulk_orders')}}" method="POST">
@csrf

<div style="margin-bottom:15px;">
    <button type="submit" name="action" value="delivered" class="btn btn-success">
        Mark Delivered
    </button>


    <button type="submit" name="action" value="canceled" class="btn btn-danger">
        Cancel Selected
    </button>
</div>

<table class="table table-stripped text-light">
    <tr>
        <td><input type="checkbox" id="select_all">All</td>
        <td>Name</td>
        <td>Email</td>
        <td>Address</td>
        <td>Phone</td>
        <td>Product Title</td>
        <td>Quantity</td>
        <td>Price</td>
        <td>Image</td>
        <td>Payment Status</td>
        <td>Delivery Status</td>
        <td>Delivered</td>
        <td>PDF</td>
        <td>Email</td>
    </tr>

    @foreach($data as $data)
    <tr>
        <td>
            <input type="checkbox" name="order_ids[]" value="{{$data->id}}" class="order_checkbox">
        </td>

        <td>{{$data->name}}</td>
        <td>{{$data->email}}</td>
        <td>{{$data->address}}</td>
        <td>{{$data->phone}}</td>
        <td>{{$data->product_title}}</td>
        <td>{{$data->quantity}}</td>
        <td>{{$data->price}}</td>

        <td>
            <img src="/product/{{$data->image}}" alt="" style="width:80px;height:80px;border-radius:30px;">
        </td>

        <td>{{$data->payment_status}}</td>

        <td>
            @if($data->delivery_status=="Processing")
                <span class="badge badge-warning">Processing</span>
            @elseif($data->delivery_status=="Delivered")
                <span class="badge badge-success">Delivered</span>
            @elseif($data->delivery_status=="Canceled")
                <span class="badge badge-danger">Canceled</span>
            @else
                <span class="badge badge-secondary">{{$data->delivery_status}}</span>
            @endif
        </td>

        <td>
            @if($data->delivery_status=="Processing")
                <button type="submit" formaction="{{url('delivered',$data->id)}}" formmethod="post" class="btn btn-success">
                    Delivered
                </button>
            @else
                <span class="text-success">Done</span>
            @endif
        </td>

        <td>
            <a href="{{url('print_pdf',$data->id)}}" class="btn btn-danger">
                PDF File
            </a>
        </td>

        <td>
            <a href="{{url('send_email',$data->id)}}" class="btn btn-info">
                Send Email
            </a>
        </td>
    </tr>
    @endforeach
</table>

</form>

<script>
document.getElementById('select_all').addEventListener('change', function() {
    document.querySelectorAll('.order_checkbox').forEach(function(box) {
        box.checked = document.getElementById('select_all').checked;
    });
});
</script>

            
          </section>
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