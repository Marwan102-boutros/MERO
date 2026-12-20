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

        <!-- slider section -->

        <!-- end slider section -->
        <!-- why section -->

        <!-- end why section -->

        <!-- arrival section -->

        <!-- end arrival section -->


        <!-- sort products + filter -->
        <div class="text-center mb-5">

    <form action="{{url('/sort_products')}}" method="GET" class="mb-3">
        <select name="sort" class="form-control d-inline-block" style="width:260px;height:45px;">
            <option value="">Sort Products</option>
            <option value="newest">Newest</option>
            <option value="low_high">Price Low to High</option>
            <option value="high_low">Price High to Low</option>
        </select>

        <button type="submit" class="btn" style="height:45px;background:#343a40;color:white;">
            Sort
        </button>
    </form>

    <form action="{{url('/filter_price')}}" method="GET">
        <input type="number" name="min_price" placeholder="Min Price"
               class="form-control d-inline-block" style="width:150px;height:45px;">

        <input type="number" name="max_price" placeholder="Max Price"
               class="form-control d-inline-block" style="width:150px;height:45px;">

        <button type="submit" class="btn" style="height:45px;background:#f7444e;color:white;">
            Filter
        </button>
    </form>

</div>
        <!-- product section -->
        <section class="product_section layout_padding">
            <div class="container">

                <div class="heading_container heading_center">
                    <h2>Our <span>Products</span></h2>
                </div>
                @if(isset($catagory))
                <div class="text-center mb-4">

                    <h2 class="font-weight-bold">
                        {{$catagory}}
                    </h2>

                    <p class="text-muted mb-3">
                        Category Products
                    </p>

                    <a href="{{url('/pro')}}"
                        class="btn btn-dark">
                        Show All Products
                    </a>

                </div>
                @endif
                @if(isset($search))
                <div class="text-center mb-4">
                    <h5>
                        Search results for:
                        <span class="text-danger">"{{$search}}"</span>
                    </h5>
                </div>
                @endif

                <div class="row">

                    @if($products->count() > 0)

                    @foreach($products as $product)

                    <div class="col-sm-6 col-md-4 col-lg-4">
                        <div class="box">

                            <div class="option_container">
                                <div class="options">
                                    <a href="{{url('product_detailes',$product->id)}}" class="option1">
                                        Show Details
                                    </a>

                                    <a href="{{url('product_detailes',$product->id)}}" class="option1">
                                        Add To Cart
                                    </a>
                                </div>
                            </div>

                            <div class="img-box">
                                <img src="product/{{$product->image}}" alt="">
                            </div>
@if($product->reviewCount() > 0)
    <span style="color:#f5c542;font-size:18px;">
        ★ {{ number_format($product->averageRating(),1) }}
    </span>

    <small>
        ({{ $product->reviewCount() }} reviews)
    </small>
@else
    <small style="color:gray;">No reviews yet</small>
@endif
                            <div class="detail-box">

    <h5>{{$product->title}}</h5>

    @php
        $price = (float) $product->price;
        $discount = (float) $product->discount;
        $final_price = $price - ($price * $discount / 100);
    @endphp

    @if($discount > 0)

        <div>
            <span style="color:red;font-size:22px;font-weight:bold;">
                ${{ number_format($final_price,2) }}
            </span>

            <span style="margin-left:10px;text-decoration:line-through;color:gray;">
                ${{ number_format($price,2) }}
            </span>

            <span class="badge badge-danger ml-2">
                {{$discount}}% OFF
            </span>
        </div>

    @else

        <span style="color:red;font-size:22px;font-weight:bold;">
            ${{ number_format($price,2) }}
        </span>

    @endif

</div>
               Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptates expedita alias quasi assumenda officiis harum at. Aspernatur temporibus consectetur facilis obcaecati quos. Sit veritatis recusandae tempore rerum facilis sequi maiores.

                        </div>
                    </div>

                    @endforeach

                    @else

                    <div class="col-12 text-center">
                        <h3 class="text-danger">No products found</h3>
                        <p>Try searching with another keyword.</p>
                    </div>

                    @endif

                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {!! $products->withQueryString()->links('pagination::bootstrap-4') !!}
                </div>

            </div>
        </section>
        <!-- end product section -->

        <!-- subscribe section -->


        <!-- end subscribe section -->
        <!-- client section -->


        <!-- end client section -->
        <!-- footer start -->
        @include("front.footer");


        <!-- footer end -->
        <div class="cpy_">
            <p class="mx-auto">© 2026 All Rights Reserved By <a href="https://www.xing.com/profile/Marwan_Albutrus/web_profiles?nwt_nav=profile
">Marwan Albutrus
</a><br>

               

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