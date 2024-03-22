<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Image;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AuthorRequest;
use App\Models\Admin\Author;
use App\Models\Admin\Category;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AuthorController extends Controller
{

    public function __construct()
    {
        $this->middleware('role:edit', [
            'only' => [
                'update',
                'edit',
            ]
        ]);
        $this->middleware('role:full', [
            'only' => [
                'store',
                'destroy',
            ]
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $authors = Author::query();
            return DataTables::of($authors)
                ->editColumn('image', function ($e) {
                    return "<img src='" . $e->getAuthorImage() . "' width='70px' >";
                })
                ->addColumn('categories', function ($a) {
                    $categories = [];
                    foreach ($a->categories->pluck('name') as $name) {
                        $categories[] = $name;
                    }
                    return implode(', ', $categories);
                })
                ->addColumn('books', function ($a) {
                    $books = [];
                    foreach ($a->books->take(2)->pluck('name') as $name) {
                        $books[] = $name;
                    }
                    return implode(', ', $books);
                })
                ->addColumn('released', function ($a) {
                    return $a->books->count();
                })
                ->addColumn('update', function ($a) {
                    return "<a href='" . route('admin.author.edit', $a->id) . "' class='btn btn-warning author-table-text rounded-pill'>Update</a>";
                })
                ->addColumn('delete', function ($a) {
                    return "<form action=" . route('admin.author.destroy', $a->id) . " method='POST'>" . csrf_field() . "" . method_field('DELETE') . "
                <input type='submit' class='btn btn-outline-danger author-table-text rounded-pill' value='Delete'>
                </form>";
                })
                ->rawColumns(['image', 'update', 'delete'])
                ->make(true);
        }
        $categories = Category::all();
        return view('Admin.Authors.view', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AuthorRequest $request)
    {
        $this->authorize(['role:full']);
        $validated = $request->validated();
        $validated['image'] = Image::makeImage('Authors', $request->image);
        $author = Author::create($validated);
        foreach ($validated['categories'] as $id) {
            $author->categories()->attach($id);
        }
        return redirect()->back()->with('create', 'Author');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Author $author)
    {
        $this->authorize(['role:edit']);
        $categories = Category::all();
        return view('Admin.Authors.view', compact('categories', 'author'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AuthorRequest $request, Author $author)
    {
        $this->authorize(['role:edit']);
        $validated = $request->validated();
        $author->categories()->detach();
        if ($request->has('image')) {
            Image::deleteImage($author->image);
            $validated['image'] = Image::makeImage('Authors', $request->image);
        }
        foreach ($validated['categories'] as $id) {
            $author->categories()->attach($id);
        }
        $author->update($validated);
        return redirect()->route('admin.author.index')->with('update', 'Author');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        $this->authorize(['role:full']);
        $author->categories()->detach();
        Image::deleteImage($author->image);
        $books = $author->books;
        foreach ($books as $book) {
            $book->categories()->detach();
            $book->delete();
        }
        $author->delete();
        return redirect()->route('admin.author.index')->with('delete', 'Author');
    }
}
