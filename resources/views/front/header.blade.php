<header class="header_section">
   <style>

   </style>
   <div class="container">

      <nav class="navbar navbar-expand-lg custom_nav-container ">

         <a class="navbar-brand" href="{{ url('/') }}">
            <img width="250" src="{{ asset('images/logo.png') }}" alt="Mero Logo">
         </a>
         <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""> </span>
         </button>

         <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav">

               <li class="nav-item active">
                  <a class="nav-link" href="{{url('/')}}">Home <span class="sr-only">(current)</span></a>
               </li>
               <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"> <span class="nav-label">Pages <span class="caret"></span></a>
                  <ul class="dropdown-menu">
                     <li><a href="/front/about.html">About</a></li>
                     <li><a href="/front/testimonial.html">Testimonial</a></li>
                  </ul>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="{{url('/pro')}}">Products</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="{{url('/post_cat')}}">Blog</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="{{url('/contact')}}">Contact</a>
                  @php
                  $cart_count = 0;

                  if(Auth::check()) {
                  $cart_count = \App\Models\cart::where('user_id', Auth::id())->count();
                  }
                  @endphp
               <li class="nav-item">
                  <a class="nav-link d-flex align-items-center" href="{{url('show_cart')}}">
                     Cart

                     @if($cart_count > 0)
                     <span style="
            margin-left:6px;
            background:red;
            color:white;
            border-radius:50%;
            width:18px;
            height:18px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:10px;
            font-weight:bold;
        ">
                        {{ $cart_count }}
                     </span>
                     @endif
                  </a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="{{url('show_order')}}">Orders</a>
               </li>

               @php
               $header_categories = \App\Models\catagory::all();
               @endphp
               <!-- search store -->
               <li class="nav-item position-relative">

                  <button class="btn my-2 my-sm-0 nav_search-btn"
                     type="button"
                     id="search-toggle">
                     <i class="fa fa-search" aria-hidden="true"></i>
                  </button>

                  <form id="search-box"
                     action="{{url('/search_product')}}"
                     method="GET"
                     style="
      display:none;
      position:absolute;
      top:45px;
      right:0;
      z-index:999;
      width:280px;
      ">

                     <input type="text"
                        id="search-input"
                        name="search"
                        placeholder="Search products..."
                        class="form-control"
                        autocomplete="off"
                        style="border-radius:20px;">

                     <div id="search-results"
                        style="
            display:none;
            background:white;
            border:1px solid #ddd;
            border-radius:10px;
            margin-top:5px;
            max-height:250px;
            overflow-y:auto;
         ">
                     </div>

                     <div style="margin-top:8px; background:white; padding:8px; border-radius:10px;">
                        <h4>Catagories:</h4>
                        <a href="{{url('/pro')}}" class="btn btn-sm btn-dark m-1">All</a>

                        @foreach($header_categories as $cat)
                        <a href="{{url('/filter_category', $cat->catagory_name)}}"
                           class="btn btn-sm btn-outline-danger m-1">
                           {{$cat->catagory_name}}
                        </a>
                        @endforeach
                     </div>
                  </form>
               </li>
               <!-- search script -->
               <script>
                  const searchToggle = document.getElementById('search-toggle');
                  const searchBox = document.getElementById('search-box');

                  searchToggle.addEventListener('click', function(e) {
                     e.stopPropagation();

                     if (searchBox.style.display === 'none') {
                        searchBox.style.display = 'block';
                        setTimeout(() => {
                           searchBox.querySelector('input').focus();
                        }, 50);
                     } else {
                        searchBox.style.display = 'none';
                     }
                  });

                  searchBox.addEventListener('click', function(e) {
                     e.stopPropagation();
                  });

                  document.addEventListener('click', function() {
                     searchBox.style.display = 'none';
                  });
               </script>

               <!-- search index script -->
               <script>
                  document.getElementById('search-input').addEventListener('input', function() {

                     let search = this.value;

                     if (search.length < 1) {
                        document.getElementById('search-results').style.display = 'none';
                        return;
                     }

                     fetch('/live_search?search=' + encodeURIComponent(search))
                        .then(response => response.json())
                        .then(data => {

                           if (this.value !== search) return;
                           let results = document.getElementById('search-results');

                           results.innerHTML = '';

                           if (data.length > 0) {

                              data.forEach(product => {

                                 const link = document.createElement('a');
                                 link.href = '/product_detailes/' + encodeURIComponent(product.id);
                                 link.textContent = product.title;
                                 link.style.cssText = 'display:block;padding:10px;text-decoration:none;color:black;border-bottom:1px solid #eee';
                                 results.appendChild(link);
                              });

                              results.style.display = 'block';

                           } else {

                              results.innerHTML = `
                <div style="padding:10px;color:red;">
                    No products found
                </div>
            `;

                              results.style.display = 'block';
                           }

                        });

                  });
               </script>

               </li>

               <!-- <li class="nav-item">
                           <a class="nav-link" href="#">
                              <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 456.029 456.029" style="enable-background:new 0 0 456.029 456.029;" xml:space="preserve">
                                 <g>
                                    <g>
                                       <path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248
                                          c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" />
                                    </g>
                                 </g>
                                 <g>
                                    <g>
                                       <path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48
                                          C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064
                                          c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4
                                          C457.728,97.71,450.56,86.958,439.296,84.91z" />
                                    </g>
                                 </g>
                                 <g>
                                    <g>
                                       <path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296
                                          c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" />
                                    </g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                                 <g>
                                 </g>
                              </svg>
                           </a>
                        </li> -->


               <!-- login auth -->
               @if(Route::has('login'))

               @auth

               <li class="nav-item dropdown user-menu">

                  <a class="nav-link dropdown-toggle"
                     href="#"
                     id="userDropdown"
                     role="button"
                     data-toggle="dropdown"
                     aria-haspopup="true"
                     aria-expanded="false">

                     {{ Auth::user()->name }}

                  </a>

                  <div class="dropdown-menu dropdown-menu-right"
                     aria-labelledby="userDropdown">

                     <a class="dropdown-item"
                        href="{{ route('profile.show') }}">
                        Profile
                     </a>

                     @if(Auth::user()->usertybe == 1)
                     <a class="dropdown-item"
                        href="{{ url('/redirect') }}">
                        Admin Dashboard
                     </a>
                     @endif

                     <div class="dropdown-divider"></div>

                     <form method="POST"
                        action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                           class="dropdown-item">
                           Logout
                        </button>
                     </form>

                  </div>

               </li>

               @else
               <li class="nav-item auth-nav-item">
                  <a class="nav-link auth-link"
                     href="{{ route('login') }}">
                     Login
                  </a>
               </li>

               <li class="nav-item auth-nav-item">
                  <a class="nav-link auth-link register-link"
                     href="{{ route('register') }}">
                     Register
                  </a>
               </li>

               @endauth

               @endif

            </ul>
         </div>
      </nav>
   </div>
</header>