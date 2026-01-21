@extends('front_end.template.layout')
@section('content')
 <!--Body Container-->
 <main class="pt-0">
    <section class="main-banner swiper-container js-swiper-slider slideshow container mw-1620 slideshow-md px-0"
      data-settings='{
        "autoplay": {
          "delay": 5000
        },
        "slidesPerView": 1,
        "effect": "fade",
        "loop": true,
        "pagination": {
          "el": ".slideshow-pagination",
          "type": "bullets",
          "clickable": true
        }
      }'>
      
      <div class="swiper-wrapper">
         @foreach($banners as $item)
        <div class="swiper-slide">
          <div class="overflow-hidden position-relative h-100">
            <div class="slideshow-bg">
              <img loading="lazy" src="{{ $item->banner_image }}" width="1600" height="600" alt="" class="slideshow-bg__img object-fit-cover object-position-right">
            </div>
            <div class="slideshow-text container position-absolute start-50 top-50 translate-middle mx-lg-5 px-lg-5">
              <h6 class="text_dash text-uppercase fs-base fw-medium theme-color animate animate_fade animate_btt animate_delay-3">{!! $item->heading   !!}</h6>
              <h2 class="h1 fw-normal mb-0 animate animate_fade animate_btt animate_delay-5">{!! $item->name   !!}</h2>
              <p class="animate animate_fade animate_btt animate_delay-6">{!! $item->description   !!}</p>
              <a href="#collections-tab-content" class="btn-link btn-link_sm default-underline text-uppercase fw-medium animate animate_fade animate_btt animate_delay-7">Shop Now</a>
            </div>
          </div>
        </div><!-- /.slideshow-item -->
        @endforeach
      </div><!-- /.slideshow-wrapper js-swiper-slider -->
      

      <div class="slideshow-pagination position-left-center dark-bullet"></div>
      <!-- /.products-pagination -->
    </section><!-- /.slideshow -->

    <div class="mb-3 mb-xl-5 pb-3 pt-1 pb-xl-5"></div>
    <!-- <div class="mb-3 mb-xl-5 pb-3 pt-1 pb-xl-5"></div> -->

    <section class="products-carousel container">
      <!-- <h2 class="section-title fw-normal fs-30 text-center mb-2">Trendy Item</h2> -->
      <!-- <p class="font-special fs-13 mb-3 text-secondary text-center">The World's Premium Brands In One Destination.</p> -->

      <ul class="nav nav-tabs justify-content-center mb-3 mb-xl-4" id="collections-tab" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-link_underscore text-uppercase active" id="collections-tab-1-trigger" data-bs-toggle="tab" href="#collections-tab-1" role="tab" aria-controls="collections-tab-1" aria-selected="true">All</a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-link_underscore text-uppercase" id="collections-tab-2-trigger" data-bs-toggle="tab" href="#collections-tab-2" role="tab" aria-controls="collections-tab-2" aria-selected="true">Women</a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-link_underscore text-uppercase" id="collections-tab-3-trigger" data-bs-toggle="tab" href="#collections-tab-3" role="tab" aria-controls="collections-tab-3" aria-selected="true">One Sale</a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-link_underscore text-uppercase" id="collections-tab-4-trigger" data-bs-toggle="tab" href="#collections-tab-4" role="tab" aria-controls="collections-tab-4" aria-selected="true">New</a>
        </li>
      </ul>

      <div class="tab-content pt-2" id="collections-tab-content">
        <div class="tab-pane fade show active" id="collections-tab-1" role="tabpanel" aria-labelledby="collections-tab-1-trigger">
          <div id="product_1" class="position-relative">
            <div class="swiper-container js-swiper-slider"
              data-settings='{
                "autoplay": {
                  "delay": 5000
                },
                "slidesPerView": 4,
                "slidesPerGroup": 4,
                "effect": "none",
                "loop": false,
                "pagination": false,
                "navigation": {
                  "nextEl": "#product_1 .products-carousel__next",
                  "prevEl": "#product_1 .products-carousel__prev"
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
                    "slidesPerGroup": 1,
                    "spaceBetween": 30,
                    "pagination": false
                  }
                }
              }'>
              <div class="swiper-wrapper">
               
                @foreach($slider['is_all'] as $product)
                <div class="swiper-slide product-card hover-overlay">
                  <a href="{{ route('productdetails', ['id' => $product->id]) }}" class="link-overlay"></a>
                    @php
                   $images = explode(',', $product->image);
                    $firstImage = isset($images[0]) && !empty($images[0]) ? $images[0] : null;
                    $secondImage = isset($images[1]) ? $images[1] : null; // Set null or a fallback image

                  @endphp
                  <div class="pc__img-wrapper border-1 ">
                    <a href="{{ route('productdetails', ['id' => $product->id]) }}">
                      <img loading="lazy" src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $firstImage) }}" width="330" height="495" alt="" class="pc__img">
                    </a>
                    <div class="anim_appear-center position-absolute w-100 text-center mb-3">
                      <img src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $secondImage) }}" alt="">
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
          </div><!-- /.position-relative -->
        </div><!-- /.tab-pane fade show-->

        <div class="tab-pane fade show" id="collections-tab-2" role="tabpanel" aria-labelledby="collections-tab-2-trigger">
          <div id="product_2" class="position-relative">
            <div class="swiper-container js-swiper-slider"
              data-settings='{
                "autoplay": {
                  "delay": 5000
                },
                "slidesPerView": 4,
                "slidesPerGroup": 4,
                "effect": "none",
                "loop": false,
                "pagination": false,
                "navigation": {
                  "nextEl": "#product_2 .products-carousel__next",
                  "prevEl": "#product_2 .products-carousel__prev"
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
                    "slidesPerGroup": 1,
                    "spaceBetween": 30,
                    "pagination": false
                  }
                }
              }'>
              <div class="swiper-wrapper">
                @foreach($slider['is_women'] as $product)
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
          </div><!-- /.position-relative -->
        </div>

        <div class="tab-pane fade show" id="collections-tab-3" role="tabpanel" aria-labelledby="collections-tab-3-trigger">
          <div id="product_3" class="position-relative">
            <div class="swiper-container js-swiper-slider"
              data-settings='{
                "autoplay": {
                  "delay": 5000
                },
                "slidesPerView": 4,
                "slidesPerGroup": 4,
                "effect": "none",
                "loop": false,
                "pagination": false,
                "navigation": {
                  "nextEl": "#product_3 .products-carousel__next",
                  "prevEl": "#product_3 .products-carousel__prev"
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
                    "slidesPerGroup": 1,
                    "spaceBetween": 30,
                    "pagination": false
                  }
                }
              }'>
              <div class="swiper-wrapper">
                @foreach($slider['is_one_sale'] as $product)
                <div class="swiper-slide product-card hover-overlay">
                  <a href="{{ route('productdetails', ['id' => $product->id]) }}" class="link-overlay"></a>
                  @php
                  $images = explode(',', $product->image);
                   $firstImage = isset($images[0]) && !empty($images[0]) ? $images[0] : null;
                   $secondImage = isset($images[1]) ? $images[1] : null; // Set null or a fallback image

                 @endphp
                  <div class="pc__img-wrapper border-1 ">
                    <a href="{{ route('productdetails', ['id' => $product->id]) }}">
                      <img loading="lazy" src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $firstImage)}}" width="330" height="495" alt="" class="pc__img">
                    </a>
                    <div class="anim_appear-center position-absolute w-100 text-center mb-3">
                      <img src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $secondImage)}}" alt="">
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
          </div><!-- /.position-relative -->
        </div>

        <div class="tab-pane fade show" id="collections-tab-4" role="tabpanel" aria-labelledby="collections-tab-4-trigger">
          <div id="product_4" class="position-relative">
            <div class="swiper-container js-swiper-slider"
              data-settings='{
                "autoplay": {
                  "delay": 5000
                },
                "slidesPerView": 4,
                "slidesPerGroup": 4,
                "effect": "none",
                "loop": false,
                "pagination": false,
                "navigation": {
                  "nextEl": "#product_4 .products-carousel__next",
                  "prevEl": "#product_4 .products-carousel__prev"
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
                    "slidesPerGroup": 1,
                    "spaceBetween": 30,
                    "pagination": false
                  }
                }
              }'>
              <div class="swiper-wrapper">
                
                @foreach($slider['is_new'] as $product)
                <div class="swiper-slide product-card hover-overlay">
                  <a href="{{ route('productdetails', ['id' => $product->id]) }}" class="link-overlay"></a>
                  @php
                  $images = explode(',', $product->image);
                   $firstImage = isset($images[0]) && !empty($images[0]) ? $images[0] : null;
                   $secondImage = isset($images[1]) ? $images[1] : null; // Set null or a fallback image

                 @endphp
                  <div class="pc__img-wrapper border-1 ">
                    <a href="{{ route('productdetails', ['id' => $product->id]) }}">
                      <img loading="lazy" src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $firstImage)}}" width="330" height="495" alt="" class="pc__img">
                    </a>
                    <div class="anim_appear-center position-absolute w-100 text-center mb-3">
                      <img src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $secondImage)}}" alt="">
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
          </div><!-- /.position-relative -->
        </div>
      </div>
    </section>


    <div class="mb-3 mb-xl-5 pb-3 pt-1 pb-xl-5"></div>

    @if ($categories->isNotEmpty())
    <section class="collections-grid collections-grid_masonry gutters-20">
        <div class="h-md-100 full-width_padding-20">
            <div class="row h-md-100">
                @foreach ($categories as $index => $category)
                    @if ($index == 0)
                        <div class="col-lg-5 h-md-100">
                            <div class="collection-grid__item position-relative h-md-100">
                                <a href="{{ route('categoryproducts', ['id' => $category->id]) }}">
                                    <div class="background-img" style="background-image: url('{{ $category->image }}');"></div>
                                    <div class="background-img hover-bg-img" style="background-image: url('{{ $category->background_image }}');"></div>
                                    <div class="content_abs content_top content_left content_top-md content_left-md pt-2 px-2">
                                        <h3 class="text-uppercase mb-0">{{ $category->name }}</h3>
                                        <p class="mb-3">{{ \App\Models\ProductModel::join('product_selected_attribute_list', 'product_selected_attribute_list.product_id', '=', 'product.id')->join('product_category', 'product_category.product_id', '=', 'product.id')->where('product_category.category_id', $category->id)->distinct()->count() }} Products</p>
                                        <span class="btn-link default-underline text-uppercase fw-medium">Shop Now</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endif
                @endforeach

                <div class="col-lg-7 d-flex flex-column">
                    <div class="position-relative flex-grow-1">
                        <div class="row h-md-100">
                            @foreach ($categories->skip(1)->take(2) as $category)
                                <div class="col-md-6 h-md-100">
                                    <div class="collection-grid__item h-md-100 position-relative">
                                        <a href="{{ route('categoryproducts', ['id' => $category->id]) }}">
                                            <div class="background-img" style="background-image: url('{{ $category->image }}');"></div>
                                            <div class="background-img hover-bg-img" style="background-image: url('{{ $category->background_image }}');"></div>
                                            <div class="content_abs content_top content_left content_top-md content_left-md pt-2 px-2">
                                                <h3 class="text-uppercase mb-0">{{ $category->name }}</h3>
                                                <p class="mb-3">{{ \App\Models\ProductModel::join('product_selected_attribute_list', 'product_selected_attribute_list.product_id', '=', 'product.id')->join('product_category', 'product_category.product_id', '=', 'product.id')->where('product_category.category_id', $category->id)->distinct()->count() }} Products</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="position-relative flex-grow-1 mt-lg-3 pt-lg-1">
                        <div class="row h-md-100">
                            @foreach ($categories->skip(3)->take(2) as $category)
                                <div class="col-md-6 h-md-100">
                                    <div class="collection-grid__item h-md-100 position-relative">
                                        <a href="{{ route('categoryproducts', ['id' => $category->id]) }}">
                                            <div class="background-img" style="background-image: url('{{ $category->image }}');"></div>
                                            <div class="background-img hover-bg-img" style="background-image: url('{{ $category->background_image }}');"></div>
                                            <div class="content_abs content_top content_left content_top-md content_left-md pt-2 px-2">
                                                <h3 class="text-uppercase mb-0">{{ $category->name }}</h3>
                                                <p class="mb-3">{{ \App\Models\ProductModel::join('product_selected_attribute_list', 'product_selected_attribute_list.product_id', '=', 'product.id')->join('product_category', 'product_category.product_id', '=', 'product.id')->where('product_category.category_id', $category->id)->distinct()->count() }} Products</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </section>
