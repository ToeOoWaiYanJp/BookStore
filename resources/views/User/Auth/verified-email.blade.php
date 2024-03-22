<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    @include('User.Shared.header.head-link')

</head>

<body class="bg-dark-subtle">
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="shadow-sm bg-light p-5 text-center email-verify-container">
            <div class="email-verify-text-container">
                <i class="fa fa-check-circle ms-2 text-primary verify-check mb-4"></i>
                <h3 class="mb-4 email-verify-head">Your Email Has Been Verified</h3>
                <p class="text-muted email-verify-text">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                    Cupiditate, nesciunt.</p>
            </div>
        </div>
    </div>
</body>

<script src="{{ asset('node_modules/bootstrap/dist/js/bootstrap.bundle.js') }}"></script>
<script src="{{ asset('Package/index.js') }}"></script>

</html>
