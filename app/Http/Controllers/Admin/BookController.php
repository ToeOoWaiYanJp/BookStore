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
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        // Middleware only applied to these methods
        $this->middleware('role:edit', [
            'only' => [
                'update',
                'edit',
                'getCategories',
                'viewPDF'
            ]
        ]);
        $this->middleware('role:full', [
            'only' => [
                'create',
                'store',
                'destroy',
            ]
        ]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $books = Book::query();
            return DataTables::of($books)
                ->editColumn('image', function ($e) {
                    return "<img src='" . $e->getBookCover() . "' width='100px' height='120px'>";
                })
                ->editColumn('price', function ($e) {
                    return '$' . $e->price;
                })
                ->editColumn('published_at', function ($e) {
                    if (empty($e->published_at)) {
                        return "Not Published Yet";
                    } else {
                        return $e->published_at;
                    }
                })
                ->addColumn('update', function ($a) {
                    return "<a href='" . route('admin.book.edit', $a->id) . "' class='text-primary'>Update</a>";
                })
                ->addColumn('delete', function ($a) {
                    return "<form action=" . route('admin.book.destroy', $a->id) . " method='POST'>" . csrf_field() . "" . method_field('DELETE') . "
                <input type='submit' class='bg-transparent border-0 text-danger text-decoration-underline' value='Delete'>
                </form>";
                })
                ->rawColumns(['image', 'update', 'delete'])
                ->make(true);
        }
        return view('Admin.Books.view');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize(['role:full']);
        $authors = Author::all(['id', 'name']);
        $first_author = $authors->first();
        return view('Admin.Books.create', compact('authors', 'first_author'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookRequest $request): RedirectResponse
    {
        $this->authorize(['role:full']);
        $validated = $request->validated();
        $validated['pdf'] = Image::makeImage('book/pdf', $request->pdf);
        $validated['image'] = Image::makeImage('book/cover', $request->image);
        if (!empty($validated['promotion'])) {
            $validated['promotion'] = true;
        } else {
            $validated['promotion'] = false;
            $validated['discount'] = 0;
        }
        $book = Book::create($validated);
        foreach ($validated['categories'] as $id) {
            $book->categories()->attach($id);
        }
        return redirect()->route('admin.book.index')->with('create', 'Book');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $this->authorize(['role:edit']);
        $authors = Author::all(['id', 'name']);
        $categories = $book->author->categories;
        return view('Admin.Books.edit', compact('authors', 'categories', 'book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BookRequest $request, Book $book)
    {
        $this->authorize(['role:full']);
        $validated = $request->validated();
        if ($request->hasFile('pdf')) {
            $validated['pdf'] = Image::makeImage('book/pdf', $request->pdf);
            Image::deleteImage($book->pdf);
        }
        if ($request->hasFile('image')) {
            $validated['image'] = Image::makeImage('book/cover', $request->image);
            Image::deleteImage($book->image);
        }
        if (!empty($validated['promotion'])) {
            $validated['promotion'] = true;
        } else {
            $validated['promotion'] = false;
            $validated['discount'] = 0;
        }
        $book->update($validated);
        $book->categories()->detach();
        foreach ($validated['categories'] as $id) {
            $book->categories()->attach($id);
        }
        return redirect()->route('admin.book.index')->with('update', 'Book');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $this->authorize(['role:full']);
        $book->categories()->detach();
        Image::deleteImage($book->image);
        Image::deleteImage($book->pdf);
        $book->delete();
        return redirect()->route('admin.book.index')->with('delete', 'Book');
    }

    public function viewPDF(Book $book)
    {
        if (Storage::disk('public')->exists($book->pdf)) {
            return response()->file($book->getPDF());
        } else {
            abort(404, "PDF File is deleted or not found. Please upload a new PDF file.");
        }
    }

    public function getCategories(Request $request)
    {
        $this->authorize(['role:edit']);
        $author = Author::where('id', $request->id)->first();
        $categories = $author->categories->all();
        return response()->json(['categories' => $categories]);
    }
}
