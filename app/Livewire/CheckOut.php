<?php

namespace App\Livewire;

use App\Models\Admin\Book;
use App\Models\GiftCard;
use App\Models\Notification;
use App\Models\Order;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Cookie;
use Livewire\Attributes\Rule;
use Livewire\Component;

class CheckOut extends Component
{
    public $cart = [];

    public $total = 0;

    public $deliveryNeeded = false;

    public $deliveryOption = 1;

    public $payment;

    public $discountCode;

    public $coupon;

    #[Rule('required')]
    public $firstName;

    #[Rule('required')]
    public $lastName;

    #[Rule('required')]
    public $country;

    #[Rule('required')]
    public $township;

    #[Rule('required')]
    public $address;

    #[Rule('required|integer')]
    public $zipCode;

    #[Rule('required|email')]
    public $email;

    #[Rule('required')]
    public $phone;

    public function render()
    {
        $this->total = 0;
        $this->getTotalAmount();
        return view('livewire.check-out');
    }

    public function getTotalAmount()
    {
        if (!empty($this->cart)) {
            foreach ($this->cart as $value) {
                $this->total += $value['price'] * $value['quantity'];
            }
        }
        if (!empty($this->coupon)) {
            if (!empty($this->coupon['amount_off'])) {
                $this->total -= $this->coupon['amount_off'] / 100;
            } else {
                $this->total -= $this->total * ($this->coupon['percent_off'] / 100);
            }
        }
    }

    public function removeDelivery()
    {
        $cart = json_decode(Cookie::get('cart'), true);
        $data = [];
        if ($cart) {
            foreach ($cart as $key => $value) {
                if (strpos($key, 'delivery') === 0) {
                } else {
                    $data[$key] = $value;
                }
            }
        }
        Cookie::queue('cart', json_encode($data), 60 * 24 * 7);

        if ($this->cart) {
            $newCart = [];
            foreach ($this->cart as $key => $value) {
                if ($key !== "delivery") {
                    $newCart[$key] = $value;
                }
            }
            $this->cart = $newCart;
        }
    }

    public function mount()
    {
        $this->payment = 0;

        $data = json_decode(Cookie::get('cart'), true);

        $pushData = null;

        $loginNeeded = false;

        if ($data) {
            foreach ($data as $key => $value) {
                if (strpos($key, 'book_') === 0) {
                    $book = Book::find($value['book_id']);
                    $pushData = $value;
                    $pushData['name'] = $book->name;
                    $pushData['image'] = $book->image;
                    $this->cart[$key] = $pushData;
                    if ($value['format'] === "EBook + Hard Copy" || $value['format'] === "EBook") {
                        $loginNeeded = true;
                    }
                }
                if (strpos($key, 'gift_card') === 0) {
                    $pushData = $value;
                    $pushData['name'] = "Gift Card";
                    $pushData['image'] = "img/giftCard.jpg";
                    $this->cart[$key] = $pushData;
                    $loginNeeded = true;
                }
                if (strpos($key, 'delivery') === 0) {
                    $this->cart[$key] = $value;
                    if ($value['name'] === "Priority USPS") {
                        $this->deliveryOption = 2;
                    }
                    if ($value['name'] === "UPS SurePost") {
                        $this->deliveryOption = 3;
                    }
                    if ($value['name'] === "UPS Ground") {
                        $this->deliveryOption = 4;
                    }
                }
                if (strpos($key, '1h') !== false) {
                    $this->deliveryNeeded = true;
                }
            }

            if (!isset($data['delivery']) && $this->deliveryNeeded) {
                $this->cart['delivery'] = [
                    'name' => 'Standard USPS',
                    'price' => 3.99,
                    'quantity' => 1
                ];
            }
        }

        if (!isset($data['delivery']) && $this->deliveryNeeded) {
            $data = json_decode(Cookie::get('cart'), true);
            $data['delivery'] = [
                'name' => 'Standard USPS',
                'price' => 3.99,
                'quantity' => 1
            ];
            Cookie::queue('cart', json_encode($data), 60 * 24 * 7);
        }

        $detail = json_decode(Cookie::get('billing_details'), true);

        if (isset($detail)) {
            $this->firstName = $detail['first_name'];
            $this->lastName = $detail['last_name'];
            $this->country = $detail['country'];
            $this->township = $detail['township'];
            $this->address = $detail['address'];
            $this->zipCode = $detail['zip_code'];
            $this->email = $detail['email'];
            $this->phone = $detail['phone'];
        }

        if ($this->deliveryNeeded === false) {
            $this->removeDelivery();
        }
        if ($loginNeeded) {
            if (!auth()->check()) {
                return redirect()->route('user.register')->with('error', 'You need to be login to be able to purchase Ebook and Gift Cards.');
            }
        }

        if (auth()->check()) {
            $this->email = auth()->user()->email;
        }
        // dd($this->cart);
    }

