<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Author;
use App\Models\Admin\Book;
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
        return view('User.Authors.view', compact('author','bestSellers'));
    }
}
