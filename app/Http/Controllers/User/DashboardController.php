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
}
