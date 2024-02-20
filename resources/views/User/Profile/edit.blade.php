@extends('User.Layout.master')

@section('title', 'Edit Profile')

@section('content')
    <div class="container-lg py-4">
        <div class="row px-3 py-4">
            <div class="col-md-5 mb-4">
                <div class="d-flex flex-column bg-dark-subtle rounded px-3 py-5 align-items-center gap-3 shadow">
                    <img src="{{ $user->getImage() }}" alt="" class="edit-profile-img shadow">
                    <form method="POST" action="{{ route('user.profile.image', auth()->id()) }}" enctype="multipart/form-data"
                        class="d-flex gap-3">
                        @csrf
                        @method('PATCH')
                        <input name="image" type="file" class="form-control">
                        <input type="submit" value="Upload" class="btn btn-primary shadow-sm">
                    </form>
                </div>
            </div>
            <div class="col-md-7">
                <div class="px-4 px-sm-5 py-3 bg-dark-subtle rounded mb-4 shadow">
                    <h4 class="py-3">Personal Information</h4>
                    <form action="{{ route('user.profile.update', $user->id) }}" method="POST"
                        class="d-flex flex-column gap-4">
                        @method('PATCH')
                        @csrf
                        <input name="username" type="text" value="{{ $user->username }}" placeholder="Username.."
                            class="form-control">
                        @error('username')
                            <p>{{ $message }}</p>
                        @enderror
                        <input name="first_name" type="text" value="{{ $user->first_name }}" placeholder="Firstname.."
                            class="form-control">
                        @error('first_name')
                            <p>{{ $message }}</p>
                        @enderror
                        <input name="last_name" type="text" value="{{ $user->last_name }}" placeholder="Lastname.."
                            class="form-control">
                        @error('last_name')
                            <p>{{ $message }}</p>
                        @enderror
                        <input name="email" type="text" value="{{ $user->email }}" placeholder="Email.."
                            class="form-control" disabled>
                        <input name="phone" type="text" value="{{ $user->phone }}" placeholder="Phone Number.."
                            class="form-control">
                        @error('phone')
                            <p>{{ $message }}</p>
                        @enderror
                        <div class="text-end mt-2">
                            <input type="submit" value="Save Changes" class="btn btn-primary">
                        </div>
                    </form>
                </div>
                <div class="px-4 px-sm-5 py-3 bg-dark-subtle rounded shadow">
                    <h4 class="py-3">Change Password</h4>
                    <form action="{{ route('user.profile.password', auth()->id()) }}" method="POST"
                        class="d-flex flex-column gap-4">
                        @csrf
                        @method('PATCH')
                        <input name="old_password" type="password" placeholder="Current Password" class="form-control">
                        @error('old_password')
                            <p>{{ $message }}</p>
                        @enderror
                        <input name="password" type="password" placeholder="New Password" class="form-control">
                        @error('password')
                            <p>{{ $message }}</p>
                        @enderror
                        <input name="password_confirmation" type="password" placeholder="Confirm Password"
                            class="form-control">
                        <div class="text-end mt-2">
                            <input type="submit" value="Change Password" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
