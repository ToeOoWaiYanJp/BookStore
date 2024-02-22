<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Image;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubadminRequest;
use App\Models\Admin\Admin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SubadminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $subadmins = Admin::query()->where('role', '!=', 'root');
            return DataTables::of($subadmins)
                ->editColumn('role',function($e) {
                    return $e->role . " access";
                })
                ->editColumn('last_active_at', function ($e) {
                    $lastActive = Carbon::parse($e->last_active_at);
                    $currentDateTime = Carbon::now();
                    $timeDifference = $lastActive->diffInMinutes($currentDateTime);
                    if ($timeDifference < 5) {
                        return "Active now";
                    } else {
                        return $lastActive->diffForHumans();
                    }
                })
                ->addColumn('action', function ($a) {
                    return "<form action='" . route('admin.subadmin.destroy', $a->id) . "' method='POST'>" . csrf_field() . method_field("DELETE") . "<input type='submit' class='btn btn-danger' value='Delete'></form";
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('Admin.Subadmins.view');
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
    public function store(SubadminRequest $request)
    {
        $validated = $request->validated();
        Admin::create($validated);
        return redirect()->back()->with('create', 'Subadmin');
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SubadminRequest $request, Admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        if (!empty($admin->image)) {
            Image::deleteImage($admin->image);
        }
        $admin->delete();
        return redirect()->route('admin.subadmin.index')->with('delete', 'Subadmin');
    }
}
