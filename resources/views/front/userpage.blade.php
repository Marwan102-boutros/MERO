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
  
      <title>Mero E-Commerce</title>
  
   <!-- bootstrap core css -->
   <link rel="stylesheet" type="text/css" href="{{ asset('front/css/bootstrap.css') }}" />

<link href="{{ asset('front/css/font-awesome.min.css') }}" rel="stylesheet" />

<link href="{{ asset('front/css/style.css') }}" rel="stylesheet" />

<link href="{{ asset('front/css/responsive.css') }}" rel="stylesheet" />
</head>

<body>
   <div class="hero_area">
      <!-- header section strats -->
      @include("front.header")
      <!-- end header section -->
      @include("front.slider")

      <!-- slider section -->

      <!-- end slider section -->
   </div>


   <!-- product section -->
   @include("front.product")


   <!-- why section -->
   @include("front.why")
   <!-- end why section -->

   <!-- arrival section -->
   @include("front.arrival")

   <!-- end arrival section -->

   <!-- end subscribe section -->
   <!-- client section -->
   @include("front.client")


   <!-- subscribe section -->
   @include("front.subscribe")






   <!-- end product section -->

   <!-- Comment System -->

   <div class="comments-section">
      <h2 class="comments-title">Comments</h2>

      <form action="{{ url('add_comment') }}" method="POST" class="comment-form">
         @csrf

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



   <!-- end client section -->
   <!-- footer start -->
   @include("front.footer")


   <!-- footer end -->
   <div class="cpy_">
      <p class="mx-auto">© 2026 All Rights Reserved By <a href="https://www.xing.com/profile/Marwan_Albutrus/web_profiles?nwt_nav=profile">Marwan Albutrus</a><br>

         <!-- Distributed By <a href="/home" target="_blank"><title>Mero Store</title></a> -->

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