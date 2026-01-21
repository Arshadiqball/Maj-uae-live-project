@extends('front_end.template.layout')
@section('content')
<main class="pt-0">
    <section class="full-width_padding breadcrumb-bg-image-area">
      <div class="full-width_border border-2" style="border-color: #eee">
        <div class="shop-banner position-relative ">
          <div class="background-img" style="background-color: #eee">
            <img loading="lazy" src="{{$categorydetail->banner_image}}" width="1759" height="420" alt="Pattern" class="slideshow-bg__img object-fit-cover">
          </div>

          <div class="shop-banner__content container position-absolute start-50 top-50 translate-middle">
            <h2 class="h1 text-uppercase fw-bold">{{$categorydetail->name}}</h2>

            <div class="breadcrumb mb-0 d-none d-md-block flex-grow-1">
              <a href="{{ route('home') }}" class="menu-link menu-link_us-s text-uppercase fw-medium" >Home</a>
              <span class="breadcrumb-separator menu-link fw-medium ps-1 pe-1">/</span>
              <a href="javascript:location.reload();" class="menu-link menu-link_us-s text-uppercase fw-medium" >{{$categorydetail->name}}</a>
            </div><!-- /.breadcrumb -->
          </div><!-- /.shop-banner__content -->
        </div><!-- /.shop-banner position-relative -->
      </div><!-- /.full-width_border -->
    </section><!-- /.full-width_padding-->

    <div class="mb-4 pb-lg-3"></div>

    <section class="shop-main container">
      <div class="d-flex justify-content-between mb-4 pb-md-2 filter-sticky">
        

        <div class="col-size align-items-center order-0 d-none d-lg-flex">
          <span class="text-uppercase fw-bold me-2">View</span>
          <button class="btn-link fw-medium me-2 js-cols-size" data-target="products-grid" data-cols="2">2</button>
          <button class="btn-link fw-medium me-2 js-cols-size" data-target="products-grid" data-cols="3">3</button>
          <button class="btn-link fw-medium js-cols-size" data-target="products-grid"  data-cols="4">4</button>
        </div><!-- /.col-size -->

        <!-- <div class="shop-asc__seprator mx-3 bg-light d-none d-md-block order-md-1"></div> -->

        <div class="d-flex flex-wrap gap-2">
            
        
        <form method="GET" action="{{ route('categoryproducts', ['id' => $categoryId]) }}">
            <div class="shop-acs d-flex align-items-center order-2 justify-content-center flex-grow-1 pe-1">

                <!-- Category Filter -->
                <!--<fieldset class="multi-select d-none d-lg-block">-->
                <!--    <select class="d-none" multiple name="categories[]" id="categoryFilter">-->
                <!--        @foreach($subCategories as $subcategory)-->
                <!--            <option value="{{ $subcategory->id }}" {{ in_array($subcategory->id, request('categories', [])) ? 'selected' : '' }}>-->
                <!--                {{ $subcategory->name }}-->
                <!--            </option>-->
                <!--        @endforeach-->
                <!--    </select>-->
                <!--    <div class="position-relative hover-container">-->
                <!--        <div class="js-hover__open">-->
                <!--            <span class="multi-select__actor fw-bold text-uppercase js-no-update">Category</span>-->
                <!--        </div>-->
                <!--        <div class="filters-container js-hidden-content mt-2">-->
                <!--            <ul class="multi-select__list list-unstyled mb-0">-->
                <!--                @foreach($subCategories as $subcategory)-->
                <!--                    <li class="multi-select__item text-primary js-multi-select category-item" data-id="{{ $subcategory->id }}">-->
                <!--                        <span class="me-auto">{{ $subcategory->name }}</span>-->
                <!--                        <span class="text-secondary">{{ $subcategory->products_count }}</span>-->
                <!--                    </li>-->
                <!--                @endforeach-->
                <!--            </ul>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</fieldset>-->

                <!-- Size Filter -->
                <!--<fieldset class="multi-select d-none d-md-block px-1">-->
                <!--    <select class="d-none" multiple name="sizes[]" id="sizeFilter">-->
                <!--        @foreach($attributes->where('attribute_name', 'Size') as $value)-->
                <!--            <option value="{{ $value->attribute_values }}" {{ in_array($value->attribute_values, request('sizes', [])) ? 'selected' : '' }}>-->
                <!--                {{ $value->attribute_values }}-->
                <!--            </option>-->
                <!--        @endforeach-->
                <!--    </select>-->
                <!--    <div class="position-relative hover-container">-->
                <!--        <div class="js-hover__open">-->
                <!--            <span class="multi-select__actor fw-bold text-uppercase js-no-update">Size</span>-->
                <!--        </div>-->
                <!--        <div class="filters-container js-hidden-content mt-2">-->
                <!--            <ul class="multi-select__list list-unstyled">-->
                <!--                @foreach($attributes->where('attribute_name', 'Size') as $value)-->
                <!--                    <li class="multi-select__item text-primary js-multi-select">-->
                <!--                        <span class="me-auto">{{ $value->attribute_values }}</span>-->
                <!--                        <span class="text-secondary">{{ $value->attribute_count }}</span>-->
                <!--                    </li>-->
                <!--                @endforeach-->
                <!--            </ul>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</fieldset>-->

                <!-- Color Filter -->
                <!--<div class="position-relative hover-container d-none d-lg-block px-1">-->
                <!--    <div class="js-hover__open">-->
                <!--        <span class="multi-select__actor fw-bold text-uppercase js-no-update">Color</span>-->
                <!--    </div>-->
                <!--    <div class="filters-container js-hidden-content mt-2">-->
                <!--        <div class="d-flex flex-wrap">-->
                <!--            @foreach($attributes->where('attribute_name', 'Color') as $value)-->
                <!--                <a href="#" class="swatch-color m-1 js-filter" style="background-color: {{ $value->attribute_values }};" data-color="{{ $value->attribute_values }}"></a>-->
                <!--            @endforeach-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->

                <!-- Brand Filter -->
                <!--<div class="position-relative hover-container d-none d-lg-block px-1">-->
                <!--    <div class="js-hover__open">-->
                <!--        <span class="multi-select__actor fw-bold text-uppercase js-no-update">Brand</span>-->
                <!--    </div>-->
                <!--    <div class="search-field multi-select filters-container js-hidden-content mt-2">-->
                        <!-- Brand Search Input -->
                <!--        <input type="text" id="brandSearch" name="search_text" class="search-field__input form-control form-control-sm border-light border-2" placeholder="SEARCH">-->

                        <!-- Brand List -->
                <!--        <ul id="brandList" class="multi-select__list list-unstyled">-->
                <!--            @foreach($brands as $brand)-->
                <!--                <li class="search-suggestion__item multi-select__item text-primary js-search-select js-multi-select" -->
                <!--                    data-brand="{{ $brand->name }}"-->
                <!--                    data-id="{{ $brand->id }}">-->
                <!--                    <span class="me-auto">{{ $brand->name }}</span>-->
                <!--                    <span class="text-secondary">{{ $brand->total_product_count }}</span>-->
                <!--                </li>-->
                <!--            @endforeach-->
                <!--        </ul>-->
                <!--    </div>-->
                <!--</div>-->

                <!-- Price Filter -->
                <div class="position-relative hover-container d-lg-block px-1">
                    <div class="js-hover__open">
                        <span class="multi-select__actor fw-bold text-uppercase js-no-update">Price</span>
                    </div>
                    <?php
                     $startPrice = $products->min('sale_price');
                     $endPrice = $products->max('sale_price');
                     
                     $min_price=(request('min_sale_price'))?request('min_sale_price'):$products->min('sale_price');
                      $max_price =(request('max_sale_price'))?request('max_sale_price'):$products->max('sale_price');
                      
                     if(!empty(request('price_range'))){
                        $price_range=explode(',' ,request('price_range'));
                        $startPrice=$price_range[0];
                         $endPrice = $price_range[1];
                     }
    
                    ?>
                    <div class="filters-container js-hidden-content mt-2">
                        <input type="hidden" name="min_sale_price" value="{{ $min_price }}">
                        <input type="hidden" name="max_sale_price" value="{{ $max_price }}">
                        <input class="price-range-slider" type="text" name="price_range" value="{{ request('price_range') }}" data-slider-min="{{$min_price }}" data-slider-max="{{$max_price}}" data-slider-step="5" data-slider-value="[{{$startPrice}},{{ $endPrice}}]" data-currency="">
                        <div class="price-range__info d-flex align-items-center mt-2">
                            <div class="me-auto">
                                <span class="text-secondary">Min Price: </span>
                                <span class="price-range__min">{{$min_price }}</span>
                            </div>
                            <div>
                                <span class="text-secondary">Max Price: </span>
                                <span class="price-range__max">{{$max_price}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
         <div class="shop-asc__seprator mx-3 bg-light d-md-block order-md-1"></div> 

        <!-- <div class="shop-asc__seprator mx-3 bg-light d-none d-lg-block order-md-3"></div> -->

        <div class="shop-acs d-flex align-items-center order-3 justify-content-between justify-content-md-end">
        <form id="sortForm" method="GET" action="{{ route('categoryproducts', ['id' => $categoryId]) }}">
            <select name="SortBy" id="SortBy" class="shop-acs__select form-select w-auto border-0 py-0 order-1 order-md-0" style="padding-left: 8px" onchange="document.getElementById('sortForm').submit();">
                <option value="featured" {{ request('SortBy') == 'featured' ? 'selected' : '' }}>Featured</option>
                <!-- <option value="best-selling" {{ request('SortBy') == 'best-selling' ? 'selected' : '' }}>Best selling</option> -->
                <option value="title-ascending" {{ request('SortBy') == 'title-ascending' ? 'selected' : '' }}>Alphabetically, A-Z</option>
                <option value="title-descending" {{ request('SortBy') == 'title-descending' ? 'selected' : '' }}>Alphabetically, Z-A</option>
                <option value="price-ascending" {{ request('SortBy') == 'price-ascending' ? 'selected' : '' }}>Price, low to high</option>
                <option value="price-descending" {{ request('SortBy') == 'price-descending' ? 'selected' : '' }}>Price, high to low</option>
                <option value="created-ascending" {{ request('SortBy') == 'created-ascending' ? 'selected' : '' }}>Date, old to new</option>
                <option value="created-descending" {{ request('SortBy') == 'created-descending' ? 'selected' : '' }}>Date, new to old</option>
            </select>
        </form>
        
        </div>


        </div><!-- /.shop-acs -->
      </div><!-- /.d-flex justify-content-between -->

      <div class="products-grid row row-cols-2 row-cols-md-3 row-cols-lg-4" id="products-grid" >
      @foreach($products as $product)
        @php
            $images = explode(',', $product->image); 
            $firstImage = $images[0]; 
            $secondImage = $images[0]; 
        @endphp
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
                        <button class="wishlish-oncard wishlish-oncard-category btn btn-round bg-black text-white theme-hover-bg border-0 border-radius-0 d-inline-flex align-items-center justify-content-center text-uppercase py-1 js-add-wishlist active" title="Available in Wishlist">
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <use href="#icon_heart" />
                            </svg>
                        </button>
                    @else
                        <button class="wishlish-oncard wishlish-oncard-category btn btn-round bg-black text-white theme-hover-bg border-0 border-radius-0 d-inline-flex align-items-center justify-content-center text-uppercase py-1 js-add-wishlist"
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
          
       

        
      

       

        
      </div><!-- /.products-grid row -->

      @if($products->count()>4)
      <div class="text-center">
        <a class="btn btn-primary text-uppercase fw-medium fs-base" href="#">Show More</a>
      </div>
      @endif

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