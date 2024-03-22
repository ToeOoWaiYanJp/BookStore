<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\RegisterRequest;
use App\Mail\EmailVerification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    public function login()
    {
        return view('User.Auth.login');
    }

    public function register()
    {
        return view('User.Auth.register');
    }

    public function create(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        if ($user = User::create($validated)) {
            if (auth()->login($user)) {
                return redirect('/');
            } else {
                return redirect()->route('user.register')->with('pop_up_error', 'Server Side Error: Attempt to login failed. Please login in the login page.');
            }
        } else {
            return redirect()->route('user.register')->with('pop_up_error', 'Server Side Error: Account cannot be registered.');
        }
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);
        if (auth()->attempt(['email' => $validated['email'], 'password' => $validated['password']], $request->remember)) {
            return redirect()->route('user.index');
        } else {
            return redirect()->back();
        }
    }

    public function logout(): RedirectResponse
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerate();
        return redirect()->route('user.index');
    }

    public function verifyEmailIndex()
    {
        if (!empty(auth()->user()->email_verified_at)) {
            return redirect()->route('user.index');
        }
        if (!auth()->check()) {
            return redirect()->back();
        }
        return view('User.Auth.verify-email');
    }

    public function verifyEmail(User $user, Request $request)
    {
        if ($request->hasValidSignature()) {
            $user->email_verified_at = now();
            $user->save();
            return redirect()->route('user.email.verified');
        } else {
            abort(419);
        }
    }

    public function generateURL()
    {
        $url = URL::temporarySignedRoute('user.email.verify', now()->addMinutes(1), [
            'user' => auth()->id()
        ]);
        Mail::to(auth()->user()->email)->send(new EmailVerification($url));
    }

    public function verifiedEmail()
    {
        return view('User.Auth.verified-email');
    }
}