    public function changeDeliveryOption($id, $name, $price)
    {
        $this->deliveryOption = $id;
        $data = json_decode(Cookie::get('cart'), true);
        $data['delivery'] = [
            'name' => $name,
            'price' => $price,
            'quantity' => 1
        ];
        Cookie::queue('cart', json_encode($data), 60 * 24 * 7);
        $this->cart['delivery']['name'] = $name;
        $this->cart['delivery']['price'] = $price;
    }

    public function saveBillingDetails()
    {
        $this->validate();
        $detail = json_decode(Cookie::get('billing_details'), true);
        $detail['first_name'] = $this->firstName;
        $detail['last_name'] = $this->lastName;
        $detail['country'] = $this->country;
        $detail['township'] = $this->township;
        $detail['address'] = $this->address;
        $detail['zip_code'] = $this->zipCode;
        $detail['email'] = $this->email;
        $detail['phone'] = $this->phone;
        Cookie::queue('billing_details', json_encode($detail), 60 * 24 * 7);
        return session()->flash('success', 'Billing Details saved successfully!');
    }

    public function resetBillingDetails()
    {
        Cookie::queue(Cookie::forget('billing_details'));
        $this->reset('firstName', 'lastName', 'country', 'township', 'address', 'zipCode', 'email', 'phone');
        if (auth()->check()) {
            $this->email = auth()->user()->email;
        }
    }

    public function checkout()
    {
        try{
            $this->validate();
            if ($this->payment === "1") {
                $this->cardCheckout();
            }
            if ($this->payment === "2") {
                $this->codCheckout();
            }
        }
        catch(Exception $e) {
            return redirect()->route('user.cart.checkout.detail')->with('error','Please fill out all the fields.');
        }
    }

