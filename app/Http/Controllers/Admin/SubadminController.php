<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Image;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubadminRequest;
use App\Models\Admin\Admin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
                ->editColumn('role', function ($e) {
                    return $e->role . " access";
                })
                ->editColumn('last_active_at', function ($e) {
                    if (!empty($e->last_active_at)) {
                        $lastActive = Carbon::parse($e->last_active_at);
                        $currentDateTime = Carbon::now();
                        $timeDifference = $lastActive->diffInMinutes($currentDateTime);
                        if ($timeDifference < 5) {
                            return "Active now";
                        } else {
                            return $lastActive->diffForHumans();
                        }
                    } else {
                        return "Not Yet Active";
                    }
                })
                ->addColumn('update',function($a) {
                    return "<a href='".route('admin.subadmin.edit-subadmin',$a->id)."' class='btn btn-primary'>Update</a>";
                })
                ->addColumn('delete', function ($a) {
                    $delete = "<form action='" . route('admin.subadmin.destroy', $a->id) . "' method='POST'>" . csrf_field() . method_field("DELETE") . "<input type='submit' class='btn btn-warning opacity-75' value='Remove'></form";
                    // return "<div class='d-flex align-items-center justify-content-between'>".$delete.$ban."</div>";
                    return $delete;
                })
                ->addColumn('ban',function($a) {
                    $ban_class = $a->banned ? "btn-success" : "btn-danger";
                    $ban_value = $a->banned ? "Unban Account" : "Ban Account";
                    $ban = "<form action='".route('admin.subadmin.ban',$a->id)."' method='POST'>". csrf_field() ."<input type='submit' class='btn ".$ban_class."' value='".$ban_value."'></form>";
                    return $ban;
                })
                ->rawColumns(['update','delete','ban'])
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
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        return view('Admin.Auth.edit',compact('admin'));
    }

    public function editSubadmin(Admin $admin)
    {
        $editing = true;
        return view('Admin.Subadmins.view',compact('editing','admin'));
    }

    public function updateSubadmin(Admin $admin,Request $request)
    {
        $request->validate([
            'username' => 'required',
            'role' => 'required',
        ]);
        $admin->username = $request->username;
        $admin->role = $request->role;
        $admin->save();
        return redirect()->route('admin.subadmin.index')->with('update','Sub-Admin');
    }

    public function updateEmail(Request $request, Admin $admin)
    {
        $request->validate([
            'email' => 'confirmed|required|email|unique:admins,email'
        ]);
        $admin = Admin::find(auth('admin')->id());
        $admin->email = $request->email;
        $admin->save();
        return redirect()->route('admin.subadmin.edit', auth('admin')->id())->with('update', 'Email');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:8'
        ]);
        $correct = Hash::check($request->current_password, auth('admin')->user()->password);
        if ($correct) {
            $admin = Admin::find(auth('admin')->id());
            $admin->password = Hash::make($request->password);
            $admin->save();
            return redirect()->route('admin.subadmin.edit', auth('admin')->id())->with('update', 'Password');
        } else {
            return redirect()->route('admin.subadmin.edit', auth('admin')->id())->withErrors(['current_password' => 'Password entered is incorrect']);
        }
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

    public function ban(Admin $admin) 
    {
        $admin->banned = !$admin->banned;
        $admin->save();
        return redirect()->route('admin.subadmin.index')->with('ban','Admin');
    }
}
