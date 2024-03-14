<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Book;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bestSellers = Book::where('status','best')->whereNotNull('published_at')->limit(6)->get(); 
        $promotions = Book::where('promotion',true)->whereNotNull('published_at')->limit(6)->get();
        $upcomings = Book::where('status','upcoming')->whereNull('published_at')->limit(6)->get();
        $news = Book::where('status','new')->whereNotNull('published_at')->limit(6)->get();
        return view('User.index',compact('bestSellers','promotions','upcomings','news'));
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
    public function store(Request $request)
    {
        //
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
    public function update(Request $request, Book $book)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //
    }
}
