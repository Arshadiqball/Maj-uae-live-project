@extends('front_end.template.layout')
@section('content')
<main class="pt-0">
   
<section class="full-width_padding breadcrumb-bg-image-area">
      <div class="full-width_border border-2" style="border-color: #eee">
        <div class="shop-banner position-relative ">
          <div class="background-img" style="background-color: #eee">
            <img loading="lazy" src="{{ asset('') }}front_end/assets/images/33706.png" width="1759" height="420" alt="Pattern" class="slideshow-bg__img object-fit-cover">
          </div>

          <div class="shop-banner__content container position-absolute start-50 top-50 translate-middle">
            <h2 class="h1 text-uppercase fw-bold"></h2>

            <div class="breadcrumb mb-0 d-none d-md-block flex-grow-1">
              <a href="{{ route('home') }}" class="menu-link menu-link_us-s text-uppercase fw-medium" >Home</a>
              <span class="breadcrumb-separator menu-link fw-medium ps-1 pe-1">/</span>
              <a href="javascript:location.reload();" class="menu-link menu-link_us-s text-uppercase fw-medium" >{{ request('q') }}</a>
            </div><!-- /.breadcrumb -->
          </div><!-- /.shop-banner__content -->
        </div><!-- /.shop-banner position-relative -->
      </div><!-- /.full-width_border -->
    <div class="mb-4 pb-lg-3"></div>
      
    <section class="shop-main container">
      
        

     


     
         

        

        <!-- <div class="shop-asc__seprator mx-3 bg-light d-none d-lg-block order-md-3"></div> -->

       
      </div><!-- /.d-flex justify-content-between -->

      <div class="products-grid row row-cols-2 row-cols-md-3 row-cols-lg-4" id="products-grid" >
        @if($products->isEmpty())
        <div class="alert alert-warning text-center" role="alert">
            <i class="align-middle icon an an-cart icon-large me-2"></i><strong>No products availabe.</strong>
        </div>
        @else
        @foreach($products as $product)
        <div class="product-card-wrapper">
            @php
                $images = explode(',', $product->image); 
                $firstImage = $images[0]; 
                $secondImage = $images[0]; 
            @endphp
          <div class="product-card mb-3 mb-md-4 mb-xxl-5">
            <a href="{{ route('productdetails', ['id' => $product->id]) }}" class="link-overlay"></a>
            <div class="pc__img-wrapper">
              <a href="{{ route('productdetails', ['id' => $product->id]) }}">
                <img loading="lazy" src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $firstImage)}}" width="330" height="400" alt="Cropped Faux leather Jacket" class="pc__img"></a>
              
              <div class="anim_appear-center position-absolute w-100 text-center mb-3">
                <img src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $firstImage)}}" alt="">
              </div>
            </div>

            <div class="pc__info position-relative">
              {{-- <p class="pc__category">Dresses</p> --}}
              <h6 class="pc__title"><a href="{{ route('productdetails', ['id' => $product->id]) }}">{{$product->product_name}} </a></h6>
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
            </div>
          </div>
        </div>
        @endforeach
        @endif 

       

        
      

       

        
      </div><!-- /.products-grid row -->




      <!-- <p class="mb-1 text-center fw-medium">SHOWING 36 of 497 items</p>
      <div class="progress progress_uomo mb-3 ms-auto me-auto" style="width: 300px;">
        <div class="progress-bar" role="progressbar" style="width: 39%;" aria-valuenow="39" aria-valuemin="0" aria-valuemax="100"></div>
      </div>

      <div class="text-center">
        <a class="btn-link btn-link_lg text-uppercase fw-medium" href="#">Show More</a>
      </div> -->

    </section><!-- /.shop-main container -->
  </main>

  <div class="mb-5 pb-xl-5"></div>
@endsection   