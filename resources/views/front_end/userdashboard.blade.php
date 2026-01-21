@extends('front_end.template.layout')
@section('content')
<main>
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">My Account</h2>
      <div class="row">
        <div class="col-lg-3">
          <ul class="account-nav">
            <li><a href="{{route('userdashboard')}}" class="menu-link menu-link_us-s menu-link_active">Dashboard</a></li>
            <li><a href="{{route('myorders')}}" class="menu-link menu-link_us-s">Orders</a></li>
            <li><a href="{{route('myaddresses')}}" class="menu-link menu-link_us-s">Addresses</a></li>
            <li><a href="{{route('editprofile')}}" class="menu-link menu-link_us-s">Account Details</a></li>
            <li><a href="{{route('mywishlist')}}" class="menu-link menu-link_us-s">Wishlist</a></li>
            <li><a href="javascript:void(0)" onclick="showAlertModal('Log out', 'Are you sure you need to logout?', '{{ route('logoutuser') }}')" class="menu-link menu-link_us-s">Logout</a></li>
          </ul>
        </div>
        <div class="col-lg-9">
          <div class="page-content my-account__dashboard">
            <p>Hello <strong>{{ Auth::user()->name }}</strong> (not <strong>{{ Auth::user()->name }}?</strong> <a href="javascript:void(0)" onclick="showAlertModal('Log out', 'Are you sure you need to logout?', '{{ route('logoutuser') }}')">Log out</a>)</p>
            <p>From your account dashboard you can view your <a class="unerline-link" href="{{route('myorders')}}">recent orders</a>, manage your <a class="unerline-link" href="{{route('myaddresses')}}">shipping and billing addresses</a>, and <a class="unerline-link" href="{{route('editprofile')}}">edit your password and account details.</a></p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <div class="mb-5 pb-xl-5"></div>
@endsection 