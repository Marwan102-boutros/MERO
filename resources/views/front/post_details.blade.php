<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="{{ $post->post_small_desc }}">
    <meta name="author" content="">

    <title>{{ $post->post_name }} | Mero E-Commerce</title>

    <!-- Site Favicon -->
    <link rel="shortcut icon"
        href="{{ asset('images/favicon.png') }}"
        type="image/png">

    <!-- Bootstrap Core CSS -->
    <link rel="stylesheet"
        type="text/css"
        href="{{ asset('front/css/bootstrap.css') }}">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet"
        href="{{ asset('front/css/font-awesome.min.css') }}">

    <!-- Main Theme CSS -->
    <link rel="stylesheet"
        href="{{ asset('front/css/style.css') }}">

    <!-- Responsive CSS -->
    <link rel="stylesheet"
        href="{{ asset('front/css/responsive.css') }}">
</head>

<body>

    <div class="hero_area">

        <!-- Header -->
        @include("front.header")

        <!-- Blog Post -->
        <section class="product_section layout_padding">

            <div class="container">

                <!-- Post Title -->
                <div class="heading_container heading_center">
                    <h2>
                        {{ $post->post_name }}
                    </h2>
                </div>

                <!-- Featured Image -->
                <div class="text-center mt-4 mb-4">

                    <img src="{{ asset('post/' . $post->post_image_featured) }}"
                        alt="{{ $post->post_name }}"
                        class="blog-post-featured-image">

                </div>

                <!-- Short Description -->
                <div class="text-center mb-4">

                    <h5>
                        {{ $post->post_small_desc }}
                    </h5>

                </div>

                <!-- Full Post Content -->
               <div class="blog-post-content">

    {!! $post->post_opject !!}

</div>


<!-- Blog Comments -->
<div class="comments-section">

    <h2 class="comments-title">Comments</h2>

    <form action="{{ url('add_comment') }}" method="POST" class="comment-form">
        @csrf

        <input type="hidden"
               name="post_id"
               value="{{ $post->id }}">

        <textarea
            name="comment"
            class="comment-textarea"
            rows="4"
            placeholder="Write your comment..."
            required></textarea>

        <button type="submit" class="comment-submit">
            Add Comment
        </button>

    </form>

</div>


</div>
<div class="comments-list">
    <h3 class="comments-list-title">All Comments</h3>

    @forelse($comment as $commentItem)

        <div class="comment-card">

            <div class="comment-header">
                <strong class="comment-user">
                    {{ $commentItem->name }}
                </strong>
            </div>

            <p class="comment-body">
                {{ $commentItem->comment }}
            </p>

            <button type="button"
                    class="reply-button"
                    onclick="reply(this)"
                    data-commentid="{{ $commentItem->id }}">
                Reply
            </button>

            <div class="replies-list">
                @foreach($reply as $rep)
                    @if($rep->comment_id == $commentItem->id)

                        <div class="reply-card">
                            <strong class="reply-user">
                                {{ $rep->name }}
                            </strong>

                            <p class="reply-body">
                                {{ $rep->reply }}
                            </p>
                        </div>

                    @endif
                @endforeach
            </div>

        </div>

    @empty

        <p class="no-comments">
            No comments yet. Be the first to comment.
        </p>

    @endforelse
</div>


<div class="reply_div">

    <form action="{{ url('add_reply') }}"
          method="POST"
          class="reply-form">

        @csrf

        <input type="hidden"
               id="commentId"
               name="commentId">

        <textarea name="reply"
                  class="reply-textarea"
                  rows="3"
                  placeholder="Write your reply..."
                  required></textarea>

        <div class="reply-actions">

            <button type="submit" class="reply-submit">
                Reply
            </button>

            <button type="button"
                    class="reply-cancel"
                    onclick="close_reply(this)">
                Cancel
            </button>

        </div>

    </form>

</div>
</section>

</div>

<!-- Footer -->
@include("front.footer")

    <div class="cpy_">

        <p class="mx-auto">

            © 2026 All Rights Reserved By
            <a href="https://www.xing.com/profile/Marwan_Albutrus/web_profiles?nwt_nav=profile">
                Marwan Albutrus
            </a>

        </p>

    </div>

    <!-- jQuery -->
    <script src="{{ asset('front/js/jquery-3.4.1.min.js') }}"></script>

    <!-- Popper JS -->
    <script src="{{ asset('front/js/popper.min.js') }}"></script>

    <!-- Bootstrap JS -->
    <script src="{{ asset('front/js/bootstrap.js') }}"></script>

    <!-- Custom Theme JS -->
    <script src="{{ asset('front/js/custom.js') }}"></script>
<script>
    function reply(caller) {
        document.getElementById('commentId').value =
            caller.getAttribute('data-commentid');

        const replyBox = document.querySelector('.reply_div');

        caller.closest('.comment-card').appendChild(replyBox);

        replyBox.style.display = 'block';

        replyBox.querySelector('.reply-textarea').focus();
    }

    function close_reply() {
        const replyBox = document.querySelector('.reply_div');

        replyBox.style.display = 'none';
        replyBox.querySelector('.reply-textarea').value = '';
    }
</script>
</body>

</html>