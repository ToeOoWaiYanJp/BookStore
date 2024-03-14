<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Book;
use App\Models\GiftCard;
use App\Models\Order;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\Customer;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cart = [];
        $data = json_decode(Cookie::get('cart'), true);
        if ($data) {
            foreach ($data as $key => $value) {
                if (strpos($key, 'book_') === 0) {
                    $book = Book::find($value['book_id']);
                    $pushData = $value;
                    $pushData['name'] = $book->name;
                    $pushData['image'] = $book->image;
                    $cart[$key] = $pushData;
                }
                if (strpos($key, 'gift_card') === 0) {
                    $pushData = $value;
                    $pushData['name'] = "Gift Card";
                    $pushData['image'] = "img/giftCard.jpg";
                    $cart[$key] = $pushData;
                }
            }
        }
        $subTotal = 0;
        if (!empty($cart)) {
            foreach ($cart as $value) {
                $subTotal += $value['price'] * $value['quantity'];
            }
        }
        return view('User.Cart.index', compact('cart', 'subTotal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function addBookToCart(Book $book, Request $request)
    {
        $format = $request->format;

        if ($format === "1e_1h") {
            $price = $book->getBookPrice();
            $formatName = "EBook + Hard Copy";
        } elseif ($format === "1e" || $format === "1h") {
            $price = $book->getBookPrice() - ($book->getBookPrice() * 0.1);
            $formatName = $format === "1e" ? "EBook" : "Hard Copy";
        } else {
            return response()->json(['message' => 'Invalid format selection'], 422);
        }

        $cartJson = Cookie::get('cart');
        $cart = $cartJson ? json_decode($cartJson, true) : [];

        $cartItemId = 'book_' . $book->id . '_' . $format;

        if (isset($cart[$cartItemId])) {
            $cart[$cartItemId]['quantity']++;
        } else {
            $cart[$cartItemId] = [
                'book_id' => $book->id,
                'quantity' => 1,
                'price' => $price,
                'format' => $formatName
            ];
        }

        Cookie::queue('cart', json_encode($cart), 60 * 24 * 7);

        return response()->json(true);
    }


    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $total = intval($request->total);

        $item = $request->item;
        $cart = json_decode(Cookie::get('cart'), true);

        $priceDifference = intval($cart[$item]['price']) * (intval($request->quantity) - intval($cart[$item]['quantity']));
        $total += $priceDifference;

        $cart[$item]['quantity'] = intval($request->quantity);
        Cookie::queue('cart', json_encode($cart), 60 * 24 * 7);

        $data['item'] = $item;
        $data['item_total_price'] = intval($cart[$item]['price']) * intval($cart[$item]['quantity']);
        $data['total'] = $total;

        return response()->json($data);
    }


    public function destroy_item(Request $request)
    {
        $deleteItem = $request->get('item');
        $cart = json_decode(Cookie::get('cart'), true);
        $newCart = [];
        foreach ($cart as $item => $value) {
            if ($item !== $deleteItem) {
                $newCart[$item] = $value;
            }
        }
        Cookie::queue('cart', json_encode($newCart), 60 * 2 * 7);
        return redirect()->route('user.cart.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        Cookie::queue(Cookie::forget('cart'));
        return redirect()->route('user.cart.index');
    }

    public function checkoutIndex()
    {
        return view('User.Cart.checkout');
    }

    public function tempCoupon()
    {
        // dd(json_decode(Cookie::get('cart'),true));

        // $giftCard = GiftCard::create([
        //     'code' => "8NaiF3zP",
        //     'from' => "toeoowaiyan4252@gmail.com",
        //     'to' => "toeoowaiyan4252@gmail.com",
        //     'amount' => 50,
        //     'description' => "fuck you man.",
        // ]);

        $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));

        // $session = $stripe->checkout->sessions->allLineItems('cs_test_b1ZpqlLbC1MIeE5J7d8qP3MbwWV0zoFmgxsJnLfttGQWNOfmaC00HCycWs');
        // dd($session);

        // dd(Carbon::now()->addMonths(12)->unix());

        // $coupon = $stripe->coupons->create([
        //     'max_redemptions' => 1,
        //     // 'percent_off' => 20,
        //     'amount_off' => 50 * 100,
        //     'currency' => 'usd',
        //     'duration' => 'once',
        //     'redeem_by' => Carbon::now()->addMonths(1)->unix(),
        // ]);

        // $coupon = $stripe->coupons->retrieve('gHvce0Oj');

        // $stripe->coupons->delete('8NaiF3zP');

        // $promotionCode = $stripe->promotionCodes->create([
        //     'coupon' => 'OjDBYgDH',
        //     'code' => 'TESTCODE',
        //     'restrictions' => [
        //         'first_time_transaction' => true
        //     ]
        // ]);

        // $promotionCode = $stripe->promotionCodes->all();

        // $coupon = $stripe->coupons->all();

        $coupon = $stripe->coupons->retrieve('Ifwm36fZ');

        dd($coupon);

        // dd($promotionCode);

    }


    //cs_test_b1bvkbtTAuWLpA0RT7qg3ez0CkTY2VghLr4w8bcAc1gSuetUOkDQvu8RpV
    public function success(Request $request)
    {
        $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));
        $session_id = $request->get('session_id');
        if (!empty($session_id)) {
            $order = Order::where('session_id', $session_id)->where('paid', false)->first();
            if ($order) {
                $order->paid = true;
                $GiftCard = GiftCard::where('code', $order->discount_code)->first();
                if (!empty($GiftCard)) {
                    $GiftCard->used = true;
                    $stripe->coupons->delete($GiftCard->code);
                    $GiftCard->save();
                }
                if ($order->giftCards()->count() > 0) {
                    foreach ($order->giftCards as $giftCard) {
                        $giftCard->paid = true;
                        $giftCard->save();
                    }
                }
                if ($order->books()->count() > 0) {
                    foreach ($order->books as $book) {
                        if (strpos($book->pivot->format, '1h') !== false) {
                            $book->stock -= 1;
                            $book->save();
                        }
                    }
                }
                $order->save();
                Cookie::queue(Cookie::forget('cart'));
                return view('User.Cart.success');
            } else {
                abort('419');
            }
        } else {
            Cookie::queue(Cookie::forget('cart'));
            return view('User.Cart.success');
        }
    }

    public function cancel()
    {
    }

    //kxsP5FJW
}