@endif


    

    <div class="mb-3 mb-xl-5 pb-3 pt-1 pb-xl-5"></div>
    
     @php
     $bannerTitleSetting = \App\Models\LandingPageSetting::where('meta_key', 'banner_title')->first();
    $bannerButtonTextSetting = \App\Models\LandingPageSetting::where('meta_key', 'banner_button_text')->first();
    $bannerButtonLinkSetting = \App\Models\LandingPageSetting::where('meta_key', 'banner_button_link')->first();
    $bannerDescSetting = \App\Models\LandingPageSetting::where('meta_key', 'banner_description')->first();
    $bannerImageSetting = \App\Models\LandingPageSetting::where('meta_key', 'banner_image')->first();
     @endphp
    <section class="deal-timer position-relative d-flex align-items-center overflow-hidden container mx-auto" style="background-color: #ebebeb;">
      <div class="background-img" style="background-image: url('{{ $bannerImageSetting ? $bannerImageSetting->meta_value : '' }}');"></div>

      <div class="deal-timer-wrapper container px-2 px-md-3 px-lg-4 px-xl-5 position-relative">
        <div class="px-2 px-md-3 px-lg-4 px-xl-5">
          <div class="px-2 px-md-3 px-lg-4 px-xl-5">
            <div class="deal-timer__content pb-2 mb-3 mb-xl-3 mb-xxl-4">
              <p class="text_dash text-uppercase text-red fw-normal theme-color">{!! $bannerTitleSetting ? $bannerTitleSetting->meta_value : '' !!}</p>
              <h3 class="fs-60 fw-normal">{!! $bannerDescSetting ? $bannerDescSetting->meta_value : '' !!}</h3>
              <a href="{{ $bannerButtonLinkSetting ? $bannerButtonLinkSetting->meta_value : '' }}" class="btn-link default-underline text-uppercase fw-medium mt-3">{!! $bannerButtonTextSetting ? $bannerButtonTextSetting->meta_value : '' !!}</a>
            </div>

            <!-- <div class="position-relative d-flex align-items-center text-center pt-xxl-4 js-countdown" data-date="18-2-2025" data-time="06:50">
              <div class="day countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word fw-bold text-uppercase text-secondary">Days</span>
              </div>

              <div class="hour countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word fw-bold text-uppercase text-secondary">Hours</span>
              </div>

              <div class="min countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word fw-bold text-uppercase text-secondary">Mins</span>
              </div>

              <div class="sec countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word fw-bold text-uppercase text-secondary">Sec</span>
              </div>
            </div> -->
          </div>
        </div>
      </div><!-- /.deal-timer-wrapper -->
    </section><!-- /.deal-timer -->

    <div class="mb-3 mb-xl-5 pb-3 pt-1 pb-xl-5"></div>

    <section class="products-carousel container">
      <!-- <h2 class="section-title fw-normal fs-30 text-center mb-2">Best Selling</h2>
      <p class="font-special fs-13 mb-3 pb-2 text-secondary text-center">The World's Premium Brands In One Destination.</p> -->

      <div id="product_5" class="position-relative">
        <div class="swiper-container js-swiper-slider"
          data-settings='{
            "autoplay": {
              "delay": 5000
            },
            "slidesPerView": 4,
            "slidesPerGroup": 4,
            "effect": "none",
            "loop": false,
            "pagination": false,
            "navigation": {
              "nextEl": "#product_5 .products-carousel__next",
              "prevEl": "#product_5 .products-carousel__prev"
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
                "slidesPerGroup": 1,
                "spaceBetween": 30,
                "pagination": false
              }
            }
          }'>
            
          
           <div class="swiper-wrapper">
                
                @foreach($slider['is_new'] as $product)
                <div class="swiper-slide product-card hover-overlay">
                  <a href="{{ route('productdetails', ['id' => $product->id]) }}" class="link-overlay"></a>
                  @php
                  $images = explode(',', $product->image);
                   $firstImage = isset($images[0]) && !empty($images[0]) ? $images[0] : null;
                   $secondImage = isset($images[1]) ? $images[1] : null; // Set null or a fallback image

                 @endphp
                  <div class="pc__img-wrapper border-1 ">
                    <a href="{{ route('productdetails', ['id' => $product->id]) }}">
                      <img loading="lazy" src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $firstImage)}}" width="330" height="495" alt="" class="pc__img">
                    </a>
                    <div class="anim_appear-center position-absolute w-100 text-center mb-3">
                      <img src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $secondImage)}}" alt="">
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
      </div><!-- /.position-relative -->
    </section>

    <div class="mb-3 mb-xl-5 pb-3 pt-1 pb-xl-5"></div>

    <section class="service-promotion container">
    @php
    $shippingTitleSetting = \App\Models\LandingPageSetting::where('meta_key', 'shipping_title')->first();
    $shippingDescSetting = \App\Models\LandingPageSetting::where('meta_key', 'shipping_description')->first(); 
    $shippingTitle = $shippingTitleSetting && $shippingTitleSetting->meta_value ? $shippingTitleSetting->meta_value  : '';
    $shippingDesc = $shippingDescSetting && $shippingDescSetting->meta_value  ? $shippingDescSetting->meta_value  : '';
    @endphp 
      <div class="row">
        <div class="col-md-4 text-center mb-5 mb-md-0">
          <div class="service-promotion__icon mb-4">
            <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_shipping" /></svg>
          </div>
          <h3 class="service-promotion__title h5 text-uppercase">{!! $shippingTitle !!}</h3>
          <p class="service-promotion__content text-secondary">{!! $shippingDesc !!}</p>
        </div><!-- /.col-md-4 text-center-->
        @php
                                    
        $supportTitleSetting = \App\Models\LandingPageSetting::where('meta_key', 'support_title')->first();
        $supportDescSetting = \App\Models\LandingPageSetting::where('meta_key', 'support_description')->first();

        $supportTitle = $supportTitleSetting && $supportTitleSetting->meta_value ? $supportTitleSetting->meta_value  : '';
        $supportDesc = $supportDescSetting && $supportDescSetting->meta_value  ? $supportDescSetting->meta_value  : '';
        @endphp 
        <div class="col-md-4 text-center mb-5 mb-md-0">
          <div class="service-promotion__icon mb-4">
            <svg width="53" height="52" viewBox="0 0 53 52" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_headphone" /></svg>
          </div>
          <h3 class="service-promotion__title h5 text-uppercase">{!! $supportTitle !!}</h3>
          <p class="service-promotion__content text-secondary">{!! $supportDesc !!}</p>
        </div><!-- /.col-md-4 text-center-->
        @php
                                    
        $paymentTitleSetting = \App\Models\LandingPageSetting::where('meta_key', 'payment_title')->first();
        $paymentDescSetting = \App\Models\LandingPageSetting::where('meta_key', 'payment_description')->first();
        $paymentTitle = $paymentTitleSetting && $paymentTitleSetting->meta_value  ? $paymentTitleSetting->meta_value  : '';
        $paymentDesc = $paymentDescSetting && $paymentDescSetting->meta_value  ? $paymentDescSetting->meta_value  : '';
        @endphp 
        <div class="col-md-4 text-center mb-4 pb-1 mb-md-0">
          <div class="service-promotion__icon mb-4">
            <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_shield" /></svg>
          </div>
          <h3 class="service-promotion__title h5 text-uppercase">{!! $paymentTitle !!}</h3>
          <p class="service-promotion__content text-secondary">{!! $paymentDesc !!}</p>
        </div><!-- /.col-md-4 text-center-->
      </div><!-- /.row -->
    </section><!-- /.service-promotion container -->

    <div class="mb-3 mb-xl-5 pb-3 pt-1 pb-xl-5" style="display: none;"></div>

    <!--Display None Insta-->
    <section class="instagram container" style="display: none;">
      @php
          $lastSectionTitleSetting = \App\Models\LandingPageSetting::where('meta_key', 'last_section_title')->first();
          $lastSectionDescSetting = \App\Models\LandingPageSetting::where('meta_key', 'last_section_description')->first();

          $lastSectionTitle = $lastSectionTitleSetting->meta_value ?? '#majstyle';
          $lastSectionDesc = $lastSectionDescSetting->meta_value ?? 'Default description for the last section.';

          $lastSectionImages = \App\Models\LandingPageSetting::whereIn('meta_key', [
              'last_section_image_1',
              'last_section_image_2',
              'last_section_image_3',
              'last_section_image_4',
              'last_section_image_5'
          ])->get()->pluck('meta_value', 'meta_key');
          $lastSectionImageUrls = \App\Models\LandingPageSetting::whereIn('meta_key', [
              'last_section_image_url_1',
              'last_section_image_url_2',
              'last_section_image_url_3',
              'last_section_image_url_4',
              'last_section_image_url_5'
          ])->get()->pluck('meta_value', 'meta_key');
      @endphp
      <div class="row">
        <div class="col-lg-4 px-0 d-flex flex-column">
          <div class="instagram__tile flex-1 d-flex"><div class="d-flex flex-column justify-content-center text-white bg-black px-4 px-xl-5 py-3">
            <h2 class="fs-35 fw-normal text-white mb-2">{!! $lastSectionTitle !!}</h2>
            <p class="mb-0">{!! $lastSectionDesc  !!}</p></div>
          </div>
          <div class="instagram__tile">
            <a href="{{ $lastSectionImageUrls['last_section_image_url_1'] ?? '#' }}" class="position-relative overflow-hidden d-block effect overlay-plus">
              <img loading="lazy" class="instagram__img" src="{{ $lastSectionImages['last_section_image_1'] ?? '' }}" width="466" height="525" alt="Insta image 1">
            </a>
          </div>
        </div>
        <div class="col-lg-4 px-0">
          <div class="instagram__tile">
            <a href="{{ $lastSectionImageUrls['last_section_image_url_2'] ?? '#' }}" class="position-relative overflow-hidden d-block effect overlay-plus">
              <img loading="lazy" class="instagram__img" src="{{ $lastSectionImages['last_section_image_2'] ?? '' }}" width="466" height="401" alt="Insta image 2">
            </a>
          </div>
          <div class="instagram__tile">
            <a href="{{ $lastSectionImageUrls['last_section_image_url_3'] ?? '#' }}" class="position-relative overflow-hidden d-block effect overlay-plus">
              <img loading="lazy" class="instagram__img" src="{{ $lastSectionImages['last_section_image_3'] ?? '' }}" width="466" height="401" alt="Insta image 3">
            </a>
          </div>
        </div>
        <div class="col-lg-4 px-0">
          <div class="instagram__tile">
            <a href="{{ $lastSectionImageUrls['last_section_image_url_4'] ?? '#' }}" class="position-relative overflow-hidden d-block effect overlay-plus">
              <img loading="lazy" class="instagram__img" src="{{ $lastSectionImages['last_section_image_4'] ?? '' }}" width="466" height="401" alt="Insta image 4">
            </a>
          </div>
          <div class="instagram__tile">
            <a href="{{ $lastSectionImageUrls['last_section_image_url_5'] ?? '#' }}" class="position-relative overflow-hidden d-block effect overlay-plus">
              <img loading="lazy" class="instagram__img" src="{{ $lastSectionImages['last_section_image_5'] ?? '' }}" width="466" height="401" alt="Insta image 5">
            </a>
          </div>
        </div>
      </div>
    </section><!-- /.instagram container -->

    <div class="mb-3 mb-xl-5 pb-3 pt-1 pb-xl-5" style="display: none;"></div>
  </main>
@endsection   