<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    @include('Admin.Shared.header.head-link')
</head>

<body style="background-color: rgb(22,25,27);">
    <div class="vh-100 d-flex justify-content-md-center align-items-center px-3">
        <form action="{{ route('admin.authenticate') }}" method="POST" class="bg-dark admin-login-container text-light p-4 py-md-5 d-flex flex-column gap-4">
            @csrf
            <div>
                <h4 class="text-center text-secondary fw-bold">ADMIN LOGIN</h4>
            </div>
            <div class="d-flex flex-column gap-1">
                <label for="email" class="text-secondary">Email: </label>
                <input type="text" name="email" id="email" class="admin-input">
            </div>
            <div class="d-flex flex-column gap-1">
                <label for="password" class="text-secondary">Password: </label>
                <input type="password" name="password" id="password" class="admin-input">
            </div>
            <input type="submit" name="" id="" value="Login"
                class="btn btn-outline-info rounded-pill mt-4 mt-md-5 opacity-75">
        </form>
    </div>
</body>

@include('Admin.Shared.foot-link')

</html>
