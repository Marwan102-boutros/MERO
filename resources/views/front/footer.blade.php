<footer>
   <div class="container">
      <div class="row">
         <div class="col-md-4">
            <div class="full">
               <div class="logo_footer">
                  <a href="{{ url('/') }}">
                     <img width="210" src="{{ asset('images/logo.png') }}" alt="Mero E-Commerce Logo">
                  </a>
               </div>
               <div class="information_f">
                  <p><strong>ADDRESS:</strong> Cologne, Germany</p>
                  <p><strong>TELEPHONE:</strong> +49 221 000000</p>
                  <p><strong>EMAIL:</strong> shop@example.test</p>
               </div>
            </div>
         </div>
         <div class="col-md-8">
            <div class="row">
               <div class="col-md-7">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="widget_menu">
                           <h3>Menu</h3>
                           <ul>
                              <li>
                                 <a href="{{ url('/') }}">Home</a>
                              </li>

                              <li>
                                 <a href="{{ url('/pro') }}">Products</a>
                              </li>

                              <li>
                                 <a href="{{ url('/post_cat') }}">Blog</a>
                              </li>

                              <li>
                                 <a href="{{ url('/show_cart') }}">Cart</a>
                              </li>

                              <li>
                                 <a href="{{ url('/show_order') }}">Orders</a>
                              </li>

                              <li>
                                 <a href="{{ url('/contact') }}">Contact</a>
                              </li>
                           </ul>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="widget_menu">
                           <h3>Account</h3>
                           <ul>
                              @auth
                              <li>
                                 <a href="{{ route('profile.show') }}">My Account</a>
                              </li>

                              <li>
                                 <a href="{{ url('/show_order') }}">My Orders</a>
                              </li>

                              <li>
                                 <a href="{{ url('/show_cart') }}">My Cart</a>
                              </li>
                              @else
                              <li>
                                 <a href="{{ route('login') }}">Login</a>
                              </li>

                              <li>
                                 <a href="{{ route('register') }}">Register</a>
                              </li>
                              @endauth

                              <li>
                                 <a href="{{ url('/pro') }}">Shopping</a>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-md-5">
                  <div class="widget_menu">
                     <h3>Newsletter</h3>
                     <div class="information_f">
                        <p>Subscribe by our newsletter and get update protidin.</p>
                     </div>
                     <div class="form_sub">
                        <form>
                           <fieldset>
                              <div class="field">
                                 <input type="email" placeholder="Enter Your Mail" name="email" />
                                 <input type="submit" value="Subscribe" />
                              </div>
                           </fieldset>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</footer>