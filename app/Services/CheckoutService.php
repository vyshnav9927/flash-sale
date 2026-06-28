<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;

class CheckoutService
{
    public function renderCheckoutPage()
    {
        //
    }

    public function placeOrder(array $shippingData)
    {
        $user = User::find(1);
        $order = $user->order()->create([
            'status' => Order::STATUS_PENDING,
            'payment_status' => Order::PAYMENT_UNPAID,
            'shipping_name' => $shippingData['shipping_name'],
            'shipping_email' => $shippingData['shipping_email'],
            'shipping_phone' => $shippingData['shipping_phone'],
            'shipping_address' => $shippingData['shipping_address'],
            'shipping_city' => $shippingData['shipping_city'],
            'shipping_state' => $shippingData['shipping_state'],
            'shipping_postal_code' => $shippingData['shipping_postal_code'],
            'shipping_country' => $shippingData['shipping_country'],
            'coupon_code' => $shippingData['coupon_code'],
        ]);
        return $order;
    }

    public function createOrder() {
        
    }
}
