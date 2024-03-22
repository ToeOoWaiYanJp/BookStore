<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:edit', [
            'only' => [
                'edit',
                'update',
            ]
        ]);
        $this->middleware('role:full', [
            'only' => [
                'destroy',
                'store',
            ]
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $categories = Category::query();
            return DataTables::of($categories)
                ->editColumn('name', function ($e) {
                    return $e->name;
                })
                ->addColumn('update', function ($a) {
                    return "<a href='" . route('admin.category.edit', $a->id) . "' class='btn btn-warning author-table-text rounded-pill'>Update</a>";
                })
                ->addColumn('delete', function ($a) {
                    return "<form action=" . route('admin.category.destroy', $a->id) . " method='POST'>" . csrf_field() . "" . method_field('DELETE') . "
            <input type='submit' class='btn btn-outline-danger author-table-text rounded-pill' value='Delete'>
            </form>";
                })
                ->rawColumns(['update', 'delete'])
                ->make(true);
        }
        return view('Admin.Categories.view');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize(['role:full']);
        $validated = $request->validate(['name' => 'required|unique:categories,name']);
        Category::create($validated);
        return redirect()->route('admin.category.index')->with('create', 'Category');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $this->authorize(['role:edit']);
        return view('Admin.Categories.view', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $this->authorize(['role:edit']);
        $validated = $request->validate(['name' => "required|unique:categories,name,$category->name,name"]);
        $category->update($validated);
        return redirect()->route('admin.category.index')->with('update', 'Category');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $this->authorize(['role:full']);
        $category->delete();
        return redirect()->route('admin.category.index')->with('delete', 'Category');
    }
}
