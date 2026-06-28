<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutService $checkoutService) {}

    public function viewCheckout(Request $req)
    {
        //
    }

    public function processCheckout(Request $req)
    {
        $shippingData = $req->only([
            'shipping_name',
            'shipping_email',
            'shipping_phone',
            'shipping_address',
            'shipping_city',
            'shipping_state',
            'shipping_postal_code',
            'shipping_country',
            'coupon_code',
        ]);

        $order = $this->checkoutService->placeOrder($shippingData);

        if($order)
            return response()->json([
                'status' => true,
                'message' => 'order placed successfulyy',
                'order_number' => $order->order_number
            ]);

    }
}
