<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    public function login() {
        return view('User.Auth.login');
    }

    public function register() {
        return view('User.Auth.register');
    }

    public function create(RegisterRequest $request):RedirectResponse {
        $validated = $request->validated();
        if($user = User::create($validated)) {
            if(auth()->login($user)) {
                return redirect('/');
            }
            else {
                return redirect()->route('user.register')->with('pop_up_error','Server Side Error: Attempt to login failed. Please login in the login page.');
            }
        }
        else {
            return redirect()->route('user.register')->with('pop_up_error','Server Side Error: Account cannot be registered.');
        }
    }

    public function authenticate(Request $request):RedirectResponse {
        $validated = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);
        if(auth()->attempt(['email' => $validated['email'], 'password' => $validated['password']],$request->remember)) {
            return redirect()->route('user.index');
        } else {
            return redirect()->back();
        }
    }

    public function logout():RedirectResponse {
        auth()->logout();
        session()->invalidate();
        session()->regenerate();
        return redirect()->route('user.index');
    }
}
