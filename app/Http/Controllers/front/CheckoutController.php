<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cities;
use App\Models\CouponProducts;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\SettingsModel;
use App\Models\Cart;
use App\Models\CountryModel;
use App\Models\CouponCategory;
use App\Models\Coupons;
use App\Models\TempOrderModel;
use App\Models\TempOrderProductsModel;
use App\Models\OrderModel;
use App\Models\OrderProductsModel;
use App\Models\States;
use App\Models\UserAddress;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Checkout\Session as StripeSession; // Alias here
use Illuminate\Support\Facades\DB;


class CheckoutController extends Controller
{

    public function index()
    {

        $page_heading = "MAJ || Checkout";

        $user_id = Auth::id() ?? 0;
        $user = Auth::user();
        $address = new UserAddress();
        if($user){
          $address =$user->address->where('address_type','Home')->first();
        }

        $device_cart_id = request()->cookie('device_cart_id') ?? null;

        $cartItems = $this->getCartItems($user_id, $device_cart_id);

        if ($cartItems->isEmpty()) {
            
                return redirect()->route('cart')->with('error', 'Session not found.');
        }
        
        $addresses = UserAddress::where('user_id', Auth::id())->get();
        $countries = CountryModel::where(['deleted' => 0, 'active' => 1])->get();
        $states = States::where(['deleted' => 0, 'active' => 1])->get();
        $cities = Cities::where(['deleted' => 0, 'active' => 1])->get();
        // Calculate totals
        $subtotal = $cartItems->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
        $settings = SettingsModel::first();

        $tax_percentage = 0;
        if (isset($settings->tax_percentage)) {
            $tax_percentage = $settings->tax_percentage;
        }

        $shipping_charge = 0;
        if (isset($settings->shipping_charge)) {
            $shipping_charge = $settings->shipping_charge;
        }
        $totalTax = $cartItems->sum(function ($item) use ($tax_percentage) {
            return ($item['price'] * $tax_percentage) / 100;
        });

        $grand_total = $subtotal + $totalTax + $shipping_charge;

        return view('front_end.checkout', [
            'cart' => $cartItems,
            'subtotal' => $subtotal,
            'grand_total' => $grand_total,
            'shipping' => $shipping_charge,
            'totalTax' => $totalTax,
            'page_heading' => $page_heading,
            'addresses' => $addresses,
            'states' => $states,
            'countries' => $countries,
            'cities' => $cities
        ]);
    }

    public function placeOrder(Request $request)
    {
       
        $device_cart_id = request()->cookie('device_cart_id') ?? null;


        $userId = Auth::id() ?? null; // Handle guest checkout
     
       // dd($request->all());

        $name = $request->billing_first_name . ' ' . $request->billing_last_name;
        
        try {
            DB::beginTransaction();

            $device_cart_id = request()->cookie('device_cart_id') ?? null;


            $userId = Auth::id() ?? null; // Handle guest checkout



            $device_cart_id = request()->cookie('device_cart_id') ?? null;

            $cartItems = $this->getCartItems($userId, $device_cart_id);

            if ($cartItems->isEmpty()) {
            
                return redirect()->route('cart')->with('error', 'Session not found.');
            }
              if (empty( $request->billing_address_id)) {
                  
                //   return response()->json(['message' => 'Please select the address.', 'error' => 'Please select the address.'], 500);
            
                return redirect()->route('checkout')->with('error', 'Please add address.');
            }
           

            $settings = SettingsModel::first();

            $tax_percentage = 0;
            if (isset($settings->tax_percentage)) {
                $tax_percentage = $settings->tax_percentage;
            }

            $shipping_charge = 0;
            if (isset($settings->shipping_charge)) {
                $shipping_charge = $settings->shipping_charge;
            }
            $totalTax = $cartItems->sum(function ($item) use ($tax_percentage) {
                return ($item['price'] * $tax_percentage) / 100;
            });
            $subtotal = $cartItems->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            });

            $grand_total = $subtotal + $totalTax + $shipping_charge;

            $discount = 0;

            $coupon = [];
          

           

            // Save billing address
            // if ($request->filled('billing_address_id')) {

            //     //($request->all());
            //     // Update existing address
            //     $billingAddress = UserAddress::where('id', $request->billing_address_id)
            //     ->where('user_id', $userId) // Ensure the address belongs to the user
            //     ->update([
            //         'full_name' => $request->billing_first_name . ' ' . $request->billing_last_name,
            //         'address' => ($request->billing_address ?? '') . ' ' . ($request->billing_address_2 ?? ''),
            //         'city' => $request->billing_city,
            //         'state' => $request->billing_province,
            //         'zip_code' => $request->billing_zip,
            //         'dial_code' => '+971',
            //         'country_id' => $request->billing_country ?? 0, // Ensure correct variable name
            //         'phone' => $request->billing_phone,
            //         'email' => $request->billing_email,
            //         'address_type' => 'Home',
            //     ]);
            //     $billingAddress = UserAddress::where('id', $request->billing_address_id)->first();

