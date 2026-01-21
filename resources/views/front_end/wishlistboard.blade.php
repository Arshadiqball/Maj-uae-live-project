@extends('front_end.template.layout')
@section('content')
<main>
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">Wishlist</h2>
      <div class="row">
        <div class="col-lg-3">
          <ul class="account-nav">
            <li><a href="{{route('userdashboard')}}" class="menu-link menu-link_us-s">Dashboard</a></li>
            <li><a href="{{route('myorders')}}" class="menu-link menu-link_us-s">Orders</a></li>
            <li><a href="{{route('myaddresses')}}" class="menu-link menu-link_us-s">Addresses</a></li>
            <li><a href="{{route('editprofile')}}" class="menu-link menu-link_us-s">Account Details</a></li>
            <li><a href="{{route('mywishlist')}}" class="menu-link menu-link_us-s menu-link_active">Wishlist</a></li>
            <li><a href="javascript:void(0)" onclick="showAlertModal('Log out', 'Are you sure you need to logout?', '{{ route('logoutuser') }}')" class="menu-link menu-link_us-s">Logout</a></li>
          </ul>
        </div>
        <div class="col-lg-9">
          <div class="page-content my-account__wishlist">
          @if($wishlists->isNotEmpty())
            <div class="products-grid row row-cols-2 row-cols-lg-3" id="products-grid" >
             
      
      
              @foreach($wishlists as $item)
              <div class="product-card-wrapper">
                  <div class="product-card mb-3 mb-md-4 mb-xxl-5">
                      <div class="pc__img-wrapper">
                          @php
                              $images = explode(',', $item->image);
                              $firstImage = $images[0] ?? 'default.jpg'; // Fallback if no image
                          @endphp

                          <a href="{{ route('productdetails', ['id' => $item->product_id]) }}">
                              <img loading="lazy" src="{{asset('storage/' . config('global.product_image_upload_dir') . '/' . $firstImage)}}" width="330" height="400" alt="{{ $item->product_name }}" class="pc__img">
                          </a>

                          <div class="anim_appear-center position-absolute w-100 text-center mb-3">
                              <img src="images/13443.jpg" alt="">
                          </div>

                          <button class="btn-remove-from-wishlist" onclick="removeFromWishlist(this, {{ $item->id }})">
                              <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <use href="#icon_close" />
                                  </svg>
                              </button>
                          </div>

                          <div class="pc__info position-relative">
                              <h6 class="pc__title">{{ $item->product_name }}</h6>
                              <div class="product-card__price d-flex">
                                  @if($item->sale_price && $item->sale_price < $item->regular_price)
                                      <span class="money price theme-color fw-bold font-heading">AED {{ $item->sale_price }}</span>
                                      <span class="money old-price ms-2 text-muted"><del>AED {{ $item->regular_price }}</del></span>
                                  @else
                                      <span class="money price theme-color fw-bold font-heading">AED {{ $item->regular_price }}</span>
                                  @endif
                              </div>
                          </div>
                      </div>
                  </div>
              @endforeach
            </div><!-- /.products-grid row -->
            @else
              <!-- Empty Wishlist Message -->
              <div class="text-center mt-4">
                  <img src="{{ asset('front_end/assets/emptys/on-wishlist.png') }}" alt="Empty Wishlist" width="200">
                  <h4 class="mt-3">Your Wishlist is Empty</h4>
                  <p>Start adding your favorite items now!</p>
                  <a href="{{ route('home') }}" class="btn btn-primary">Shop Now</a>
              </div>
          @endif
          </div>
        </div>
      </div>
    </section>
  </main>

  <div class="mb-5 pb-xl-5"></div>
@endsection 