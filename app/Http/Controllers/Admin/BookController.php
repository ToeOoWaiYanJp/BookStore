<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Image;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BookRequest;
use App\Models\Admin\Author;
use App\Models\Admin\Book;
use App\Models\Admin\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $books = Book::query();
            return DataTables::of($books)
            ->editColumn('image',function($e) {
                return "<img src='".$e->getBookCover()."' width='100px' height='120px'>";
            })
            ->editColumn('price',function($e) {
                return '$'.$e->price;
            })
            ->editColumn('published_at',function($e) {
                if(empty($e->published_at)) {
                    return "Not Published Yet";
                } else {
                    return $e->published_at->diffForHumans();
                }
            })
            ->addColumn('update',function($a) {
                return "<a href='".route('admin.book.edit',$a->id)."' class='text-primary'>Update</a>";
            })
            ->addColumn('delete',function($a) {
                return "<form action=".route('admin.book.destroy',$a->id)." method='POST'>".csrf_field()."".method_field('DELETE')."
                <input type='submit' class='bg-transparent border-0 text-danger text-decoration-underline' value='Delete'>
                </form>";
            })
            ->rawColumns(['image','update','delete'])
            ->make(true);
        }
        return view('Admin.Books.view');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authors = Author::all(['id','name']);
        $categories = Category::all(['id','name']);
        return view('Admin.Books.create',compact('authors','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookRequest $request):RedirectResponse
    {
        $validated = $request->validated();
        $validated['pdf'] = Image::makeImage('book/pdf',$request->pdf);
        $validated['image'] = Image::makeImage('book/cover',$request->image); 
        Book::create($validated);
        return redirect()->route('admin.book.index')->with('create','Book');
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
        $authors = Author::all(['id','name']);
        $categories = Category::all(['id','name']);
        return view('Admin.Books.edit',compact('authors','categories','book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        Image::deleteImage($book->image);
        Image::deleteImage($book->pdf);
        $book->delete();
        return redirect()->route('admin.book.index')->with('delete','Book');
    }
}
