<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if ($role === "edit") {
            if (auth('admin')->user()->role === "edit" || auth('admin')->user()->role === "full" || auth('admin')->user()->role === "root") {
                return $next($request);
            } else {
                if ($request->ajax()) {
                    return response()->json([
                        'error' => 'Unauthorized',
                        'message' => 'You are not authorized to perform this action.'
                    ], JsonResponse::HTTP_UNAUTHORIZED);
                } else {
                    return redirect()->back()->with('unauthorized', 'This action is unauthorized.');
                }
            }
        } elseif ($role === "full") {
            if (auth('admin')->user()->role === "full" || auth('admin')->user()->role === "root") {
                return $next($request);
            } else {
                if ($request->ajax()) {
                    dd("hello");
                    return response()->json([
                        'error' => 'Unauthorized',
                        'message' => 'You are not authorized to perform this action.'
                    ], JsonResponse::HTTP_UNAUTHORIZED);
                } else {
                    return redirect()->back()->with('unauthorized', 'This action is unauthorized.');
                }
            }
        } elseif ($role === "root") {
            if (auth('admin')->user()->role === "root") {
                return $next($request);
            } else {
                if ($request->ajax()) {
                    return response()->json([
                        'error' => 'Unauthorized',
                        'message' => 'You are not authorized to perform this action.'
                    ], JsonResponse::HTTP_UNAUTHORIZED);
                } else {
                    return redirect()->back()->with('unauthorized', 'This action is unauthorized.');
                }
            }
        } else {
            return $next($request);
        }

            // return $next($request);

    }
}
