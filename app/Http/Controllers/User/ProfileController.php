<?php

namespace App\Http\Controllers\User;

use App\Facades\Image;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\ProfileEditRequest;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $orders = $user->orders()->whereHas('books')->latest()->first();
        $recentlyPurchased = [];
        if ($orders) {
            $recentlyPurchased = $orders->books()->limit(5)->get();
        }
        $wishlists = $user->wishlists()->limit(5)->get();
        return view('User.Profile.show', compact('user', 'recentlyPurchased', 'wishlists'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('User.Profile.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProfileEditRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $user->update($validated);
        return redirect()->route('user.profile.show', compact('user'));
    }

    public function updateImage(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'image' => 'image|mimes:png,jpg,jpeg'
        ]);
        if (!empty($user->image)) {
            Image::deleteImage($user->image);
            $image = Image::makeImage('User/Profile', $request->image);
        } else {
            $image = Image::makeImage('User/Profile', $request->image);
        }

        $user->update([
            'image' => $image
        ]);
        return redirect()->route('user.profile.show', compact('user'));
    }

    public function updatePassword(Request $request, User $user)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'confirmed|required'
        ]);
        if (Hash::check($request->old_password, $user->password)) {
            $user->update([
                'password' => $request->password
            ]);
            return redirect()->route('user.profile.show', compact('user'));
        } else {
            return redirect()->back();
        }
    }

    public function myBooks()
    {
        $user = User::find(auth()->id());
        $allBooks = [];
        $orders = $user->orders()->whereHas('books')->latest()->get();

        if ($orders) {
            foreach ($orders as $order) {
                $books = $order->books()->get();
                foreach ($books as $book) {
                    $allBooks[] = $book;
                }
            }

            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $perPage = 6;
            $currentPageItems = array_slice($allBooks, ($currentPage - 1) * $perPage, $perPage);
            $paginatedBooks = new LengthAwarePaginator($currentPageItems, count($allBooks), $perPage);

            $paginatedBooks->appends(request()->query());
        } else {
            $paginatedBooks = [];
        }

        return view('User.myBooks.index', ['books' => $paginatedBooks]);
    }
}
