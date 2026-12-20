<!DOCTYPE html>
<html>

<head>
    <base href="/public">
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
        <section class="product_section layout_padding">
            <div class="container">
                @if($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
                @if($pending)
                    <a href="{{ url('/stripe_success', []).'?session_id='.$pending->session_id }}">Check payment</a>
                    <form method="post" action="/stripe_cancel">@csrf
                        <input type="hidden" name="session_id" value="{{ $pending->session_id }}">
                        <button class="btn btn-outline-danger">Cancel pending payment</button>
                    </form>
                @endif
                <div class="heading_container heading_center">
                    <h2>
                        Cart <span>details</span>
                    </h2>
                </div>
                <div class="row">

                    <div class="col">
                        
                        <table class="table offset-1">
                            <tr>
                                <th>Title</th>
                                <th>Quantity</th>
                                <th>Price</th>

                                <th>Image</th>
                                <th>Total</th>

                                <th>Action</th>
                            </tr>

                            <?php
                            $all = 0;
                            ?>

                            @foreach($cart as $cart)
                            <tr>
                                <td>{{$cart->p_title}}</td>

                                <td>
                                    <form action="{{url('update_cart_quan',$cart->id)}}" method='post'>
                                        @csrf
                                        <input style="color:red;" type="number" value="{{$cart->p_quan}}" min=1 name='new_quan'>
                                        <input type="submit" value="ok">
                                        
                                    </form>
                                </td>
                                <td>{{$cart->p_price}}</td>

                                <td><img style="width:100px;height:100px;border-radius:40px" src="product/{{$cart->p_image}}" alt=""></td>
                                <?php $net = $cart->p_quan * $cart->p_price ?>


                                <td>{{$net}}</td>

                                <td><form class="d-inline" method="post" action="{{url('remove_cart',$cart->id)}}">@csrf<button type="submit" onclick="return confirm('are you sure...?')"  class="btn btn-warning">Remove</button></form></td>

                            </tr>
                            <?php
                            $all = $all + $cart->p_total
                            ?>
                            @endforeach
                            <tr>
                                <td colspan=4 style="font-size:20px ;color:red; text-align:center">Total Cart Price:
                                </td>
                                <td style="font-size:28px ;color:; text-align:center">
                                    <?php echo $all; ?>
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td><form class="d-inline" method="post" action="{{url('cash_order')}}">@csrf<button type="submit" class="btn btn-info m-3">Cash On Delivery</button></form></td>
                                <td>@if(str_starts_with((string) config('services.stripe.secret'), 'sk_test_') && !$pending) <form class="d-inline" method="post" action="{{url('stripe')}}">@csrf<button type="submit" class="btn btn-info m-3">Pay by card</button></form> @else Card payment unavailable @endif</td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>

                    </div>

                </div>
        </section>




        <!-- footer start -->
        @include("front.footer");

        <!-- footer end -->
        <div class="cpy_">
            <p class="mx-auto">© 2026 All Rights Reserved By <a href="https://www.xing.com/profile/Marwan_Albutrus/web_profiles?nwt_nav=profile">Marwan Albutrus</a><br>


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
</body>

</html>