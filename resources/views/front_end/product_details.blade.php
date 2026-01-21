@extends('front_end.template.layout')
@section('content')
<main>
    <section class="product-single product-single__type-7 container">
    @php
        $imageString = $product->image;
        $images = explode(',', $imageString);
        
    @endphp
      <div class="row">
        <div class="col-lg-7">
          <div class="mb-md-1 pb-md-3"></div>
          <div class="product-single__media" data-media-type="grid-image">
            <div class="product-single__image">
              @foreach($images as $image)
              @if($image)
              <div class="product-single__image-item" href="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $image)}}" data-fancybox="gallery">
                <img loading="lazy" class="h-auto" src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $image)}}" width="798" height="740" alt="">
              </div>
              @endif
              @endforeach
              
            </div>
          </div>
          {{-- <div class="product-single__additional-info">
            <a href="#" data-bs-toggle="modal" data-bs-target="#deliveryModal">Composition and Care</a>
            <a href="#" data-bs-toggle="modal" data-bs-target="#deliveryModal">In-Store Availability</a>
            <a href="#" data-bs-toggle="modal" data-bs-target="#deliveryModal">Delivery and Return</a>
          </div> --}}
        </div>
        <div class="col-lg-5">
          <div class="sticky-content">
            <div class="mb-md-1 pb-md-3"></div>
            <div class="d-flex justify-content-between mb-4 pb-md-2">
              <div class="breadcrumb mb-0 d-none d-md-block flex-grow-1">
                <a href="{{ route('home') }}" class="menu-link menu-link_us-s text-uppercase fw-medium">Home</a>
                <span class="breadcrumb-separator menu-link fw-medium ps-1 pe-1">/</span>
                @php $category = $categories->first(); @endphp

                <a href="{{ route('categoryproducts', ['id' => $category->id]) }}" class="menu-link menu-link_us-s text-uppercase fw-medium">{{ $category->name }}</a>
              </div><!-- /.breadcrumb -->  
              <div class="product-single__prev-next d-flex align-items-center justify-content-between justify-content-md-end flex-grow-1">
                <a href="{{ route('productdetails', ['id' => $prevProductInfo->id]) }}" class="text-uppercase fw-medium"><svg class="mb-1px" width="10" height="10" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg"><use href="#icon_prev_md" /></svg><span class="menu-link menu-link_us-s">Prev</span></a>
                <a href="{{ route('productdetails', ['id' => $nextProductInfo->id]) }}" class="text-uppercase fw-medium"><span class="menu-link menu-link_us-s">Next</span><svg class="mb-1px" width="10" height="10" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg"><use href="#icon_next_md" /></svg></a>
              </div><!-- /.shop-acs -->
            </div>
            <h1 class="product-single__name">{{ $product->product_name }}</h1>
            <!-- <div class="product-single__rating">
              <div class="reviews-group d-flex">
                <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg"><use href="#icon_star" /></svg>
                <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg"><use href="#icon_star" /></svg>
                <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg"><use href="#icon_star" /></svg>
                <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg"><use href="#icon_star" /></svg>
                <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg"><use href="#icon_star" /></svg>
              </div>
              <span class="reviews-note text-lowercase text-secondary ms-1">8k+ reviews</span>
            </div> -->
            <div class="product-single__price">
                @php
                    $regularPrice = $product->regular_price;
                    $salePrice = $product->sale_price;
                    $discount = 0;

                    // Calculate discount percentage if there's a sale price
                    if ($salePrice && $regularPrice > $salePrice) {
                        $discount = round((($regularPrice - $salePrice) / $regularPrice) * 100);
                        $saveAmount = $regularPrice - $salePrice;
                    }
                @endphp
              <span class="current-price">AED {{ number_format($regularPrice, 2) }} </span>
            </div>
            <div class="product-single__short-desc">
              <p>{{ $product->product_desc ?? '' }}</p>
            </div>
            <form name="addtocart-form" method="post">
              {{-- <div class="product-single__swatches">
                <div class="product-swatch text-swatches">
                  <label>Sizes</label>
                  <div class="swatch-list">
                    <input type="radio" name="size" id="swatch-1">
                    <label class="swatch js-swatch" for="swatch-1" aria-label="Extra Small" data-bs-toggle="tooltip" data-bs-placement="top" title="Extra Small">XS</label>
                    <input type="radio" name="size" id="swatch-2" checked>
                    <label class="swatch js-swatch" for="swatch-2" aria-label="Small" data-bs-toggle="tooltip" data-bs-placement="top" title="Small">S</label>
                    <input type="radio" name="size" id="swatch-3">
                    <label class="swatch js-swatch" for="swatch-3" aria-label="Middle" data-bs-toggle="tooltip" data-bs-placement="top" title="Middle">M</label>
                    <input type="radio" name="size" id="swatch-4">
                    <label class="swatch js-swatch" for="swatch-4" aria-label="Large" data-bs-toggle="tooltip" data-bs-placement="top" title="Large">L</label>
                    <input type="radio" name="size" id="swatch-5">
                    <label class="swatch js-swatch" for="swatch-5" aria-label="Extra Large" data-bs-toggle="tooltip" data-bs-placement="top" title="Extra Large">XL</label>
                  </div>
                  <a href="#" class="sizeguide-link" data-bs-toggle="modal" data-bs-target="#sizeGuide">Size Guide</a>
                </div>
                <div class="product-swatch color-swatches">
                  <label>Color</label>
                  <div class="swatch-list">
                    <input type="radio" name="color" id="swatch-11">
                    <label class="swatch swatch-color js-swatch" for="swatch-11" aria-label="Black" data-bs-toggle="tooltip" data-bs-placement="top" title="Black" style="color: #222"></label>
                    <input type="radio" name="color" id="swatch-12" checked>
                    <label class="swatch swatch-color js-swatch" for="swatch-12" aria-label="Red" data-bs-toggle="tooltip" data-bs-placement="top" title="Red" style="color: #C93A3E"></label>
                    <input type="radio" name="color" id="swatch-13">
                    <label class="swatch swatch-color js-swatch" for="swatch-13" aria-label="Grey" data-bs-toggle="tooltip" data-bs-placement="top" title="Grey" style="color: #E4E4E4"></label>
                  </div>
                </div>
              </div> --}}
              @if($attributes->where('attribute_name', 'Type')->count() > 0 || $attributes->where('attribute_name', 'Color')->count() > 0)
              <div class="product-single__swatches">
                @php
                $checked=1;
                @endphp
                  <!-- Sizes Swatch -->
                  @if($attributes->where('attribute_name', 'Type')->count() > 0)
                      <div class="product-swatch text-swatches">
                          <label>Type</label>
                          <div class="swatch-list">
                              @foreach($product_attributes as $size)
                                  <input type="radio" name="size" id="swatch-{{ $loop->index }}" value="{{ $size->attribute_values }}" {{($checked==1)?'checked':''}}>
                                  <label class="swatch js-swatch" for="swatch-{{ $loop->index }}" 
                                         aria-label="{{ $size->attribute_values }}" 
                                         data-bs-toggle="tooltip" data-bs-placement="top" 
                                         title="{{ $size->attribute_values }}"  onclick="redirectToProductPage({{$size->product_id}},{{$size->product_attribute_id}})">
                                      {{ $size->attribute_values }}
                                  </label>
                                  @php
                $checked++;
                @endphp
                              @endforeach
                          </div>
                          {{-- <a href="#" class="sizeguide-link" data-bs-toggle="modal" data-bs-target="#sizeGuide">Size Guide</a> --}}
                      </div>
                  @endif
          
                  <!-- Colors Swatch -->
                  @if($attributes->where('attribute_name', 'Color')->count() > 0)
                   @php
                $checked=1;
                @endphp
                      <div class="product-swatch color-swatches">
                          <label>Color</label>
                          <div class="swatch-list">
                              @foreach($product_attributes as $color)
                                  <input type="radio" name="color" id="swatch-color-{{ $loop->index }}" value="{{ $color->attribute_values }}" {{($checked==1)?'checked':''}}>
                                  <label class="mswatch mswatch-color mjs-swatch" for="swatch-color-{{ $loop->index }}" 
                                         aria-label="{{ ucfirst($color->attribute_values) }}" data-bs-toggle="tooltip" 
                                         data-bs-placement="top" title="{{ ucfirst($color->attribute_values) }}" 
                                         style="color: {{ $color->attribute_values }}"
                                         onclick="redirectToProductPage({{$color->product_id}},{{$color->product_attribute_id}})">
                                      <!--{{ $color->attribute_values }}-->
                                  </label>
                                  @php
                $checked++;
                @endphp
                              @endforeach
                          </div>
                      </div>
                  @endif
                  
              </div>
          @endif
          
            
              <div class="product-single__addtocart">
                <div class="qty-control position-relative">
                  <input type="number" name="quantity" value="1" min="1" class="qty-control__number text-center">
                  <div class="qty-control__reduce">-</div>
                  <div class="qty-control__increase">+</div>
                </div><!-- .qty-control -->
                <button type="submit" class="btn btn-primary btn-addto-cart btn-addtocart js-open-aside" href="javascript:void(0);" data-variation_id="{{$product_variant_id}}" data-product-id="{{$product->id}}" >Add to Cart</button>
              </div>
            </form>
            <div class="product-single__addtolinks">
            @php
                                                $userLoggedIn = auth()->check(); 
                                                $userRole = $userLoggedIn ? auth()->user()->role : null;
                                                $loginUrl = route('login'); 
                                                @endphp
                                                @if (isset($product->added_to_wishlist) && $product->added_to_wishlist == 1)
                                                    <a class="menu-link menu-link_us-s add-to-wishlist" href="javascript:void(0);">
                                                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_heart" /></svg>
                                                        <span class="tooltip-label">Available in Wishlist</span>
                                                    </a>
                                                @else
                                                    <a class="menu-link menu-link_us-s add-to-wishlist"
                                                        href="javascript:void(0);"
                                                        @if (!$userLoggedIn || $userRole != 2)
                                                            onclick="openLoginForm()"
                                                        @else
                                                            onclick="addToWishlist(this, {{ $product->id }})"
                                                        @endif
                                                    >
                                                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_heart" /></svg>
                                                        <span class="tooltip-label">Add To Wishlist</span>
                                                    </a>
                                                @endif

              
              <share-button class="share-button">
                {{-- <button class="menu-link menu-link_us-s to-share border-0 bg-transparent d-flex align-items-center">
                  <svg width="16" height="19" viewBox="0 0 16 19" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_sharing" /></svg>
                  <span>Share</span>
                </button> --}}
                <details id="Details-share-template__main" class="m-1 xl:m-1.5" hidden="">
                  <summary class="btn-solid m-1 xl:m-1.5 pt-3.5 pb-3 px-5">+</summary>
                  <div id="Article-share-template__main" class="share-button__fallback flex items-center absolute top-full left-0 w-full px-2 py-4 bg-container shadow-theme border-t z-10">
                    <div class="field grow mr-4">
                      <label class="field__label sr-only" for="url">Link</label>
                      <input type="text" class="field__input w-full" id="url" value="https://uomo-crystal.myshopify.com/blogs/news/go-to-wellness-tips-for-mental-health" placeholder="Link" onclick="this.select();" readonly="">
                    </div>
                    <button class="share-button__copy no-js-hidden">
                      <svg class="icon icon-clipboard inline-block mr-1" width="11" height="13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" viewBox="0 0 11 13">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 1a1 1 0 011-1h7a1 1 0 011 1v9a1 1 0 01-1 1V1H2zM1 2a1 1 0 00-1 1v9a1 1 0 001 1h7a1 1 0 001-1V3a1 1 0 00-1-1H1zm0 10V3h7v9H1z" fill="currentColor"></path>
                      </svg>
                      <span class="sr-only">Copy link</span>
                    </button>
                  </div>
                </details>
              </share-button>
              <script src="js/details-disclosure.js" defer="defer"></script>
              <script src="js/share.js" defer="defer"></script>
            </div>
            <div class="product-single__meta-info">
              {{-- <div class="meta-item">
                <label>SKU:</label>
                <span>N/A</span>
              </div> --}}
              <div class="meta-item">
                <label>Categories:</label>
                <span>
                    {{ $categories->pluck('name')->implode(', ') ?: 'N/A' }}
                </span>
              </div>
              {{-- <div class="meta-item">
                <label>Tags:</label>
                <span>N/A</span>
              </div> --}}
            </div>
            
          <div id="product_single_details_accordion" class="product-single__details-accordion accordion">
            <div class="accordion-item">
              <h5 class="accordion-header" id="accordion-heading-11">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-1" aria-expanded="true" aria-controls="accordion-collapse-1">
                  Description
                  <svg class="accordion-button__icon" viewBox="0 0 14 14"><g aria-hidden="true" stroke="none" fill-rule="evenodd"><path class="svg-path-vertical" d="M14,6 L14,8 L0,8 L0,6 L14,6"></path><path class="svg-path-horizontal" d="M14,6 L14,8 L0,8 L0,6 L14,6"></path></g></svg>
                </button>
              </h5>
              <div id="accordion-collapse-1" class="accordion-collapse collapse show" aria-labelledby="accordion-heading-11" data-bs-parent="#product_single_details_accordion">
                <div class="accordion-body">
                  <div class="product-single__description">

                    {{ $product->product_full_descr }}

                    {{-- <h3 class="block-title mb-4">Sed do eiusmod tempor incididunt ut labore</h3>
                    <p class="content">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
                    <div class="row">
                      <div class="col-lg-6">
                        <h3 class="block-title">Why choose product?</h3>
                        <ul class="list text-list">
                          <li>Creat by cotton fibric with soft and smooth</li>
                          <li>Simple, Configurable (e.g. size, color, etc.), bundled</li>
                          <li>Downloadable/Digital Products, Virtual Products</li>
                        </ul>
                      </div>
                      <div class="col-lg-6">
                        <h3 class="block-title">Sample Number List</h3>
                        <ol class="list text-list">
                          <li>Create Store-specific attrittbutes on the fly</li>
                          <li>Simple, Configurable (e.g. size, color, etc.), bundled</li>
                          <li>Downloadable/Digital Products, Virtual Products</li>
                        </ol>
                      </div>
                    </div>
                    <h3 class="block-title mb-0">Lining</h3>
                    <p class="content">100% Polyester, Main: 100% Polyester.</p> --}}
                  </div>
                </div>
              </div>
            </div><!-- /.accordion-item -->

            <div class="accordion-item">
              <h5 class="accordion-header" id="accordion-heading-2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-2" aria-expanded="false" aria-controls="accordion-collapse-2">
                  Additional Information
                  <svg class="accordion-button__icon" viewBox="0 0 14 14"><g aria-hidden="true" stroke="none" fill-rule="evenodd"><path class="svg-path-vertical" d="M14,6 L14,8 L0,8 L0,6 L14,6"></path><path class="svg-path-horizontal" d="M14,6 L14,8 L0,8 L0,6 L14,6"></path></g></svg>
                </button>
              </h5>
              <div id="accordion-collapse-2" class="accordion-collapse collapse" aria-labelledby="accordion-heading-2" data-bs-parent="#product_single_details_accordion">
                <div class="accordion-body">
                  <div class="product-single__addtional-info">

                    @foreach($features as $feature)
                    <div class="item">

                        <label class="h6"> {{ $feature->name }}</label>
                        <span>{{ $feature->feature_title }}</span>
                    </div>
                @endforeach
                  
                    
                    </div>
                </div>
              </div>
            </div><!-- /.accordion-item -->

            <div class="accordion-item">
              <h5 class="accordion-header" id="accordion-heading-3">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3" aria-expanded="false" aria-controls="accordion-collapse-3">
                  Reviews ({{ $product->total_reviews }}) 
                  <svg class="accordion-button__icon" viewBox="0 0 14 14"><g aria-hidden="true" stroke="none" fill-rule="evenodd"><path class="svg-path-vertical" d="M14,6 L14,8 L0,8 L0,6 L14,6"></path><path class="svg-path-horizontal" d="M14,6 L14,8 L0,8 L0,6 L14,6"></path></g></svg>
                </button>
              </h5>
              <div id="accordion-collapse-3" class="accordion-collapse collapse" aria-labelledby="accordion-heading-3" data-bs-parent="#product_single_details_accordion">
                <div class="accordion-body">
                  <h2 class="product-single__reviews-title">Reviews</h2>
                  <div class="product-single__reviews-list">
                    @foreach($reviews as $review)
                    <div class="product-single__reviews-item" style="display: block">
                        {{-- <div class="customer-avatar">
                            <img loading="lazy" src="{{ asset('front_end/assets/images/avatar.jpg') }}" alt="">
                        </div> --}}
                        <div class="customer-review">
                          <div class="row">
                          <div class="customer-name d-flex align-items-center">
                            <h6>{{ $review->name }}</h6>
                            <div class="reviews-group d-flex" style="margin-left: auto;">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                                        <use href="{{ $i <= $review->rating ? '#icon_star' : '#icon_star_empty' }}" />
                                    </svg>
                                @endfor
                            </div>
                          </div>
                        </div>
                            <div class="review-date">{{ $review->created_at->format('M d, Y') }}</div>
                            <div class="review-text">
                                <p>{{ $review->comment }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="product-single__review-form">
                  <form id="review-form" method="post" action="#" name="customer-review-form">
                    <input type="hidden" id="product_id" name="product_id" value="{{$product->id}}">
                    <input type="hidden" id="type" name="type" value="1">
                    <input type="hidden" id="product_variant_id" name="product_variant_id" value="{{$product->product_variation_type}}">
                    <h5>Be the first to review “{{ $product->product_name }}”</h5>
                    <p>Your email address will not be published. Required fields are marked *</p>
                    <div class="select-star-rating">
                      <label>Your rating *</label>
                      <span class="star-rating">
                        <svg class="star-rating__star-icon" width="12" height="12" fill="#ccc" viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.1429 5.04687C11.1429 4.84598 10.9286 4.76562 10.7679 4.73884L7.40625 4.25L5.89955 1.20312C5.83929 1.07589 5.72545 0.928571 5.57143 0.928571C5.41741 0.928571 5.30357 1.07589 5.2433 1.20312L3.73661 4.25L0.375 4.73884C0.207589 4.76562 0 4.84598 0 5.04687C0 5.16741 0.0870536 5.28125 0.167411 5.3683L2.60491 7.73884L2.02902 11.0871C2.02232 11.1339 2.01563 11.1741 2.01563 11.221C2.01563 11.3951 2.10268 11.5558 2.29688 11.5558C2.39063 11.5558 2.47768 11.5223 2.56473 11.4754L5.57143 9.89509L8.57813 11.4754C8.65848 11.5223 8.75223 11.5558 8.84598 11.5558C9.04018 11.5558 9.12054 11.3951 9.12054 11.221C9.12054 11.1741 9.12054 11.1339 9.11384 11.0871L8.53795 7.73884L10.9688 5.3683C11.0558 5.28125 11.1429 5.16741 11.1429 5.04687Z"/>
                        </svg>
                        <svg class="star-rating__star-icon" width="12" height="12" fill="#ccc" viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.1429 5.04687C11.1429 4.84598 10.9286 4.76562 10.7679 4.73884L7.40625 4.25L5.89955 1.20312C5.83929 1.07589 5.72545 0.928571 5.57143 0.928571C5.41741 0.928571 5.30357 1.07589 5.2433 1.20312L3.73661 4.25L0.375 4.73884C0.207589 4.76562 0 4.84598 0 5.04687C0 5.16741 0.0870536 5.28125 0.167411 5.3683L2.60491 7.73884L2.02902 11.0871C2.02232 11.1339 2.01563 11.1741 2.01563 11.221C2.01563 11.3951 2.10268 11.5558 2.29688 11.5558C2.39063 11.5558 2.47768 11.5223 2.56473 11.4754L5.57143 9.89509L8.57813 11.4754C8.65848 11.5223 8.75223 11.5558 8.84598 11.5558C9.04018 11.5558 9.12054 11.3951 9.12054 11.221C9.12054 11.1741 9.12054 11.1339 9.11384 11.0871L8.53795 7.73884L10.9688 5.3683C11.0558 5.28125 11.1429 5.16741 11.1429 5.04687Z"/>
                        </svg>
                        <svg class="star-rating__star-icon" width="12" height="12" fill="#ccc" viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.1429 5.04687C11.1429 4.84598 10.9286 4.76562 10.7679 4.73884L7.40625 4.25L5.89955 1.20312C5.83929 1.07589 5.72545 0.928571 5.57143 0.928571C5.41741 0.928571 5.30357 1.07589 5.2433 1.20312L3.73661 4.25L0.375 4.73884C0.207589 4.76562 0 4.84598 0 5.04687C0 5.16741 0.0870536 5.28125 0.167411 5.3683L2.60491 7.73884L2.02902 11.0871C2.02232 11.1339 2.01563 11.1741 2.01563 11.221C2.01563 11.3951 2.10268 11.5558 2.29688 11.5558C2.39063 11.5558 2.47768 11.5223 2.56473 11.4754L5.57143 9.89509L8.57813 11.4754C8.65848 11.5223 8.75223 11.5558 8.84598 11.5558C9.04018 11.5558 9.12054 11.3951 9.12054 11.221C9.12054 11.1741 9.12054 11.1339 9.11384 11.0871L8.53795 7.73884L10.9688 5.3683C11.0558 5.28125 11.1429 5.16741 11.1429 5.04687Z"/>
                        </svg>
                        <svg class="star-rating__star-icon" width="12" height="12" fill="#ccc" viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.1429 5.04687C11.1429 4.84598 10.9286 4.76562 10.7679 4.73884L7.40625 4.25L5.89955 1.20312C5.83929 1.07589 5.72545 0.928571 5.57143 0.928571C5.41741 0.928571 5.30357 1.07589 5.2433 1.20312L3.73661 4.25L0.375 4.73884C0.207589 4.76562 0 4.84598 0 5.04687C0 5.16741 0.0870536 5.28125 0.167411 5.3683L2.60491 7.73884L2.02902 11.0871C2.02232 11.1339 2.01563 11.1741 2.01563 11.221C2.01563 11.3951 2.10268 11.5558 2.29688 11.5558C2.39063 11.5558 2.47768 11.5223 2.56473 11.4754L5.57143 9.89509L8.57813 11.4754C8.65848 11.5223 8.75223 11.5558 8.84598 11.5558C9.04018 11.5558 9.12054 11.3951 9.12054 11.221C9.12054 11.1741 9.12054 11.1339 9.11384 11.0871L8.53795 7.73884L10.9688 5.3683C11.0558 5.28125 11.1429 5.16741 11.1429 5.04687Z"/>
                        </svg>
                        <svg class="star-rating__star-icon" width="12" height="12" fill="#ccc" viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.1429 5.04687C11.1429 4.84598 10.9286 4.76562 10.7679 4.73884L7.40625 4.25L5.89955 1.20312C5.83929 1.07589 5.72545 0.928571 5.57143 0.928571C5.41741 0.928571 5.30357 1.07589 5.2433 1.20312L3.73661 4.25L0.375 4.73884C0.207589 4.76562 0 4.84598 0 5.04687C0 5.16741 0.0870536 5.28125 0.167411 5.3683L2.60491 7.73884L2.02902 11.0871C2.02232 11.1339 2.01563 11.1741 2.01563 11.221C2.01563 11.3951 2.10268 11.5558 2.29688 11.5558C2.39063 11.5558 2.47768 11.5223 2.56473 11.4754L5.57143 9.89509L8.57813 11.4754C8.65848 11.5223 8.75223 11.5558 8.84598 11.5558C9.04018 11.5558 9.12054 11.3951 9.12054 11.221C9.12054 11.1741 9.12054 11.1339 9.11384 11.0871L8.53795 7.73884L10.9688 5.3683C11.0558 5.28125 11.1429 5.16741 11.1429 5.04687Z"/>
                        </svg>
                      </span>
                      <input type="hidden"  name="rating"  id="form-input-rating" value="">
                    </div>
                    <div class="mb-4">
                      <textarea id="form-input-review" required  id="message" name="message" class="form-control form-control_gray" placeholder="Your Review" cols="30" rows="8"></textarea>
                    </div>
                    <div class="form-label-fixed mb-4">
                      <label for="form-input-name" class="form-label">Name *</label>
                      <input id="form-input-name"  name="name" value="{{ Auth::check() ? Auth::user()->name : '' }}" placeholder="Enter Name" required  class="form-control form-control-md form-control_gray">
                    </div>
                    <div class="form-label-fixed mb-4">
                      <label for="form-input-email" class="form-label">Email address *</label>
                      <input id="form-input-email"  id="email" type="email" name="email" value="{{ Auth::check() ? Auth::user()->email : '' }}" class="form-control form-control-md form-control_gray">
                    </div>
                    <div class="form-check mb-4">
                      <input class="form-check-input form-check-input_fill" type="checkbox" value="" id="remember_checkbox">
                      <label class="form-check-label" for="remember_checkbox">
                        Save my name, email, and website in this browser for the next time I comment.
                      </label>
                    </div>
                    <div class="form-action">
                      <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                  </form>
                </div>
                </div>
              </div>
            </div><!-- /.accordion-item -->
          </div>

        </div>
      </div>
    </div>
  </section>
  <section class="products-carousel container">
    <h2 class="h3 text-uppercase mb-4 pb-xl-2 mb-xl-4">Related <strong>Products</strong></h2>

    <div id="related_products" class="position-relative">
      <div class="swiper-container js-swiper-slider"
        data-settings='{
          "autoplay": false,
          "slidesPerView": 4,
          "slidesPerGroup": 4,
          "effect": "none",
          "loop": false,
          "pagination": {
            "el": "#related_products .products-pagination",
            "type": "bullets",
            "clickable": true
          },
          "navigation": {
            "nextEl": "#related_products .products-carousel__next",
            "prevEl": "#related_products .products-carousel__prev"
          },
          "breakpoints": {
            "320": {
              "slidesPerView": 2,
              "slidesPerGroup": 2,
              "spaceBetween": 14
            },
            "768": {
              "slidesPerView": 3,
              "slidesPerGroup": 3,
              "spaceBetween": 24
            },
            "992": {
              "slidesPerView": 4,
              "slidesPerGroup": 4,
              "spaceBetween": 30
            }
          }
        }'>
        <div class="swiper-wrapper">
            @foreach($relatedProducts as $product)
             <div class="swiper-slide product-card hover-overlay">
                  <a href="{{ route('productdetails', ['id' => $product->id]) }}" class="link-overlay"></a>
                  @php
                  $images = explode(',', $product->image);
                   $firstImage = isset($images[0]) && !empty($images[0]) ? $images[0] : null;
                   $secondImage = isset($images[1]) ? $images[1] : null; // Set null or a fallback image

                 @endphp
                  <div class="pc__img-wrapper border-1 ">
                    <a href="{{ route('productdetails', ['id' => $product->id]) }}">
                      <img loading="lazy" src="{{ asset('storage/' . config('global.product_image_upload_dir') . '/' . $firstImage) }}" width="330" height="495" alt="" class="pc__img">
                    </a>
                    <div class="anim_appear-center position-absolute w-100 text-center mb-3">
                      <img src="{{  asset('storage/' . config('global.product_image_upload_dir') . '/' .$secondImage)}}" alt="">
                    </div>
                  </div>
                  @php
                        $userLoggedIn = auth()->check(); 
                        $userRole = $userLoggedIn ? auth()->user()->role : null;
                        $loginUrl = route('login'); 
                    @endphp

                    @if (isset($product->added_to_wishlist) && $product->added_to_wishlist == 1)
                        <button class="wishlish-oncard btn btn-round bg-black text-white theme-hover-bg border-0 border-radius-0 d-inline-flex align-items-center justify-content-center text-uppercase py-1 js-add-wishlist active" title="Available in Wishlist">
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <use href="#icon_heart" />
                            </svg>
                        </button>
                    @else
                        <button class="wishlish-oncard btn btn-round bg-black text-white theme-hover-bg border-0 border-radius-0 d-inline-flex align-items-center justify-content-center text-uppercase py-1 js-add-wishlist"
                            title="Add To Wishlist"
                            data-product-id="{{ $product->id }}"
                            @if (!$userLoggedIn || $userRole != 2)
                                
                                onclick="openLoginForm()"
                            @else
                                onclick="addToWishlist(this, {{ $product->id }})"
                            @endif
                        >
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <use href="#icon_heart" />
                            </svg>
                        </button>
                    @endif
                  <!-- <button class="wishlish-oncard btn btn-round bg-black text-white theme-hover-bg border-0 border-radius-0 d-inline-flex align-items-center justify-content-center text-uppercase py-1 js-add-wishlist" title="Add To Wishlist">
                    <svg width="14" height="14" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_heart" /></svg>
                  </button> -->
  
                  <div class="pc__info position-relative">
                    <div class="d-flex align-items-center justify-content-between">
                    </div>
                    <h6 class="pc__title mb-2"><a href="{{ route('productdetails', ['id' => $product->id]) }}">{{$product->product_name}}</a></h6>
                    <div class="product-card__price d-flex">
                    @if($product->regular_price)
                      @if($product->sale_price && $product->sale_price < $product->regular_price)
                        <span class="money price theme-color fw-bold font-heading">
                        AED {{ $product->sale_price ?? 'N/A' }}
                          </span>
                          <span class="money price theme-color fw-bold font-heading price-old">
                              AED {{ $product->regular_price }}
                          </span>
                      @else
                      <span class="money price theme-color fw-bold font-heading">
                      AED {{ $product->regular_price }}
                    </span>
                      @endif
                  @else
                  <span class="money price theme-color fw-bold font-heading">Price: Not available</span>
                  @endif
                    </div>
                  </div>
                </div>
            @endforeach
        
        </div><!-- /.swiper-wrapper -->
      </div><!-- /.swiper-container js-swiper-slider -->

      <div class="products-carousel__prev position-absolute top-50 d-flex align-items-center justify-content-center">
        <svg width="25" height="25" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg"><use href="#icon_prev_md" /></svg>
      </div><!-- /.products-carousel__prev -->
      <div class="products-carousel__next position-absolute top-50 d-flex align-items-center justify-content-center">
        <svg width="25" height="25" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg"><use href="#icon_next_md" /></svg>
      </div><!-- /.products-carousel__next -->

      <div class="products-pagination mt-4 mb-5 d-flex align-items-center justify-content-center"></div>
      <!-- /.products-pagination -->
    </div><!-- /.position-relative -->

  </section><!-- /.products-carousel container -->

   
  </main>

  <div class="mb-5 pb-xl-5"></div>
  
  <script>
function redirectToProductPage(id,variation_id) {
    window.location.href = "{{ url('/product') }}/"+id+"/"+variation_id; // Change this to your desired URL
}
</script>
          
@endsection  
