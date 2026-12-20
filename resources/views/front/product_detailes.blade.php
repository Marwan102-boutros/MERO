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
    <title>
        <title>Mero E-Commerce</title>
    </title>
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
        <section class="product_section layout_padding">
            <div class="container">
                <div class="heading_container heading_center">
                    <h2>
                        Products <span>details</span>
                    </h2>
                </div>
                <div class="product-details-vertical">

                    <div class="product-full-block">

                        @php
                        $galleryImages = [];

                        $galleryImages[] = asset('product/'.$products->image);

                        foreach ($gallery as $image) {
                        $galleryImages[] = asset('product_gallery/'.$image->image);
                        }
                        @endphp

                        <div class="gallery-wrapper">

                            <button type="button" id="gallery-prev" class="gallery-arrow gallery-arrow-left">
                                ‹
                            </button>

                            <img id="main-image"
                                src="{{ $galleryImages[0] }}"
                                alt="{{ $products->title }}"
                                class="gallery-main">

                            <button type="button" id="gallery-next" class="gallery-arrow gallery-arrow-right">
                                ›
                            </button>

                        </div>

                        <div class="gallery-thumbnails">
                            @foreach($galleryImages as $index => $image)
                            <img src="{{ $image }}"
                                class="gallery-thumb {{ $index == 0 ? 'active-thumb' : '' }}"
                                data-index="{{ $index }}">
                            @endforeach
                        </div>

                        <hr>
                        @if(session()->has('message'))
                        <div class="alert alert-danger">
                            {{ session()->get('message') }}
                        </div>
                        @endif

                        @php
                        $variantData = $p_details->map(function ($variant) {
                        return [
                        'id' => $variant->id,
                        'size' => $variant->size,
                        'color' => $variant->color,
                        'quantity' => $variant->quantity,
                        'price' => $variant->price,
                        'discount' => $variant->discount,
                        'variant_image' => $variant->variant_image
                        ? asset('variant_images/' . $variant->variant_image)
                        : null,
                        ];
                        })->values();
                        @endphp
                        <textarea id="variant-data-json" hidden>{{ $variantData->toJson() }}</textarea>
                    </div>
                </div>
                <div class="product-full-block">
                    <div class="product-details-card">

                        <h4 style="font-size:30px;">
                            {{$products->title}}
                        </h4>

                        <hr>

                        <h6>
                            <span style="color:blue;font-size:20px;">Description :</span>
                        </h6>

                        <p>{{$products->desc}}</p>

                        <hr>

                        @php
                        $price = is_numeric($products->price) ? (float)$products->price : 0;
                        $discount = is_numeric($products->discount) ? (float)$products->discount : 0;
                        $final_price = $price - ($price * $discount / 100);
                        @endphp
                        <div id="product-price-display">

                            <h6 id="sale-price-row" style="{{ $discount > 0 ? '' : 'display:none;' }}">
                                <span style="color:red;font-size:20px;">Sale Price : </span>

                                <span id="sale-price"
                                    style="color:red;font-weight:bold;">
                                    ${{ number_format($final_price, 2) }}
                                </span>

                                <span id="discount-badge"
                                    class="badge badge-danger">
                                    {{ $discount }}% OFF
                                </span>
                            </h6>

                            <br id="price-break" style="{{ $discount > 0 ? '' : 'display:none;' }}">

                            <h6 id="original-price-row"
                                style="{{ $discount > 0 ? '' : 'display:none;' }}">

                                <span style="color:red;font-size:20px;">
                                    Original Price :
                                </span>

                                <span id="original-price"
                                    style="text-decoration-line:line-through;color:gray;">
                                    ${{ number_format($price, 2) }}
                                </span>
                            </h6>

                            <h6 id="regular-price-row"
                                style="{{ $discount > 0 ? 'display:none;' : '' }}">

                                <span style="color:red;font-size:20px;">Price : </span>

                                <span id="regular-price">
                                    ${{ number_format($price, 2) }}
                                </span>
                            </h6>

                        </div>
                        <!-- Customer Rating -->

                        <div class="product-details-card review-summary-card mt-4">

                            <h4>Customer Rating</h4>

                            @if($reviewCount > 0)

                            <h3 style="color:#f5c542;">
                                {{ number_format($averageRating,1) }} ★
                            </h3>

                            <p>
                                Based on {{ $reviewCount }} review(s)
                            </p>


                            <div class="mt-4">

                                @for($i = 5; $i >= 1; $i--)

                                <div style="display:flex;align-items:center;margin-bottom:10px;">

                                    <div style="width:70px;">
                                        {{ $i }} ★
                                    </div>

                                    <div style="flex:1;
                                     background:#e9ecef;
                                     height:12px;
                                     border-radius:20px;
                                     overflow:hidden;
                                     margin:0 10px;">
                                        <div style="
                                        width:{{ $ratingDistribution[$i]['percentage'] }}%;
                                        height:100%;
                                        background:#f5c542;">
                                        </div>
                                    </div>

                                    <div style="width:60px;">
                                        {{ $ratingDistribution[$i]['percentage'] }}%
                                    </div>

                                </div>

                                @endfor

                            </div>


                            @else

                            <p>No reviews yet.</p>

                            @endif

                        </div>


                        <form action="{{url('add_cart',$products->id)}}" method="post" id="add-cart-form">
                            @csrf
                            @if($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
                            <input type="hidden" name="variant_id" id="variant_id">

                            <div class="row">

                                <div class="col">
                                    <div class="form-group">
                                        <label>Quantity:</label>
                                        <input type="number"
                                            class="form-control"
                                            id="quan"
                                            min="1"
                                            value="1"
                                            name="uquan">
                                    </div>
                                </div>

                            </div>

                            @if($p_details->isNotEmpty())
                            <div class="form-group mt-3">
                                <label>Size:</label>
                                <div id="size-options">
                                    @foreach($size as $size_data)
                                    @if($p_details->where('size', $size_data->id)->count() > 0)
                                    <button type="button"
                                        class="btn btn-outline-dark m-1 size-btn"
                                        data-size="{{$size_data->id}}">
                                        {{$size_data->type}}
                                    </button>
                                    @endif
                                    @endforeach
                                </div>
                            </div>

                            @php
                            $availableColorIds = $p_details
                            ->pluck('color')
                            ->unique()
                            ->values();
                            @endphp

                            <div id="color-options">
                                @foreach($color->whereIn('id', $availableColorIds) as $color_data)
                                <button type="button"
                                    class="btn btn-outline-danger m-1 color-btn"
                                    data-color="{{ $color_data->id }}">
                                    {{ $color_data->color_name }}
                                </button>
                                @endforeach
                            </div>

                            @endif
                            <small id="variant-message" class="text-danger d-block mt-2"></small>

                            <div class="col mt-3">
                                @if($products->quan > 0 && ($p_details->isEmpty() || $p_details->max('quantity') > 0))
                                <button type="submit" class="btn btn-primary bg-info">
                                    Add To Cart
                                </button>
                                @else
                                <button type="button" class="btn btn-danger" disabled>
                                    Out Of Stock
                                </button>
                                @endif
                            </div>

                        </form>
                        @if(Auth::check())

                        @if($canReview || $userReview)

                        <div class="product-details-card review-form-card mt-4">

                            <h4>
                                {{ $userReview ? 'Update Your Review' : 'Leave a Review' }}
                            </h4>

                            <form action="{{ url('/submit_review') }}" method="POST">
                                @csrf

                                <input type="hidden"
                                    name="product_id"
                                    value="{{ $products->id }}">

                                <div class="star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="star" data-value="{{ $i }}">
                                        {{ $userReview && $i <= $userReview->rating ? '★' : '☆' }}
                                        </span>
                                        @endfor
                                </div>

                                <input
                                    type="hidden"
                                    name="rating"
                                    id="rating-value"
                                    value="{{ $userReview->rating ?? '' }}"
                                    required>

                                <div class="form-group mt-3">
                                    <label>Comment</label>

                                    <textarea
                                        name="comment"
                                        rows="4"
                                        class="form-control"
                                        placeholder="Write your review...">{{ old('comment', $userReview->comment ?? '') }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-primary bg-danger">
                                    {{ $userReview ? 'Update Review' : 'Submit Review' }}
                                </button>

                            </form>

                        </div>

                        @else

                        <div class="alert alert-info mt-4">
                            You can review this product after purchasing it and receiving your order.
                        </div>

                        @endif

                        @else

                        <div class="alert alert-info mt-4">
                            Please log in to review this product.
                        </div>

                        @endif


                        <div class="product-details-card customer-reviews-card mt-4">

                            <h4>Customer Reviews</h4>

                            @forelse($reviews as $review)

                            <hr>

                            <strong>
                                {{ optional($review->user)->name ?? 'User' }}
                            </strong>

                            <br>

                            <span style="color:#f5c542;font-size:20px;">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <=$review->rating)
                                    ★
                                    @else
                                    ☆
                                    @endif
                                    @endfor
                            </span>

                            <br>

                            <small>
                                {{ $review->created_at->format('d M Y') }}
                            </small>

                            @if($review->comment)
                            <p class="mt-2">
                                {{ $review->comment }}
                            </p>
                            @endif

                            @empty

                            <p>No reviews yet.</p>

                            @endforelse

                        </div>
                    </div>

                </div>

                <div class="btn-box">
                    <a href="">
                        View All products
                    </a>
                </div>
            </div>

        </section>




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


        @php
        $colorGalleryData = $colorGalleries->map(function ($images) {
        return $images->map(function ($image) {
        return asset('variant_galleries/' . $image->image);
        })->values();
        });
        @endphp

        <textarea id="original-gallery-data" hidden>{{ json_encode($galleryImages) }}</textarea>
        <textarea id="color-gallery-data" hidden>{{ $colorGalleryData->toJson() }}</textarea>

        <!-- Product gallery, color galleries, variants and rating -->
        <script>
            (function() {
                const mainImage = document.getElementById('main-image');
                const prevButton = document.getElementById('gallery-prev');
                const nextButton = document.getElementById('gallery-next');
                const thumbnailsContainer = document.querySelector('.gallery-thumbnails');

                const originalGalleryElement = document.getElementById('original-gallery-data');
                const colorGalleryElement = document.getElementById('color-gallery-data');
                const variantDataElement = document.getElementById('variant-data-json');

                const originalGalleryImages = originalGalleryElement ?
                    JSON.parse(originalGalleryElement.value) : [];

                window.colorGalleries = colorGalleryElement ?
                    JSON.parse(colorGalleryElement.value) : {};

                const variants = variantDataElement ?
                    JSON.parse(variantDataElement.value) : [];

                window.originalGalleryImages = [...originalGalleryImages];
                window.activeGalleryImages = [...originalGalleryImages];
                window.currentGalleryIndex = 0;

                function updateGallery() {
                    if (
                        !mainImage ||
                        !thumbnailsContainer ||
                        !window.activeGalleryImages.length
                    ) {
                        return;
                    }

                    mainImage.src =
                        window.activeGalleryImages[window.currentGalleryIndex];

                    thumbnailsContainer
                        .querySelectorAll('.gallery-thumb')
                        .forEach(function(thumbnail) {
                            thumbnail.classList.remove('active-thumb');
                        });

                    const activeThumbnail = thumbnailsContainer.querySelector(
                        '.gallery-thumb[data-index="' +
                        window.currentGalleryIndex +
                        '"]'
                    );

                    if (activeThumbnail) {
                        activeThumbnail.classList.add('active-thumb');
                        activeThumbnail.scrollIntoView({
                            behavior: 'smooth',
                            block: 'nearest',
                            inline: 'center'
                        });
                    }
                }

                function renderGallery(images) {
                    const safeImages = Array.isArray(images) ?
                        images.filter(Boolean) : [];

                    if (!mainImage || !thumbnailsContainer || !safeImages.length) {
                        return;
                    }

                    window.activeGalleryImages = [...safeImages];
                    window.currentGalleryIndex = 0;

                    thumbnailsContainer.innerHTML = '';

                    window.activeGalleryImages.forEach(function(image, index) {
                        const thumbnail = document.createElement('img');

                        thumbnail.src = image;
                        thumbnail.alt = 'Product thumbnail';
                        thumbnail.className = 'gallery-thumb';
                        thumbnail.dataset.index = index;

                        thumbnail.addEventListener('click', function() {
                            window.currentGalleryIndex = index;
                            updateGallery();
                        });

                        thumbnailsContainer.appendChild(thumbnail);
                    });

                    updateGallery();
                }

                window.renderProductGallery = renderGallery;

                if (prevButton) {
                    prevButton.addEventListener('click', function() {
                        if (!window.activeGalleryImages.length) {
                            return;
                        }

                        window.currentGalleryIndex =
                            (window.currentGalleryIndex - 1 +
                                window.activeGalleryImages.length) %
                            window.activeGalleryImages.length;

                        updateGallery();
                    });
                }

                if (nextButton) {
                    nextButton.addEventListener('click', function() {
                        if (!window.activeGalleryImages.length) {
                            return;
                        }

                        window.currentGalleryIndex =
                            (window.currentGalleryIndex + 1) %
                            window.activeGalleryImages.length;

                        updateGallery();
                    });
                }

                // Initialize the default product gallery.
                renderGallery(window.originalGalleryImages);

                let selectedSize = null;
                let selectedColor = null;

                const sizeButtons = document.querySelectorAll('.size-btn');
                const colorButtons = document.querySelectorAll('.color-btn');
                const variantInput = document.getElementById('variant_id');
                const variantMessage = document.getElementById('variant-message');
                const quantityInput = document.getElementById('quan');
                const addCartForm = document.getElementById('add-cart-form');
                const salePriceRow = document.getElementById('sale-price-row');
                const salePrice = document.getElementById('sale-price');
                const discountBadge = document.getElementById('discount-badge');
                const originalPriceRow = document.getElementById('original-price-row');
                const originalPrice = document.getElementById('original-price');
                const regularPriceRow = document.getElementById('regular-price-row');
                const regularPrice = document.getElementById('regular-price');
                const priceBreak = document.getElementById('price-break');

                function updateVariantPrice(variant) {
                    const price = Number(variant.price) || 0;
                    const discount = Number(variant.discount) || 0;
                    const finalPrice = price - (price * discount / 100);

                    if (discount > 0) {
                        salePrice.textContent = '$' + finalPrice.toFixed(2);
                        originalPrice.textContent = '$' + price.toFixed(2);
                        discountBadge.textContent = discount + '% OFF';

                        salePriceRow.style.display = '';
                        originalPriceRow.style.display = '';
                        priceBreak.style.display = '';
                        regularPriceRow.style.display = 'none';
                    } else {
                        regularPrice.textContent = '$' + price.toFixed(2);

                        salePriceRow.style.display = 'none';
                        originalPriceRow.style.display = 'none';
                        priceBreak.style.display = 'none';
                        regularPriceRow.style.display = '';
                    }
                }

                function showVariantMessage(message, isSuccess) {
                    if (!variantMessage) {
                        return;
                    }

                    variantMessage.classList.toggle('text-success', isSuccess);
                    variantMessage.classList.toggle('text-danger', !isSuccess);
                    variantMessage.innerText = message;
                }

                function changeColorGallery() {
                    if (!selectedColor || typeof window.renderProductGallery !== 'function') {
                        return;
                    }

                    const selectedGallery =
                        window.colorGalleries[String(selectedColor)];

                    if (
                        Array.isArray(selectedGallery) &&
                        selectedGallery.length > 0
                    ) {
                        window.renderProductGallery(selectedGallery);
                    } else {
                        window.renderProductGallery(
                            window.originalGalleryImages
                        );
                    }
                }

                function checkVariant() {
                    if (!variantInput || !quantityInput) {
                        return;
                    }

                    if (!selectedSize || !selectedColor) {
                        variantInput.value = '';
                        quantityInput.removeAttribute('max');
                        showVariantMessage(
                            'Please select size and color',
                            false
                        );
                        return;
                    }

                    const variant = variants.find(function(item) {
                        return (
                            String(item.size) === String(selectedSize) &&
                            String(item.color) === String(selectedColor)
                        );
                    });

                    if (!variant) {
                        variantInput.value = '';
                        quantityInput.removeAttribute('max');
                        showVariantMessage(
                            'This size/color combination is not available',
                            false
                        );
                        return;
                    }

                    if (Number(variant.quantity) <= 0) {
                        variantInput.value = '';
                        quantityInput.max = 0;
                        showVariantMessage(
                            'This variant is out of stock',
                            false
                        );
                        return;
                    }

                    variantInput.value = variant.id;
                    quantityInput.max = variant.quantity;

                    updateVariantPrice(variant);

                    if (Number(quantityInput.value) > Number(variant.quantity)) {
                        quantityInput.value = variant.quantity;
                    }

                    showVariantMessage(
                        'Available in stock: ' + variant.quantity,
                        true
                    );
                }

                sizeButtons.forEach(function(button) {
                    button.addEventListener('click', function() {
                        selectedSize = this.dataset.size;

                        sizeButtons.forEach(function(item) {
                            item.classList.remove('selected-size');
                        });

                        this.classList.add('selected-size');
                        checkVariant();
                    });
                });

                colorButtons.forEach(function(button) {
                    button.addEventListener('click', function() {
                        selectedColor = this.dataset.color;

                        colorButtons.forEach(function(item) {
                            item.classList.remove('selected-color');
                        });

                        this.classList.add('selected-color');
                        changeColorGallery();
                        checkVariant();
                    });
                });

                if (quantityInput) {
                    quantityInput.addEventListener('input', function() {
                        const max = Number(this.max);
                        const value = Number(this.value);

                        if (!Number.isFinite(max) || max <= 0) {
                            return;
                        }

                        if (value > max) {
                            this.value = max;
                            showVariantMessage(
                                'Only ' + max + ' items available in stock',
                                false
                            );
                        }
                    });
                }

                if (addCartForm) {
                    addCartForm.addEventListener('submit', function(event) {
                        if (variants.length > 0 && !variantInput.value) {
                            event.preventDefault();
                            showVariantMessage(
                                'Please select an available size and color',
                                false
                            );
                        }
                    });
                }

                const stars = document.querySelectorAll('.star-rating .star');
                const ratingInput = document.getElementById('rating-value');

                if (ratingInput) {
                    stars.forEach(function(star) {
                        star.addEventListener('click', function() {
                            const rating = Number(this.dataset.value);
                            ratingInput.value = rating;

                            stars.forEach(function(item) {
                                item.innerText =
                                    Number(item.dataset.value) <= rating ?
                                    '★' :
                                    '☆';
                            });
                        });
                    });
                }
            })();
        </script>


</body>

</html>