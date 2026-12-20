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

          <div class="col-4 offset-1">
            @if(session()->has('message'))
            <div class="alert alert-info">
              {{session()->get('message')}}
            </div>
            @endif

            @csrf



            <br>
            <br>
            <h1 class="body-title">
              Product's Data
            </h1>
            @if(session()->has('message'))
            <div class="alert alert-success">
              {{ session()->get('message') }}
            </div>
            @endif

            <form action="{{url('/bulk_product_action')}}" method="POST">
              @csrf

              <div class="mb-3">
                <input type="number"
                  name="discount_value"
                  placeholder="Discount %"
                  min="0"
                  max="100"
                  class="form-control d-inline-block"
                  style="width:150px;background: #f2f0f0;">

                <button type="submit" name="action" value="discount" class="btn btn-warning">
                  Apply Discount
                </button>

                <button type="submit" name="action" value="clear_discount" class="btn btn-info">
                  Clear Discount
                </button>

                <input type="number"
                  name="stock_value"
                  placeholder="Stock Quantity"
                  min="0"
                  class="form-control d-inline-block"
                  style="width:150px;background: #f2f0f0;">
                <button type="submit"
                  name="action"
                  value="out_stock"
                  class="btn btn-danger"
                  onclick="return confirm('Set selected products as Out Of Stock?')">
                  Set Out Of Stock
                </button>
                
                <button type="submit"
                  name="action"
                  value="update_stock"
                  class="btn btn-success">
                  Update Stock
                </button>
                
                <button type="submit"
                  name="action"
                  value="delete"
                  class="btn btn-danger"
                  onclick="return confirm('Are you sure you want to delete selected products?')">
                  Delete Selected
                </button>
              </div>

              <table class="table table-stripped text-light">
                <tr>
                  <td><input type="checkbox" id="select_all"></td>
                  <td>Pro Name</td>
                  <td>Pro Desc</td>
                  <td>Category</td>
                  <td>Price</td>
                  <td>Discount</td>
                  <td>Stock</td>
                  <td>Image</td>
                  <td>Delete</td>
                  <td>Update</td>
                  <td>Details</td>
                </tr>

                @foreach($product as $data)

                <tr>
                  <td>
                    <input type="checkbox" name="product_ids[]" value="{{$data->id}}" class="product_checkbox">
                  </td>

                  <td>{{$data->title}}</td>

                  <td>
                    <textarea cols="25" rows="3" readonly style="background-color: #0a0000;">{{$data->desc}}</textarea>
                  </td>

                  <td>{{$data->catagory}}</td>

                  <td>${{$data->price}}</td>

                  <td>
                    @if($data->discount)
                    <span class="btn btn-warning btn-sm">{{$data->discount}}% OFF</span>
                    @else
                    <span class="text-secondary">No Discount</span>
                    @endif
                  </td>

                  <td>
                    @if($data->quan <= 0)
                      <span class="btn btn-danger btn-sm">Out Of Stock</span>
                      @elseif($data->quan <= 5)
                        <span class="btn btn-warning btn-sm">Low Stock ({{$data->quan}})</span>
                        @else
                        <span class="btn btn-success btn-sm">In Stock ({{$data->quan}})</span>
                        @endif
                  </td>

                  <td>
                    <img src="/product/{{$data->image}}" alt="" style="width:70px;height:70px;border-radius:20px;">
                  </td>

                  <td>
                    <button type="submit" formaction="{{url('delete_product',$data->id)}}" formmethod="post" onclick="return confirm('Are you sure you want to delete?')"
                      
                      class="btn btn-danger">
                      Delete
                    </button>
                  </td>

                  <td>
                    <a href="{{url('update_product',$data->id)}}" class="btn btn-info">
                      Update
                    </a>
                  </td>

                  <td>
                    <a href="{{url('pro_details',$data->id)}}" class="btn btn-success">
                      Details
                    </a>
                  </td>
                </tr>
                @endforeach
              </table>

            </form>

            <script>
              document.getElementById('select_all').addEventListener('change', function() {
                document.querySelectorAll('.product_checkbox').forEach(function(box) {
                  box.checked = document.getElementById('select_all').checked;
                });
              });
            </script>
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