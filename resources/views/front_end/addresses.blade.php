@extends('front_end.template.layout')
@section('content')

<main>
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">Addresses</h2>
      <div class="row">
        <div class="col-lg-3">
          <ul class="account-nav">
            <li><a href="{{route('userdashboard')}}" class="menu-link menu-link_us-s">Dashboard</a></li>
            <li><a href="{{route('myorders')}}" class="menu-link menu-link_us-s">Orders</a></li>
            <li><a href="{{route('myaddresses')}}" class="menu-link menu-link_us-s menu-link_active">Addresses</a></li>
            <li><a href="{{route('editprofile')}}" class="menu-link menu-link_us-s">Account Details</a></li>
            <li><a href="{{route('mywishlist')}}" class="menu-link menu-link_us-s">Wishlist</a></li>
            <li><a href="javascript:void(0)" onclick="showAlertModal('Log out', 'Are you sure you need to logout?', '{{ route('logoutuser') }}')" class="menu-link menu-link_us-s">Logout</a></li>
          </ul>
        </div>
        <div class="col-lg-9">
          <div class="page-content my-account__address">
            <button type="button" data-bs-toggle="modal" data-bs-target="#shipping" class="btn btn-primary mb-3">Add New Address</button>
            <p class="notice">The following addresses will be used on the checkout page by default.</p>
            <div class="my-account__address-list">
              
               @foreach($addresses as $address)
               <div class="my-account__address-item">
                <div class="my-account__address-item__title w-100">
                  <h5>Billing Address</h5>
                  <div class="d-flex gap-2">
                     <a href="javascript:void(0);" class="delete-address" data-id="{{ $address->id }}" style="color: #c32929;">Delete</a>
                    <a href="javascript:void(0);" class="edit-address" data-id="{{ $address->id }}">Edit</a>
                  </div>
                </div>
                
                <div class="my-account__address-item__detail">
                  <p>{{ $address->full_name }}</p>
                  <p>{{ $address->address }}</p>
                  

                  <div class="d-flex justify-content-between align-items-end">
                    <div>
                      <p>{{ $address->email }}</p>
                      <p>{{ $address->dial_code }} {{ $address->phone }}</p>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input form-check-input_fill" {{($address->is_default==1)?'checked':''}} data-id="{{ $address->id }}"  name="addD" checked="" type="radio" value="" id="deag1">
                      <label class="form-check-label" for="deag1">Make as default</label>
                    </div>
                  </div>
                </div>
            </div>
                @endforeach
              
             
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <div class="mb-5 pb-xl-5"></div>

    <!-- Quick View -->
    <div class="modal fade" id="shipping" tabindex="-1">
    <div class="modal-dialog quick-view modal-dialog-centered">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="p-4">
        <form class="address-form mt-3 p-4 shadow rounded " id="address-form">
            @csrf
            <input type="hidden" name="address_id" id="address_id">

                <h4 class="fw-bold text-primary mb-3">Address Details</h4>
                <div class="row">
                    <div class="col-md-6">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Full Name" required>
                            <label for="full_name">Full Name</label>
                            <div class="text-danger" id="error-full_name"></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                             <div class="form-floating mb-3">
                                <select class="form-select" name="dial_code" id="dial_code" required>
                                    <option value="0">Dial Code</option>
                                    <option value="+971">+971</option>
                                    
                                </select>
                                <label for="state_id">Dial Code</label>
                                <div class="text-danger" id="error-state_id"></div>
                            </div>
                        
                    </div>
                    <div class="col-md-8">
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" name="phone" id="phone" placeholder="Phone"  min="0" required>
                            <label for="phone">Phone</label>
                            <div class="text-danger" id="error-phone"></div>
                        </div>
                    </div>
                </div>
                
               
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="country_id" id="country_id" required>
                                <option value="0">Select Country</option>
                                @foreach ($countries as $cnt)
                                    <option value="{{ $cnt->id }}">{{ $cnt->name }}</option>
                                @endforeach
                            </select>
                            <label for="country_id">Country</label>
                            <div class="text-danger" id="error-country_id"></div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="state_id" id="state_id" required>
                                <option value="0">Select State</option>
                                @foreach ($states as $st)
                                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                                @endforeach
                            </select>
                            <label for="state_id">State</label>
                            <div class="text-danger" id="error-state_id"></div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="city_id" id="city_id" required>
                                <option value="0">Select City</option>
                                @foreach ($cities as $ct)
                                    <option value="{{ $ct->id }}">{{ $ct->name }}</option>
                                @endforeach
                            </select>
                            <label for="city_id">City</label>
                            <div class="text-danger" id="error-city_id"></div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="address_type" id="address_type" required>
                                <option value="Home">Home</option>
                                <option value="Office">Office</option>
                            </select>
                            <label for="address_type">Address Type</label>
                            <div class="text-danger" id="error-address_type"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="form-group" value = "{{$address ?? ''}}">

                    <x-elements.map-location  
                    addressFieldName="address"
                    :lat="$latitude ?? ''"
                    :lng="$longitude ?? ''"
                    :address="$address ?? ''"
                    
                    />
                </div>
            </div>
        </div>
        
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded">Save Address</button>
                </div>
            
        </form>

        </div>
      </div>
    </div><!-- /.modal-dialog -->
  </div><!-- /.quickview position-fixed -->
@endsection 