    public function applyDiscountCode()
    {
        $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));
        try {
            $gift_card = GiftCard::where('code', $this->discountCode)->where('paid', true)->where('used', true)->where('to', $this->email)->first();
            if ($gift_card) {
                $this->reset('coupon');
                return session()->flash('apply_error', "Coupon already used.");
            } else {
                $coupon = $stripe->coupons->retrieve($this->discountCode);
                if ($coupon->valid) {
                    $GiftCard = GiftCard::where('code', $coupon->id)->first();
                    if (!empty($GiftCard)) {
                        if ($GiftCard->to === $this->email && $GiftCard->paid && !$GiftCard->used) {
                            $this->coupon['id'] = $coupon->id;
                            $this->coupon['amount_off'] = $coupon->amount_off;
                            $this->coupon['percent_off'] = $coupon->percent_off;
                            $discount = $coupon->percent_off ? $coupon->percent_off . " percent off." : $coupon->amount_off / 100 . "$ amount off.";
                            return session()->flash('apply_success', "Coupon has been applied. You will now get " . $discount);
                        } else {
                            $this->reset('coupon');
                            return session()->flash('apply_error', "Coupon is not valid or has expired");
                        }
                    } else {
                        $this->coupon['id'] = $coupon->id;
                        $this->coupon['amount_off'] = $coupon->amount_off;
                        $this->coupon['percent_off'] = $coupon->percent_off;
                        $discount = $coupon->percent_off ? $coupon->percent_off . " percent off." : $coupon->amount_off / 100 . "$ amount off.";
                        return session()->flash('apply_success', "Coupon has been applied. You will now get " . $discount);
                    }
                } else {
                    $this->reset('coupon');
                    return session()->flash('apply_error', "Coupon is not valid or has expired");
                }
            }
        } catch (Exception $e) {
            $this->reset('coupon');
            return session()->flash('apply_error', $e->getMessage());
        }
    }

    public function codCheckout()
    {
        if ($this->total <= 0) {
            $this->total = 0;
        }
        $data = [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'country' => $this->country,
            'township' => $this->township,
            'address' => $this->address,
            'zip_code' => $this->zipCode,
            'email' => $this->email,
            'phone' => $this->phone,
            'total' => $this->total,
            'payment' => 'cod',
        ];
        if (!empty($this->cart['delivery'])) {
            $data['delivery_option'] = $this->cart['delivery']['name'];
        }

        $order = Order::create($data);

        $order = $this->createOrder($order);

        foreach($order->books as $book) {
            $book->stock-=$book->pivot->quantity;
            $book->save();
        }

        $notificationData = [
            'email' => $order->email,
            'message' => "Your cash on delivery order has been made successfully.",
            'url' => route('user.profile.show')."#completedOrder"
        ];

        Notification::create($notificationData);

        return redirect()->route('user.cart.checkout.success');
    }

    public function cardCheckout()
    {
        $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));

        $line_items = [];

        $cart = json_decode(Cookie::get('cart'), true);
        foreach ($cart as $key => $item) {
            if (strpos($key, "book_") === 0) {
                $book = Book::find($item['book_id']);
                $line_items[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $book->name,
                        ],
                        'unit_amount' => $item['price'] * 100,
                    ],
                    'quantity' => $item['quantity'],
                ];
            } elseif (strpos($key, "gift_card") === 0) {
                $line_items[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => "Gift Card",
                        ],
                        'unit_amount' => $item['price'] * 100,
                    ],
                    'quantity' => $item['quantity'],
                ];
            } elseif (strpos($key, "delivery") === 0) {
                $line_items[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $item['name'],
                        ],
                        'unit_amount' => $item['price'] * 100,
                    ],
                    'quantity' => $item['quantity'],
                ];
            }
        }

        try {
            if (!empty($this->coupon)) {
                $checkout_session = $stripe->checkout->sessions->create([
                    'line_items' => $line_items,
                    'mode' => 'payment',
                    'discounts' => [['coupon' => $this->coupon['id']]],
                    'success_url' => route('user.cart.checkout.success', [], true) . "?session_id={CHECKOUT_SESSION_ID}",
                    'cancel_url' => route('user.cart.checkout.cancel', [], true)."?session_id={CHECKOUT_SESSION_ID}",
                ]);
            } else {
                $checkout_session = $stripe->checkout->sessions->create([
                    'line_items' => $line_items,
                    'mode' => 'payment',
                    'success_url' => route('user.cart.checkout.success', [], true) . "?session_id={CHECKOUT_SESSION_ID}",
                    'cancel_url' => route('user.cart.checkout.cancel', [], true)."?session_id={CHECKOUT_SESSION_ID}",
                ]);
            }

            if ($this->total <= 0) {
                $this->total = 0;
            }

            $data = [
                'first_name' => $this->firstName,
                'last_name' => $this->lastName,
                'country' => $this->country,
                'township' => $this->township,
                'address' => $this->address,
                'zip_code' => $this->zipCode,
                'email' => $this->email,
                'phone' => $this->phone,
                'total' => $this->total,
                'payment' => 'card',
                'session_id' => $checkout_session->id
            ];
            if (!empty($this->coupon)) {
                $data['discount_code'] = $this->coupon['id'];
            }
            if (!empty($this->cart['delivery'])) {
                $data['delivery_option'] = $this->cart['delivery']['name'];
            }
            $order = Order::create($data);

            $this->createOrder($order);

            return redirect($checkout_session->url);
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function createOrder(Order $order)
    {
        $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));

        foreach ($this->cart as $key => $value) {
            if (strpos($key, 'book_') === 0) {
                if ($value['format'] === "EBook") {
                    $format = "1e";
                }
                if ($value['format'] === "Hard Copy") {
                    $format = "1h";
                }
                if ($value['format'] === "EBook + Hard Copy") {
                    $format = "1e_1h";
                }
                $order->books()->attach($value['book_id'], ['format' => $format, 'quantity' => $value['quantity']]);
            }
            if (strpos($key, 'gift_card') === 0) {
                $coupon = $stripe->coupons->create([
                    'max_redemptions' => 1,
                    'amount_off' => intval($value['price']) * 100,
                    'currency' => 'usd',
                    'duration' => 'once',
                ]);
                $giftCard = GiftCard::create([
                    'code' => $coupon->id,
                    'from' => $value['from'],
                    'to' => $value['to'],
                    'amount' => intval($value['price']),
                    'description' => $value['description'],
                ]);
                $order->giftCards()->attach($giftCard->id);
            }
        }
        return $order;
    }
}
