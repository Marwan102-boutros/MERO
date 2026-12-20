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
    <title>
        <title>Mero E-Commerce</title>
    </title>
    <!-- Site Favicon -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/png">

    <!-- Bootstrap Core CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/css/bootstrap.css') }}">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('front/css/font-awesome.min.css') }}">

    <!-- Main Theme CSS -->
    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}">

    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('front/css/responsive.css') }}">
</head>

<body>
    <div class="hero_area">
        <!-- header section strats -->
        @include("front.header");
        <!-- end header section -->

        <!-- slider section -->
        <section class="product_section layout_padding">
            <div class="container">
                <!-- Posts Page Title -->
                <div class="heading_container heading_center">
                    <h2>Blog <span>Posts</span></h2>
                </div>

                <!-- Posts List -->
                <div class="row">

                    @foreach($post_data as $post)

                    <div class="col-sm-6 col-md-4 col-lg-4">
                        <div class="box">

                            <!-- Post Title -->
                            <h2 style="font-size: 24px;">
                                {{ $post->post_name }}
                            </h2>

                            <!-- Post Image -->
                            <div class="img-box">
                                <img src="{{ asset('post/' . $post->post_image) }}"
                                    alt="{{ $post->post_name }}">
                            </div>

                            <!-- Short Description -->
                            <div class="detail-box d-block text-center">
                                <p>
                                    {{ $post->post_small_desc }}
                                </p>

                                <a href="{{ url('post_details', $post->id) }}" class="btn btn-secondary">
                                    Read More
                                </a>
                            </div>

                        </div>
                    </div>

                    @endforeach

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
    @include("front.footer")


    <!-- footer end -->
    <div class="cpy_">
        <p class="mx-auto">© 2026 All Rights Reserved By<a href="https://www.xing.com/profile/Marwan_Albutrus/web_profiles?nwt_nav=profile
">Marwan Albutrus
            </a><br>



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

    <!-- jQuery -->
    <script src="{{ asset('front/js/jquery-3.4.1.min.js') }}"></script>

    <!-- Popper JS -->
    <script src="{{ asset('front/js/popper.min.js') }}"></script>

    <!-- Bootstrap JS -->
    <script src="{{ asset('front/js/bootstrap.js') }}"></script>

    <!-- Custom Theme JS -->
    <script src="{{ asset('front/js/custom.js') }}"></script>
</body>

</html>