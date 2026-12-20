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
        @include("front.header")
        <!-- end header section -->

        <!-- slider section -->
        <section class="product_section layout_padding">
            <div class="container">
               <div class="heading_container heading_center">
    <h2>Blog <span>Categories</span></h2>
</div>

<div class="row">
                        @foreach($cat_post as $cat)
                        <div class="col-sm-6 col-md-4 col-lg-4">
                            <div class="box">
                                <h2 style="font-size:30px">{{$cat->cat_name}}</h2>
                                <!-- <div class="option_container">
                        <div class="options">
                            

                                <div class="row">
                                    <div class="col">
                                        
                                    </div>
                                    <div class="col"> <button type="submit" class="btn btn-primary ">Add To
                                            Cart</button>
                                    </div>
                                </div>

                         </div>
                    </div> -->
                                <div class="img-box">
                                    <img src="post/{{$cat->image}}" alt=""
                                        style="width:200px;height:250px;border-radius:100%">
                                </div>
                                <div class="detail-box mx-auto d-block">
                                    <a href="{{url('show_post',$cat->id)}}" class="btn btn-secondary">Show Post</a>


                                </div>
                            </div>
                        </div>
                       

        @endforeach
    </div>
</div>

                    </div>
                </div>
            </div>

            <!-- end slider section -->
    </div>
    <!-- why section -->

    <!-- end why section -->

    <!-- arrival section -->

    <!-- end arrival section -->

    <!-- end subscribe section -->
    <!-- client section -->


    <!-- subscribe section -->




    <!-- product section -->


    <!-- end product section -->

    <!-- Comment System -->



    <!-- end client section -->
    <!-- footer start -->
    @include("front.footer");


    <!-- footer end -->
    <div class="cpy_">
        <p class="mx-auto">© 2026 All Rights Reserved By <a href="https://www.xing.com/profile/Marwan_Albutrus/web_profiles?nwt_nav=profile
">Marwan Albutrus</a><br>


        </p>
    </div>
    <script>
    function reply(caller) {
        document.getElementById('commentId').value = $(caller).attr('data-commentid');
        $('.reply_div').insertAfter($(caller));
        $('.reply_div').show();
    }

    function close_reply(caller) {
        $('.reply_div').hide();
    }
    </script>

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