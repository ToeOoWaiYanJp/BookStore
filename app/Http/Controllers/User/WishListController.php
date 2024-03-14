<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class WishListController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $user = User::find(auth()->id());
            $books = $user->wishlists;
            return DataTables::of($books)
                ->addIndexColumn()
                ->editColumn('image', function ($e) {
                    return "<img src='" . $e->getBookCover() . "' alt='' class='wishlist-img border border-dark-subtle'>";
                })
                ->addColumn('addToCart', function ($a) {
                    if (empty($a->published_at)) {
                        return "<span class='text-warning'>Book is Not Yet Published.</span>";
                    }
                    if (!$a->avaliable()) {
                        return "<span class='text-danger'>Book is out of Stock.</span>";
                    } else {
                        return "<button id='setBookID' book_id='".$a->id."' class='btn book-btn border-0' data-bs-toggle='modal' data-bs-target='#chooseModal'><i
                        class='fa-solid fa-cart-shopping fs-5'></i></button>";
                    }
                })
                ->addColumn('removeFromWishlist', function ($a) {
                    return "<button book_id='".$a->id."' id='removeWishList' class='btn btn-outline-danger opacity-75 fw-bold'>Remove</button>";
                })
                ->rawColumns(['image', 'removeFromWishlist','addToCart'])
                ->make(true);
        }
        $user = User::find(auth()->id());
        $books = $user->wishlists()->paginate(2);
        return view('User.WishList.index',compact('books'));
    }

    public function toggleWishList(Book $book)
    {
        $user = User::find(auth()->id());
        $added = $user->wishlists->where('id', $book->id)->first();
        if (!empty($added)) {
            $user->wishlists()->detach($book->id);
            return response()->json("removed from");
        } else {
            $user->wishlists()->attach($book->id);
            return response()->json("added to");
        }
    }

    public function remove(Book $book)
    {
        $user = User::find(auth()->id());
        $user->wishlists()->detach($book->id);
        return response()->json($book->id);
    }
}
