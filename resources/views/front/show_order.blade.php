<!DOCTYPE html>
<html>

<head>
   <!-- Basic -->
   <meta charset="utf-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <!-- Mobile Metas -->
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
   <!-- Site Metas -->
   <meta name="keywords" content="" />
   <meta name="description" content="" />
   <meta name="author" content="" />
   <link rel="shortcut icon" href="images/favicon.png" type="">
   <title><title>Mero E-Commerce</title></title>
   <!-- bootstrap core css -->
   <link rel="stylesheet" type="text/css" href="front/css/bootstrap.css" />
   <!-- font awesome style -->
   <link href="front/css/font-awesome.min.css" rel="stylesheet" />
   <!-- Custom styles for this template -->
   <link href="front/css/style.css" rel="stylesheet" />
   <!-- responsive style -->
   <link href="front/css/responsive.css" rel="stylesheet" />
</head>

<body>
   <div class="hero_area">
      <!-- header section strats -->
      @include("front.header");
      <!-- end header section -->

      <div class="row col-8 offset-2">

    <h2 style="font-size:25px; text-align:center;">
        Orders Table
    </h2>

    <form action="{{ url('delete_selected_orders') }}" method="POST">
        @csrf

        <table class="table">
            <tr>
                <th>
                    <input type="checkbox" id="select_all">
                    All
                </th>

                <th>Title</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Payment Status</th>
                <th>Delivery Status</th>
                <th>Image</th>
                <th>Action</th>
            </tr>

            @foreach($order as $orderItem)

                <tr>
                    <td>
                        <input type="checkbox"
                               name="order_ids[]"
                               value="{{ $orderItem->id }}"
                               class="order_checkbox">
                    </td>

                    <td>
                        {{ $orderItem->product_title }}
                    </td>

                    <td>
                        {{ $orderItem->quantity }}
                    </td>

                    <td>
                        {{ $orderItem->price }}
                    </td>

                    <td>
                        @if($orderItem->payment_status == "Paid")

                            <span class="badge badge-success">
                                Paid
                            </span>

                        @else

                            <span class="badge badge-warning">
                                Cash On Delivery
                            </span>

                        @endif
                    </td>

                    <td>
                        @if($orderItem->delivery_status == "Processing")

                            <span class="badge badge-warning">
                                Processing
                            </span>

                        @elseif($orderItem->delivery_status == "Delivered")

                            <span class="badge badge-success">
                                Delivered
                            </span>

                        @elseif($orderItem->delivery_status == "Canceled")

                            <span class="badge badge-danger">
                                Canceled
                            </span>

                        @endif
                    </td>

                    <td>
                        <img src="{{ asset('product/' . $orderItem->image) }}"
                             width="80"
                             height="90"
                             style="border-radius:40px"
                             alt="{{ $orderItem->product_title }}">
                    </td>

                    <td>
                        @if($orderItem->delivery_status == "Processing")

                            <button type="submit" formaction="{{ url('cancel_order', $orderItem->id) }}" formmethod="post" onclick="return confirm('Are you sure you want to cancel?')"
                               
                               class="btn btn-danger">
                                Cancel Order
                            </button>

                        @elseif($orderItem->delivery_status == "Delivered")

                            <span class="text-success">
                                Delivered
                            </span>

                        @elseif($orderItem->delivery_status == "Canceled")

                            <span class="text-danger">
                                Canceled
                            </span>

                        @endif
                    </td>
                </tr>

            @endforeach

        </table>

        <button type="submit"
                class="btn btn-danger"
                onclick="return confirm('Delete selected orders?')">
            Delete Selected
        </button>

    </form>

</div>


      <!-- end client section -->
      <!-- footer start -->
      @include("front.footer");


      <!-- footer end -->
      <div class="cpy_">
         <p class="mx-auto">© 2021 All Rights Reserved By <a href="https://www.xing.com/profile/Marwan_Albutrus/web_profiles?nwt_nav=profile">Marwan Albutrus</a><br>


         </p>
      </div>
      <!-- jQery -->
      <script src="front/js/jquery-3.4.1.min.js"></script>
      <!-- popper js -->
      <script src="front/js/popper.min.js"></script>
      <!-- bootstrap js -->
      <script src="front/js/bootstrap.js"></script>
      <!-- custom js -->
      <script src="front/js/custom.js"></script>


      // select all orders
      <script>
         document.getElementById('select_all').addEventListener('change', function() {

            let checkboxes =
               document.querySelectorAll('.order_checkbox');

            checkboxes.forEach(function(box) {
               box.checked = document.getElementById('select_all').checked;
            });

         });
      </script>
</body>

</html>