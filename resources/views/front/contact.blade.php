<!DOCTYPE html>
<html>
<head>
    <base href="/public">
   <head>
    <base href="/public">

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="stylesheet" type="text/css" href="front/css/bootstrap.css" />
    <link href="front/css/font-awesome.min.css" rel="stylesheet" />
    <link href="front/css/style.css" rel="stylesheet" />
    <link href="front/css/responsive.css" rel="stylesheet" />
</head>


<body class="sub_page">

<div class="hero_area">
    @include('front.header')
</div>

<section class="inner_page_head">
    <div class="container_fuild">
        <div class="row">
            <div class="col-md-12">
                <div class="full">
                    <h3>Contact Us</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="why_section layout_padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="full">
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <fieldset>
                            <input type="text" placeholder="Enter your full name" name="name" required />
                            <input type="email" placeholder="Enter your email address" name="email" required />
                            <input type="text" placeholder="Enter subject" name="subject" required />
                            <textarea name="message" placeholder="Enter your message" required></textarea>
                            <input type="submit" value="Submit" />
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@include('front.footer')
<div class="cpy_">
        <p class="mx-auto">© 2026 All Rights Reserved By <a href="https://www.xing.com/profile/Marwan_Albutrus/web_profiles?nwt_nav=profile
">Marwan Albutrus</a><br>


        </p>
    </div>
<script src="front/js/jquery-3.4.1.min.js"></script>
<script src="front/js/popper.min.js"></script>
<script src="front/js/bootstrap.js"></script>
<script src="front/js/custom.js"></script>

</body>
</html>