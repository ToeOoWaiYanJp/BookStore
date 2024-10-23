<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ReviewRequest;
use App\Models\Admin\Book;
use App\Models\User\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();
        $review = Review::create($validated);
        $book = Book::find($validated['book_id']);
        $book->reviews()->attach($review->id);
        return redirect()->back()->with('create', 'Review');
    }

}
