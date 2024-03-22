<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:edit', [
            'only' => [
                'updateStatus',
            ]
        ]);
        $this->middleware('role:full', [
            'only' => [
                'delete'
            ]
        ]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $orders = Order::all();
            return DataTables::of($orders)
                ->editColumn('name', function ($e) {
                    return $e->first_name . " " . $e->last_name;
                })
                ->editColumn("total", function ($e) {
                    return "$ " . $e->total;
                })
                ->editColumn('paid', function ($e) {
                    return $e->paid ? "Paid" : "Not yet paid";
                })
                ->editColumn("status", function ($e) {
                    $message = $e->status ? "Delivered" : "Pending";
                    return "<div id='order_" . $e->id . "'>" . $message . "</div>";
                })
                ->editColumn('created_at', function ($e) {
                    return Carbon::parse($e->created_at)->diffForHumans();
                })
                ->addColumn("orderDetail", function ($a) {
                    return "<a href='javascript:void(0)' id='getOrderDetails' order_id='" . $a->id . "' data-bs-toggle='modal' data-bs-target='#detailPopup' class='text-success'>View</a>";
                })
                ->addColumn("orderUpdate", function ($a) {
                    return "<a href='javascript:void(0)' id='updateOrderDetails' order_id='" . $a->id . "'  data-bs-toggle='modal' data-bs-target='#updatePopup' class='text-primary'>Update</a>";
                })
                ->addColumn("orderDelete", function ($a) {
                    return "<a href='javascript:void(0)' order_id='" . $a->id . "' id='deleteOrder' class='text-danger'>Delete</a>";
                })
                ->rawColumns(['orderDetail', 'orderUpdate', 'orderDelete', 'status'])
                ->make(true);
        };
        return view('Admin.Orders.index');
    }

    public function getOrderDetails(Order $order, Request $request)
    {
        if ($request->ajax()) {
            $data = [];
            if ($order->books()->count() > 0) {
                foreach ($order->books as $book) {
                    if ($book->pivot->format === "1e") {
                        $format = "EBook";
                    } elseif ($book->pivot->format === "1h") {
                        $format = "Hard Copy";
                    } elseif ($book->pivot->format === "1e_1h") {
                        $format = "EBook, Hard Copy";
                    }
                    $data['book_' . $book->id] = [
                        'name' => $book->name,
                        'image' => $book->getBookCover(),
                        'author' => $book->author->name,
                        'quantity' => $book->pivot->quantity,
                        'format' => $format,
                        'price' => number_format($book->price * $book->pivot->quantity, 2, '.', '')
                    ];
                }
            }
            if ($order->giftCards()->count() > 0) {
                foreach ($order->giftCards as $giftCard) {
                    $user = User::where('email', $giftCard->to)->first();
                    if ($user) {
                        $to = $user->username;
                    } else {
                        $to = $giftCard->to;
                    }
                    $data['gift_' . $giftCard->id] = [
                        'amount' => $giftCard->amount,
                        'image' => asset('img/giftCard.jpg'),
                        'quantity' => 1,
                        'to' => $to,
                        'price' => $giftCard->amount
                    ];
                }
            }
            return response()->json($data);
        }
    }

    public function updateStatus(Order $order, Request $request)
    {
        $order->status = $request->status;
        $order->save();
        return response()->json(['id' => $order->id, 'status' => $request->status]);
    }

    public function delete(Order $order)
    {
        $id = $order->id;
        if ($order->books()->count() > 0) {
            $order->books()->detach();
        }
        if ($order->giftCards()->count() > 0) {
            $giftCards = $order->giftCards;
            $order->giftCards()->detach();
            foreach ($giftCards as $giftCard) {
                $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));
                try {
                    $stripe->coupons->delete($giftCard->code);
                } catch (Exception $e) {
                }
                $giftCard->delete();
            }
        }
        $order->delete();
        return response()->json(['id' => $id]);
    }
}
