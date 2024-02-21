<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class updateOnlineStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->check()) {
            $user = User::where('id', auth()->id())->first();
            if($user->banned) {
                abort(403,"Your account has been banned");
            }
            $user->last_active_at = now();
            $user->save();
        }
        return $next($request);
    }
}
