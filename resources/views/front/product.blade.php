<section class="product_section layout_padding">
    <div class="container">
            <div class="heading_container heading_center">
                <h2>
                    Our <span>Products</span>
                </h2>
            </div>

            <!-- <div class="row mb-4">
            <div class="col-md-6 offset-md-3">
                <form action="{{url('/search_product')}}" method="GET">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search products..."
                           value="{{ $search ?? '' }}">

                    <button type="submit" class="btn btn-primary mt-2">
                        Search
                    </button>

                    @if(isset($search))
                        <a href="{{url('/')}}" class="btn btn-secondary mt-2">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div> -->


            <!-- search -->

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
                                    Add to Cart
                                </a>
                            </div>
                        </div>

                        <div class="img-box">
                            <img src="product/{{$product->image}}" alt="">
                        </div>

                        <div class="detail-box">
                            <h5>
                                {{$product->title}}
                            </h5>

                            @php
                            $price = is_numeric($product->price) ? (float)$product->price : 0;
                            $discount = is_numeric($product->discount) ? (float)$product->discount : 0;
                            $final_price = $price - ($price * $discount / 100);
                            @endphp

                            @if($discount > 0)
                            <h6 style="color:#f7444e;">
                                ${{ number_format($final_price, 2) }}
                            </h6>

                            <small style="text-decoration:line-through;color:gray;">
                                ${{ number_format($price, 2) }}
                            </small>
                            @else
                            <h6>
                                ${{ number_format($price, 2) }}
                            </h6>
                            @endif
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

            <div class="btn-box">
                <a href="{{url('/')}}">
                    View All Products
                </a>
            </div>

    </div>
</section>