            // } else {
            //     // Create new address
            //     $billingAddress = UserAddress::create([
            //         'user_id' => $userId,
            //         'full_name' => $request->billing_first_name . ' ' . $request->billing_last_name,
            //         'address' => $request->billing_address??'' . ' '.$request->billing_address_2??'',
            //         'city' => $request->billing_city,
            //         'state' => $request->billing_province,
            //         'zip_code' => $request->billing_zip,
            //         'dial_code' => '+971',
            //         'country_id' => $request->billing_country??0,
            //         'phone' => $request->billing_phone,
            //         'email' => $request->billing_email,
            //         'address_type' => 'Home',
            //     ]);
            // }
            

            // // Save shipping address (if different from billing)
            // if ($request->has('ship_different_address')) {
            //     $shippingAddress = UserAddress::create([
            //         'user_id' => $userId,
            //         'full_name' => $request->shipping_first_name . ' ' . $request->shipping_last_name,
            //         'address' => $request->shipping_address,
            //         'city' => $request->shipping_city,
            //         'state' => $request->shipping_province,
            //         'zip_code' => $request->shipping_zip,
            //         'dial_code' => '+971',
            //         'country_id' => $request->shipping_country??0,
            //         'phone' => $request->shipping_phone,
            //         'email' => $request->billing_email,
            //         'address_type' => 'Shipping',
            //     ]);
            // } else {
            //     $shippingAddress = $billingAddress; // Use billing address as shipping if same
            // }
            // Create Order
            // Save order
            $order = OrderModel::create([
                'user_id' => $userId,
                'billing_address_id' => $request->billing_address_id,
                'shipping_address_id' => $request->billing_address_id,
                'grand_total' => $grand_total,
                'status' => '0',
                'order_status' => config('global.order_status_pending'),
                'order_notes'          => $request->order_notes ?? null,
                'pick_up_date' => $request->pick_up_date ? date('Y-m-d', strtotime($request->pick_up_date)) : null,
                'pick_up_time' => $request->pick_up_time ? date('h:i A', strtotime($request->pick_up_time)) : null,
                'total' => $subtotal,
                'vat' => $totalTax,
                'shipping_charge' => $shipping_charge,
                'payment_mode' => $request->checkout_payment_method,
                'order_number' => uniqid(),
                'address_id'=>$request->billing_address_id,
            ]);

            foreach ($cartItems as $item) {
                $OrderProduct = new OrderProductsModel();
                $OrderProduct->order_id = $order->order_id;
                $OrderProduct->product_id = $item['product_id'];
                $OrderProduct->product_attribute_id = $item['variant'];
                $OrderProduct->quantity = $item['quantity'];
                $OrderProduct->price = $item['price'];
                $OrderProduct->total = $item['price'] * $item['quantity'];
                $OrderProduct->save();
            }



            Cart::where(function ($query) use ($userId, $device_cart_id) {
                $query->where('user_id', $userId)
                    ->orWhere('device_cart_id', $device_cart_id);
            })->delete();



            DB::commit();

            session(['last_order_id' => $order->order_id]);


          //  exec("php ".base_path()."/artisan send:send_order_email --uri=" . urlencode($request->email) . " --uri2=" . $order->order_id . " --uri3=" . urlencode($name) . " --uri4=" . $userId . " > /dev/null 2>&1 & ");

            return view('front_end.thankyou', [
                'page_heading' => 'Maj Order',
                'order' => $order,
            ]);




