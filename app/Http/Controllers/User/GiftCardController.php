<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class GiftCardController extends Controller
{
    public function index()
    {
        return view('User.Giftcard.index');
    }

    public function addGiftCardToCart(Request $request)
    {
        $request->validate([
            'from' => 'email|required',
            'to' => 'email|required',
            'price' => 'required',
            'description' => 'required'
        ]);
        $cartJson = Cookie::get('cart');
        $cart = $cartJson ? json_decode($cartJson, true) : [];

        $cartItemId = 'gift_card_' . $request->price . "_" . uniqid();

        $cart[$cartItemId] = [
            'quantity' => 1,
            'from' => $request->from,
            'to' => $request->to,
            'price' => $request->price,
            'description' => $request->description
        ];

        Cookie::queue('cart', json_encode($cart), 60 * 24 * 7);

        return redirect()->back()->with('success', 'Gift card added to cart successfully!');
    }

    public function getBanner()
    {
        $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));
        $coupons = $stripe->coupons->all()->data;
        $coupons = array_filter($coupons, function ($coupon) {
            return !empty($coupon->percent_off);
        });
        $coupons = array_filter($coupons, function($coupon) {
            return $coupon->valid;
        });
        return response()->json($coupons);
    }
}
