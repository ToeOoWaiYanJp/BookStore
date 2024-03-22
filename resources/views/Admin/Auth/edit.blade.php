@extends('Admin.Layout.master')

@section('content')
    <div class="container-lg my-5">
        <div class="row justify-content-center gap-4 gap-md-0">
            <div class="col-md-5">
                <div class="bg-dark-subtle shadow-sm rounded-2 py-4 px-3 px-md-5 d-flex flex-column gap-3 text-center">
                    <img src="{{ asset('img/admin.png') }}"
                        class="mx-auto rounded-circle border border-3 border-secondary-subtle" width="50%" alt="">
                    <div class="position-relative">
                        @if (Carbon\Carbon::parse($admin->last_active_at)->unix() < Carbon\Carbon::now()->subMinutes(5)->unix())
                            <span class="fs-2">{{ $admin->username }}</span><small
                                class="text-danger fw-bold position-absolute">inactive</small>
                        @else
                            <span class="fs-2">{{ $admin->username }}</span><small
                                class="text-success fw-bold position-absolute">active</small>
                        @endif
                    </div>
                    <div class="bg-secondary text-light rounded-bottom-pill py-1 mb-2">
                        {{ $admin->role }} admin
                    </div>
                    <div class="text-muted">
                        <strong>Email : </strong>{{ $admin->email }}
                    </div>
                    <div class="text-muted">
                        <strong>Last Active : </strong>
                        @if (Carbon\Carbon::parse($admin->last_active_at)->unix() > Carbon\Carbon::now()->subMinutes(5)->unix())
                            Active Now
                        @else
                            {{ Carbon\Carbon::parse($admin->last_active_at)->diffForHumans() }}
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="d-flex flex-column flex-wrap">
                    <div class="bg-dark-subtle shadow-sm rounded-2 py-4 px-3 px-md-5">
                        <h5 class="mb-4 text-center fw-bold text-muted">Change Your Password</h5>
                        <p class="text-center text-secondary my-4">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Maiores quia voluptatum facilis vel cum
                            obcaecati distinctio cumque id recusandae natus.
                        </p>
                        <form action="{{ route('admin.subadmin.update', auth('admin')->id()) }}" method="POST"
                            class="d-flex flex-column gap-3">
                            @csrf
                            @method('PATCH')
                            <input class="form-control" placeholder="Current Password" type="password"
                                name="current_password" id="">
                            @error('current_password')
                                <p class="mb-0 text-danger">{{ $message }}</p>
                            @enderror
                            <input class="form-control" placeholder="New Password" type="password" name="password"
                                id="">
                            @error('password')
                                <p class="mb-0 text-danger">{{ $message }}</p>
                            @enderror
                            <input class="form-control" placeholder="Confirm Password" type="password"
                                name="password_confirmation" id="">
                            <input type="submit" class="bg-warning p-2 border-0 rounded my-3 opacity-75 fw-bold shadow-sm"
                                value="Change Password">
                        </form>
                    </div>

                    <div class="bg-dark-subtle shadow-sm rounded-2 py-4 px-3 px-md-5 my-5">
                        <h5 class="mb-4 text-center fw-bold text-muted">Change Your Email</h5>
                        <p class="text-center text-secondary my-4">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Maiores quia voluptatum facilis vel cum
                            obcaecati distinctio cumque id recusandae natus.
                        </p>
                        <form action="{{ route('admin.subadmin.update.email', auth('admin')->id()) }}" method="POST"
                            class="d-flex flex-column gap-3">
                            @csrf
                            @method('PATCH')
                            <input class="form-control" placeholder="New Email" type="text" name="email"
                                id="">
                            @error('email')
                                <p class="mb-0 text-danger">{{ $message }}</p>
                            @enderror
                            <input class="form-control" placeholder="Confirm Email" type="text" name="email_confirmation"
                                id="">
                            @error('email_confirmation')
                                <p class="mb-0 text-danger">{{ $message }}</p>
                            @enderror
                            <input type="submit" class="bg-warning p-2 border-0 rounded my-3 opacity-75 fw-bold shadow-sm"
                                value="Change Email">
                        </form>
                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection
