<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login() {
        return view('Admin.Auth.login');
    }

    public function authenticate(Request $request):RedirectResponse {
        $validated = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        if(auth('admin')->attempt(['email' => $validated['email'], 'password' => $validated['password']])) {
            return redirect()->route('admin.index');
        } else {
            return redirect()->back();
        }
    }

    public function logout() {
        auth('admin')->logout();
        session()->invalidate();
        session()->regenerate();
        return redirect()->route('admin.login');
    }
}
