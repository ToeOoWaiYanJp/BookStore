<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Admin\Admin as Subadmin;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth('admin')->check()) {
            $admin = Subadmin::where('id',auth('admin')->id())->first();
            $admin->last_active_at = now();
            $admin->save();
            return $next($request);
        } else {
            return redirect()->route('admin.login');
        }
    }
}
