<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\User\Review;
use Illuminate\Http\Request;

class ChartController extends Controller
{
    public function userChart()
    {
        $users = User::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $labels = [];
        $data = [];
        $colors = [
            '#FF5733',
            '#C70039',
            '#900C3F',
            '#581845',
            '#2980B9',
            '#00FF00',
            '#FFD700',
            '#FF4500',
            '#9400D3',
            '#4B0082',
            '#8B4513',
            '#FF6347',
        ];

        for ($i = 1; $i <= 12; $i++) {
            $month = date('F', mktime(0, 0, 0, $i, 1));
            $count = 0;

            foreach ($users as $user) {
                if ($user->month == $i) {
                    $count = $user->count;
                    break;
                }
            }

            $labels[] = $month;
            $data[] = $count;
        }

        $datasets = [
            [
                'label' => 'Users',
                'data' => $data,
                'backgroundColor' => $colors,
            ],
        ];

        return view('Admin.Charts.users', compact('datasets', 'labels'));
    }

    public function orderChart()
    {
        $orders = Order::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $labels = [];
        $data = [];
        $colors = [
            '#FF5733',
            '#C70039',
            '#900C3F',
            '#581845',
            '#2980B9',
            '#00FF00',
            '#FFD700',
            '#FF4500',
            '#9400D3',
            '#4B0082',
            '#8B4513',
            '#FF6347',
        ];

        for ($i = 1; $i <= 12; $i++) {
            $month = date('F', mktime(0, 0, 0, $i, 1));
            $count = 0;

            foreach ($orders as $order) {
                if ($order->month == $i) {
                    $count = $order->count;
                    break;
                }
            }

            $labels[] = $month;
            $data[] = $count;
        }

        $datasets = [
            [
                'label' => 'Orders',
                'data' => $data,
                'backgroundColor' => $colors,
            ],
        ];

        return view('Admin.Charts.orders', compact('datasets', 'labels'));
    }

    public function booksSoldChart(Request $request)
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

        $authors = $books->map(function ($bookArr) {
            return $bookArr->map(function ($book) {
                return $book->author;
            });
        })->flatten()->unique()->toArray();

        if (isset($request->authorFilter)) {
            $authorFilter = intval($request->authorFilter);
        }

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

        $bookCounts = [];

        foreach ($soldBooks as $bookArray) {
            foreach ($bookArray as $key => $value) {
                if (isset($bookCounts[$key])) {
                    $bookCounts[$key] += $value;
                } else {
                    $bookCounts[$key] = $value;
                }
            }
        }

        $labels = [];
        $data = [];
        $colors = [
            '#FF5733',
            '#C70039',
            '#900C3F',
            '#581845',
            '#2980B9',
            '#00FF00',
            '#FFD700',
            '#FF4500',
            '#9400D3',
            '#4B0082',
            '#8B4513',
            '#FF6347',
        ];

        for ($i = 1; $i <= 12; $i++) {
            $month = date('F', mktime(0, 0, 0, $i, 1));
            $count = 0;
            foreach ($bookCounts as $key => $value) {
                if (intval($key) == $i) {
                    $count = $value;
                    break;
                }
            }
            $labels[] = $month;
            $data[] = $count;
        }

        $datasets = [
            [
                'label' => 'Orders',
                'data' => $data,
                'backgroundColor' => $colors,
            ],
        ];

        return view('Admin.Charts.books', compact('datasets', 'labels', 'authors'));
    }

    public function reviewChart()
    {
        $reviews = Review::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $labels = [];
        $data = [];
        $colors = [
            '#FF5733',
            '#C70039',
            '#900C3F',
            '#581845',
            '#2980B9',
            '#00FF00',
            '#FFD700',
            '#FF4500',
            '#9400D3',
            '#4B0082',
            '#8B4513',
            '#FF6347',
        ];

        for ($i = 1; $i <= 12; $i++) {
            $month = date('F', mktime(0, 0, 0, $i, 1));
            $count = 0;

            foreach ($reviews as $review) {
                if ($review->month == $i) {
                    $count = $review->count;
                    break;
                }
            }

            $labels[] = $month;
            $data[] = $count;
        }

        $datasets = [
            [
                'label' => 'Reviews',
                'data' => $data,
                'backgroundColor' => $colors,
            ],
        ];

        return view('Admin.Charts.reviews', compact('datasets', 'labels'));
    }
}
