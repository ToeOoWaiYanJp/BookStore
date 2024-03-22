<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Author;
use App\Models\Admin\Book;
use App\Models\Order;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('User.Authors.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Author $author)
    {
        $bestSellers =  $author->books()
            ->whereHas('orders', function ($query) {
                $query->where('paid', true);
            })->withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->limit(6)
            ->get();

        $totalBooksSold = Order::whereHas('books', function ($query) use ($author) {
            $query->where('author_id', $author->id);
        })->get()->flatMap(function ($order) use ($author) {
            return $order->books->where('author_id', $author->id)->map(function ($book) {
                if ($book->pivot->format === "1h" || $book->pivot->format === "1e_1h") {
                    return $book->pivot->quantity;
                } else {
                    return 0; // If format doesn't match, return 0
                }
            });
        })->sum();
        return view('User.Authors.view', compact('author', 'bestSellers', 'totalBooksSold'));
    }
}
