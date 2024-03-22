<?php

namespace App\Http\Controllers\User;

use App\Facades\Image;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\ProfileEditRequest;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class ProfileController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show()
    {
        $user = User::find(auth()->id());
        $orders = $user->orders()->whereHas('books')->where('paid', true)->latest()->first();
        $recentlyPurchased = [];
        if ($orders) {
            $recentlyPurchased = $orders->books()->limit(5)->get();
        }
        $wishlists = $user->wishlists()->limit(5)->get();
        return view('User.Profile.show', compact('user', 'recentlyPurchased', 'wishlists'));
    }

    public function edit()
    {
        $user = User::find(auth()->id());
        return view('User.Profile.edit', compact('user'));
    }

    public function update(ProfileEditRequest $request): RedirectResponse
    {
        $user = User::find(auth()->id());
        $validated = $request->validated();
        $user->update($validated);
        return redirect()->route('user.profile.show', compact('user'));
    }

    public function updateImage(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'image' => 'image|mimes:png,jpg,jpeg'
        ]);
        if (!empty($user->image)) {
            Image::deleteImage($user->image);
            $image = Image::makeImage('User/Profile', $request->image);
        } else {
            $image = Image::makeImage('User/Profile', $request->image);
        }

        $user->update([
            'image' => $image
        ]);
        return redirect()->route('user.profile.show', compact('user'));
    }

    public function updatePassword(Request $request, User $user)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'confirmed|required'
        ]);
        if (Hash::check($request->old_password, $user->password)) {
            $user->update([
                'password' => $request->password
            ]);
            return redirect()->route('user.profile.show', compact('user'));
        } else {
            return redirect()->back();
        }
    }

    public function myBooks()
    {
        $user = User::find(auth()->id());
        $allBooks = [];
        $orders = $user->orders()->whereHas('books')->where('paid', true)->latest()->get();

        if ($orders) {
            foreach ($orders as $order) {
                $books = $order->books()->get();
                foreach ($books as $book) {
                    if (!isset($allBooks[$book->id])) {
                        $allBooks[$book->id] = $book;
                    } else {
                        if ($book->format === "1e_1h") {
                            $allBooks[$book->id]->pivot->format = $book->pivot->format;
                        } elseif ($allBooks[$book->id]->pivot->format !== $book->pivot->format) {
                            $allBooks[$book->id]->pivot->format = "1e_1h";
                        }
                    }
                }
            }

            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $perPage = 6;
            $currentPageItems = array_slice($allBooks, ($currentPage - 1) * $perPage, $perPage);
            $paginatedBooks = new LengthAwarePaginator($currentPageItems, count($allBooks), $perPage);
            $paginatedBooks->withPath('/myBooks'); // Change '/my-books' to the appropriate route
            $paginatedBooks->appends(request()->query());
        } else {
            $paginatedBooks = [];
        }

        return view('User.myBooks.index', ['books' => $paginatedBooks]);
    }

    public function getOrders(Request $request)
    {
        if ($request->ajax()) {
            $query = Order::where('email', auth()->user()->email);

            if ($request->filter === "completed") {
                $query->where('status', true);
            }
            if ($request->filter === "pending") {
                $query->where('status', false);
            }

            $orders = $query->get();

            return DataTables::of($orders)
                ->editColumn('payment', function ($e) {
                    $message = $e->payment === "card" ? "Card" : "Cash on delivery";
                    return $message;
                })
                ->editColumn('paid', function ($e) {
                    $message = $e->paid ? "Paid" : "Unpaid";
                    return $message;
                })
                ->editColumn('status', function ($e) {
                    $message = $e->status ? "Completed" : "Pending";
                    return $message;
                })
                ->addColumn('detail', function ($a) {
                    $button = "<button class='btn btn-danger' id='getOrderDetails' order_id='" . $a->id . "' data-bs-toggle='modal' data-bs-target='#detailPopup'>Check details</button>";
                    return $button;
                })
                ->rawColumns(['detail'])
                ->make(true);
        }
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
                    $user = User::where('email',$giftCard->to)->first();
                    if($user) {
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
}
