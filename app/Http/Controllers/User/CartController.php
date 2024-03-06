<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Cookie::queue(
        //     Cookie::forget('cart')
        // );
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
        $Total = 0;
        if (!empty($cart)) {
            foreach ($cart as $value) {
                $subTotal += $value['price'] * $value['quantity'];
                $Total = $subTotal + ($subTotal * 0.1);
            }
        }
        return view('User.Cart.index', compact('cart', 'subTotal', 'Total'));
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

        if ($format === "1e+1h") {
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
        $item = $request->item;
        $cart = json_decode(Cookie::get('cart'), true);
        $cart[$item]['quantity'] = $request->quantity;
        Cookie::queue('cart', json_encode($cart), 60 * 24 * 7);

        $subTotal = 0;
        $Total = 0;
        foreach ($cart as $value) {
            $subTotal += $value['price'] * $value['quantity'];
            $Total = $subTotal + ($subTotal * 0.1);
        }

        $data = [];
        $data['item'] = $cart[$item]['book_id'];
        $data["item_total"] = $cart[$item]['quantity'];
        $data['item_total_price'] = $cart[$item]['price'] * $cart[$item]['quantity'];
        $data['SubTotal'] = $subTotal;
        $data['Total'] = $Total;
        return response()->json($data);
    }

    public function destroy_item(Request $request)
    {
        $deleteItem = $request->get('item');
        $cart = json_decode(Cookie::get('cart'), true);
        $newCart = [];
        foreach($cart as $item => $value) {
            if($item !== $deleteItem) {
                $newCart[$item] = $value;
            }
        }
        Cookie::queue('cart',json_encode($newCart), 60 * 2 * 7);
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
}
