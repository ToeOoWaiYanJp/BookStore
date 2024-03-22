<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::find(auth()->id());
        $notifications = $user->notifications()->limit(50)->latest()->get();
        if(empty($notifications)) {
            $notifications = [];
        }
        return view('User.Notifications.index',compact('notifications'));
    }

    public function getNotification(Request $request)
    {
        if($request->ajax()) {
            if(auth()->check()) {
                $user = User::find(auth()->id());
                $unseen = $user->notifications()->where('seen',false)->count();
                $seen = $user->notifications()->limit(4)->latest()->get();
                $data = [
                    'unseen' => $unseen,
                    'seen' => $seen,
                ];
                return response()->json($data);
            }
        }
    }
}