            //  return response()->json(['message' => 'Order placed successfully!', 'order_id' => $order->id], 200);
        } catch (\Exception $e) {
            // DB::rollBack();
            return response()->json(['message' => 'Checkout failed', 'error' => $e->getMessage()], 500);
        }

    }


    public function success(Request $request)
    {
        $page_heading = "Handwi || Thankyou";
        Stripe::setApiKey(env('STRIPE_SECRET'));


        $sessionId = $request->query('checkoutid');
        $device_cart_id = request()->cookie('device_cart_id') ?? null;
        $user_id = Auth::id();


        $session = StripeSession::retrieve($sessionId);
        \Log::info('Stripe Session:', [$session]);

        if (!$session) {
            return redirect()->route('cart')->with('error', 'Session not found.');
        }


        if (isset($session->payment_intent)) {
            $paymentIntent = PaymentIntent::retrieve($session->payment_intent);
            \Log::info('Payment Intent Status:', [$paymentIntent->status]);

            if ($paymentIntent->status == 'succeeded') {

                $existingOrder = TempOrderModel::where('user_id', $user_id)->first();
                \Log::info('Existing Order:', [$existingOrder]);

                if ($existingOrder) {

                    if (empty($existingOrder->address_id) || $existingOrder->address_id == 0) {
                        \Log::error('Invalid address_id:', ['address_id' => $existingOrder->address_id]);
                        return redirect()->route('cart')->with('error', 'Invalid address.');
                    }


                    $order = new OrderModel();
                    $order->user_id = $user_id;
                    $order->address_id = $existingOrder->address_id;
                    $order->order_type = $existingOrder->order_type;
                    $order->pick_up_date = $existingOrder->pick_up_date ?: now();
                    $order->pick_up_time = $existingOrder->pick_up_time ?: now()->format('H:i');
                    $order->total = $existingOrder->total;
                    $order->vat = $existingOrder->vat;
                    $order->service_charge = $existingOrder->service_charge;
                    $order->discount = $existingOrder->discount;
                    $order->grand_total = $existingOrder->grand_total;
                    $order->shipping_charge = $existingOrder->shipping_charge;
                    $order->payment_mode = $existingOrder->payment_mode;
                    $order->order_number = uniqid();
                    $order->status = 1;


                    \Log::info('Order before saving:', [$order]);


                    $orderSaved = $order->save();

                    if ($orderSaved && $order->order_id) {
                        \Log::info('Order successfully created with ID:', ['order_id' => $order->id]);

                        $tempOrderProducts = TempOrderProductsModel::where('order_id', $existingOrder->id)->get();
                        foreach ($tempOrderProducts as $item) {
                            $orderProduct = new OrderProductsModel();
                            $orderProduct->order_id = $order->order_id;
                            $orderProduct->product_id = $item->product_id;
                            $orderProduct->product_attribute_id = $item->product_attribute_id;
                            $orderProduct->quantity = $item->quantity;
                            $orderProduct->price = $item->price;
                            $orderProduct->total = $item->total;
                            $orderProduct->save();
                        }

                        TempOrderModel::where('user_id', $user_id)->delete();
                        TempOrderProductsModel::where('order_id', $existingOrder->id)->delete();
                        Cart::where(function ($query) use ($user_id, $device_cart_id) {
                            $query->where('user_id', $user_id)
                                ->orWhere('device_cart_id', $device_cart_id);
                        })->delete();


                        return view('front_end.thankyou', [
                            'session' => $session,
                            'page_heading' => $page_heading,
                            'order' => $order,
                        ]);
                    } else {
                        \Log::error('Failed to save order:', ['order' => $order]);
                        return redirect()->route('cart')->with('error', 'Failed to create order.');
                    }
                } else {
                    \Log::error('No temporary order found for user:', ['user_id' => $user_id]);
                    return redirect()->route('cart')->with('error', 'No temporary order found for this user.');
                }
            } else {
                \Log::error('Payment not successful, status:', ['status' => $paymentIntent->status]);
                return redirect()->route('checkout')->with('error', 'Payment not successful.');
            }
        } else {
            \Log::error('Unable to verify payment, no payment intent found.');
            return redirect()->route('checkout')->with('error', 'Unable to verify payment.');
        }

        \Log::error('Error during success:', ['error' => $e->getMessage()]);
        return redirect()->route('cart')->with('error', 'Unable to retrieve session or process the order: ' . $e->getMessage());
    }









    private function getLineItems()
    {
        // Retrieve cart items from the user's cart
        $cartItems = $this->getCartItems(Auth::id() ?? 0, request()->cookie('device_cart_id'));

        // Fetch settings from the database (for tax and shipping charge)
        $settings = SettingsModel::first();
        $tax_percentage = $settings->tax_percentage ?? 0;
        $shipping_charge = $settings->shipping_charge ?? 0;

        // Initialize an array to store line items for Stripe
        $line_items = [];

        // Calculate subtotal, tax, and total tax
        $subtotal = 0;
        $totalTax = 0;

        foreach ($cartItems as $item) {
            $itemPrice = $item['price'] * $item['quantity'];
            $subtotal += $itemPrice;
            $itemTax = ($item['price'] * $tax_percentage) / 100;
            $totalTax += $itemTax;

            // Add the item to the line items array
            $line_items[] = [
                'price_data' => [
                    'currency' => 'AED',
                    'product_data' => [
                        'name' => $item['name'],
                    ],
                    'unit_amount' => $item['price'] * 100, // Price + tax (converted to cents)
                ],
                'quantity' => $item['quantity'],
            ];
        }

        // Add shipping charge as a separate line item if applicable
        if ($shipping_charge > 0) {
            $line_items[] = [
                'price_data' => [
                    'currency' => 'AED',
                    'product_data' => [
                        'name' => 'Shipping Charge',
                    ],
                    'unit_amount' => $shipping_charge * 100, // Shipping charge in cents
                ],
                'quantity' => 1,
            ];
        }

        // Add total tax as a separate line item if applicable
        if ($totalTax > 0) {
            $line_items[] = [
                'price_data' => [
                    'currency' => 'AED',
                    'product_data' => [
                        'name' => 'Tax',
                    ],
                    'unit_amount' => $totalTax * 100, // Tax amount in cents
                ],
                'quantity' => 1,
            ];
        }

        return $line_items;
    }



    private function getCartItems($user_id, $device_cart_id)
    {
        
        $user_id=($user_id==0)?'001':$user_id;
        $cartItems = Cart::where(function ($query) use ($user_id, $device_cart_id) {
            $query->where('user_id', $user_id)
                ->orWhere('device_cart_id', $device_cart_id);
        })->get();

        // Fetch product details for each cart item
        $cartItems = $cartItems->map(function ($item) {
            if($item->product_attribute_id){
             $product = ProductModel::getProductVariant($item->product_id, $item->product_attribute_id);
           $product=$product[1];
           $attributes = ProductModel::getSelectedProductAttributeValsFull($item->product_attribute_id)->first();
          
            }
            else{
            $product = ProductModel::getProductInfo($item->product_id)->first();
             $attributes = ProductModel::getProductAttributesByProductId($item->product_id);
            }

            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'name' => $product->product_name ?? 'N/A',
                'image' => $product && $product->image
                    ? asset('uploads/products/' . explode(',', $product->image)[0])
                    : asset('default-image.jpg'), // Use a default image if none is available
                'price' => $product->sale_price ?? 0,
                'quantity' => $item->quantity,
                'variant' => $item->product_attribute_id ?? 'N/A',
                'variant_name'=>($item->product_attribute_id && isset($attributes->attribute_name))?$attributes->attribute_name:'',
                'variant_value'=>($item->product_attribute_id && isset($attributes->attribute_name))?$attributes->attribute_values:'',
            ];
        });

        return $cartItems;
    }

    public function updateQuantity(Request $request)
    {
        $validated = $request->validate([
            'cart_id' => 'required|numeric|min:1',
            'action' => 'required|string|in:add,subtract',
        ]);

        $cart_id = $validated['cart_id'];
        $action = $validated['action'];

        // Fetch the cart item
        $cartItem = Cart::find($cart_id);

        if (!$cartItem) {
            return response()->json(['status' => 0, 'message' => 'Cart item not found.']);
        }

        $product = ProductModel::getProductInfo($cartItem->product_id)->first();
        if (!$product) {
            return response()->json(['status' => 0, 'message' => 'Product not found.']);
        }

        $in_stock = $product->stock_quantity;
        $allow_back_order = $product->allow_back_order;

        // Update the quantity based on action
        if ($action === 'add') {
            if ($cartItem->quantity + 1 <= $in_stock || $allow_back_order) {
                $cartItem->quantity += 1;
                $cartItem->save();
            } else {
                return response()->json(['status' => 0, 'message' => 'Stock limit exceeded.']);
            }
        } elseif ($action === 'subtract') {
            if ($cartItem->quantity > 1) {
                $cartItem->quantity -= 1;
                $cartItem->save();
            } else {
                return response()->json(['status' => 0, 'message' => 'Quantity cannot be less than 1.']);
            }
        }

        // Retrieve updated cart items
        $cartItems = $this->getCartItems(Auth::id() ?? 0, request()->cookie('device_cart_id'));

        // Calculate the total
        $total = $cartItems->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return response()->json([
            'status' => 1,
            'message' => 'Quantity updated successfully.',
            'cart' => $cartItems,
            'total' => $total,
            'item_count' => $cartItems->count(),
        ]);
    }

    public function clearCart(Request $request)
    {
        $user_id = Auth::id() ?? 0;
        $device_cart_id = $request->cookie('device_cart_id') ?? null;

        Cart::where(function ($query) use ($user_id, $device_cart_id) {
            $query->where('user_id', $user_id)
                ->orWhere('device_cart_id', $device_cart_id);
        })->delete();

        return response()->json(['status' => 1, 'message' => 'Cart cleared successfully.']);
    }



}