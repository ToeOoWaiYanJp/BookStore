<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Book;
use App\Models\GiftCard;
use App\Models\Notification;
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

        if (auth()->check()) {
            if ($format === "1e_1h" || $format === "1e") {
                $orders = Order::where('email', auth()->user()->email)->where('paid', true)->get();
                $alreadyBought = false;
                if ($orders) {
                    foreach ($orders as $order) {
                        $books = $order->books()->where('book_id', $book->id)->get();
                        if ($books) {
                            foreach ($books as $book) {
                                if ($book->pivot->format === "1e_1h" || $book->pivot->format === "1e") {
                                    $alreadyBought = true;
                                    break 2;
                                }
                            }
                        }
                    }
                }
                if ($alreadyBought) {
                    return response()->json([
                        'status' => false,
                        'increment' => false,
                        'message' => "You already bought EBook for this book. You can only buy Hard Copy."
                    ]);
                }
            }
        }

        if ($format === "1e_1h") {
            $price = number_format($book->getBookPrice(), 2, '.', '');
            $formatName = "EBook + Hard Copy";
        } elseif ($format === "1e" || $format === "1h") {
            $price = number_format($book->getBookPrice() - ($book->getBookPrice() * 0.1), 2, '.', '');
            $formatName = $format === "1e" ? "EBook" : "Hard Copy";
        } else {
            return response()->json(['status' => false, 'increment' => false, 'message' => 'Invalid format selection']);
        }

        $cartJson = Cookie::get('cart');
        $cart = $cartJson ? json_decode($cartJson, true) : [];

        $cartItemId = 'book_' . $book->id . '_' . $format;

        if (isset($cart[$cartItemId])) {
            if (strpos($format, '1h') === 0) {
                $cart[$cartItemId]['quantity']++;
                Cookie::queue('cart', json_encode($cart), 60 * 24 * 7);
                return response()->json(['status' => true, 'increment' => false]);
            } else {
                return response()->json(['status' => false, 'increment' => false, 'message' => "Item already added in cart. Can only increase quantity for Hard Copy."]);
            }
        } else {
            if ($format === "1e_1h") {
                $findItem = "book_" . $book->id . '_' . "1e";
                if (isset($cart[$findItem])) {
                    return response()->json(['status' => false, 'increment' => false, 'message' => "EBook already added in the cart. Cannot buy EBook twice."]);
                } else {
                    $cart[$cartItemId] = [
                        'book_id' => $book->id,
                        'quantity' => 1,
                        'price' => $price,
                        'format' => $formatName
                    ];
                    Cookie::queue('cart', json_encode($cart), 60 * 24 * 7);
                    return response()->json(['status' => true, 'increment' => true]);
                }
            } elseif ($format === "1e") {
                $findItem = "book_" . $book->id . '_' . "1e_1h";
                if (isset($cart[$findItem])) {
                    return response()->json(['status' => false, 'increment' => false, 'message' => "EBook+HardCopy already added in the cart. Cannot buy EBook twice."]);
                } else {
                    $cart[$cartItemId] = [
                        'book_id' => $book->id,
                        'quantity' => 1,
                        'price' => $price,
                        'format' => $formatName
                    ];
                    Cookie::queue('cart', json_encode($cart), 60 * 24 * 7);
                    return response()->json(['status' => true, 'increment' => true]);
                }
            } else {
                $cart[$cartItemId] = [
                    'book_id' => $book->id,
                    'quantity' => 1,
                    'price' => $price,
                    'format' => $formatName
                ];
                Cookie::queue('cart', json_encode($cart), 60 * 24 * 7);
                return response()->json(['status' => true, 'increment' => true]);
            }
        }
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
        $total = floatval($request->total);

        $item = $request->item;
        $cart = json_decode(Cookie::get('cart'), true);

        $priceDifference = floatval($cart[$item]['price']) * (floatval($request->quantity) - floatval($cart[$item]['quantity']));
        $total += $priceDifference;

        $cart[$item]['quantity'] = floatval($request->quantity);
        Cookie::queue('cart', json_encode($cart), 60 * 24 * 7);

        $data['item'] = $item;
        $data['item_total_price'] = floatval($cart[$item]['price']) * floatval($cart[$item]['quantity']);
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
                        $notificationData = [
                            'email' => $order->email,
                            'message' => "You received a gift card from " . $giftCard->from(),
                            'url' => route('user.profile.show') . "#giftCard"
                        ];
                        Notification::create($notificationData);
                    }
                }
                if ($order->books()->count() > 0) {
                    foreach ($order->books as $book) {
                        if (strpos($book->pivot->format, '1h') !== false) {
                            $book->stock -= $book->pivot->quantity;
                            $book->save();
                        }
                    }
                }
                if (empty($order->delivery_option)) {
                    $order->status = true;
                }
                $order->save();
                $notificationData = [
                    'email' => $order->email,
                    'message' => "Your purchased order has been made successfully.",
                    'url' => route('user.profile.show') . "#completedOrder"
                ];
                Notification::create($notificationData);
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

    public function cancel(Request $request)
    {
        $order = Order::where('session_id', $request->get('session_id'))->first();
        $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));
        $status = $stripe->checkout->sessions->retrieve($order->session_id);
        if ($status['status'] === "open") {
            $stripe->checkout->sessions->expire($order->session_id);
        }
        if ($order->books()->count() > 0) {
            $order->books()->detach();
        }
        if ($order->giftCards()->count() > 0) {
            $giftCards = $order->giftCards;
            $order->giftCards()->detach();
            foreach ($giftCards as $giftCard) {
                $stripe->coupons->delete($giftCard->code);
                $giftCard->delete();
            }
        }
        $order->delete();
    }

    //kxsP5FJW
}
