<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::query();
            return DataTables::of($users)
                ->editColumn('name', function ($e) {
                    return $e->first_name . " " . $e->last_name;
                })
                ->editColumn('last_active_at', function ($e) {
                    $lastActive = Carbon::parse($e->last_active_at);
                    $currentDateTime = Carbon::now();
                    $timeDifference = $lastActive->diffInMinutes($currentDateTime);
                    if($timeDifference < 5) {
                        return "Active now";
                    } else {
                        return $lastActive->diffForHumans();
                    }
                })
                ->addColumn('action', function ($a) {
                    $value = $a->banned ? "Unban" : "Ban";
                    $button = $a->banned ? "btn-success" : "btn-danger";
                    return "<form action='" . route('admin.user.ban', $a->id) . "' method='POST'>" . csrf_field() . method_field("PATCH") . "<input type='submit' class='btn " . $button . "' value='" . $value . " Account'></form";
                })
                ->rawColumns(['image', 'action'])
                ->make(true);
        }
        return view('Admin.User.view');
    }

    public function Ban(User $user)
    {
        $user->banned = !$user->banned;
        $user->save();
        return redirect()->route('admin.user.index')->with('success', 'User Banned');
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
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
