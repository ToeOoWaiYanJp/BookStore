<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Admin\Book;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $books = Order::where('paid', true)->whereHas('books', function ($query) {
            $query->where(function ($query2) {
                $query2->where('format', '1h')
                    ->orWhere('format', '1e_1h');
            });
        })->get()->map(function ($order) {
            return $order->books->where(function ($book) {
                return $book->pivot->format === '1h' || $book->pivot->format === "1e_1h";
            });
        });

        $books = $books->flatten()->unique(function ($book) {
            return $book['id'];
        });
        if (isset($authorFilter)) {
            $books = $books->filter(function ($book) use ($authorFilter) {
                return $book->author_id === $authorFilter;
            });
        }

        $soldBooks = $books->map(function ($book) {
            $bookID = $book->id;
            $book = $book->orders->where('paid', true)->map(function ($order) use ($bookID) {
                $created_at = $order->created_at;
                return $order->books->where('id', $bookID)->where(function ($book) {
                    return $book->pivot->format === "1h" || $book->pivot->format === "1e_1h";
                })->map(function ($book) use ($created_at) {
                    return ['month' => $created_at->format('m'), 'quantity' => $book->pivot->quantity];
                });
            })->map(function ($group) {
                $monthArray = [];
                foreach ($group as $item) {
                    if (!empty($monthArray[$item['month']])) {
                        $monthArray[$item['month']] += $item['quantity'];
                    } else {
                        $monthArray[$item['month']] = $item['quantity'];
                    }
                }
                return $monthArray;
            });
            return $book;
        })->map(function ($group) {
            $monthArray = [];
            foreach ($group as $item) {
                foreach ($item as $key => $value) {
                    if (!empty($monthArray[$key])) {
                        $monthArray[$key] += $value;
                    } else {
                        $monthArray[$key] = $value;
                    }
                }
            }
            return $monthArray;
        });

        $books_sold = 0;

        foreach ($soldBooks as $bookArray) {
            foreach($bookArray as $key=>$value) {
                $books_sold += $value;
            }
        }

        $user_count = User::count();
        $review_count = DB::table('book_review')->count();

        $order_count = Order::count();
        $orders = Order::whereHas('books');

        $highestSoldBooks = Order::with('books')
            ->withCount('books')
            ->get()
            ->flatMap(function ($order) {
                return $order->books;
            })
            ->filter(function ($book) {
                return $book->pivot->format === "1h" || $book->pivot->format === "1e_1h";
            })
            ->groupBy('id')
            ->map(function ($group) {
                return [
                    'id' => $group->first()->id,
                    'name' => $group->first()->name,
                    'author' => $group->first()->author->name,
                    'image' => $group->first()->getBookCover(),
                    'total_sold' => $group->sum('pivot.quantity'),
                ];
            })
            ->sortByDesc('total_sold')
            ->take(5);

        $pendingOrders = Order::where('status', false)->latest()->take(5)->get();

        return view('Admin.index', compact('user_count', 'review_count', 'books_sold', 'order_count', 'highestSoldBooks', 'pendingOrders'));
    }
}
