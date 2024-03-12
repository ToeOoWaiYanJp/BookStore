<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    @include('User.Shared.header.head-link')
</head>

<body id="top">
    <!-- header start -->
    @include('User.Shared.header.header')
    <!-- header end -->

    @yield('content')

    <!-- footer section start  -->
    @include('User.Shared.footer.footer')
    <!-- footer section end  -->
</body>
@include('User.Shared.footer.foot-link')
@yield('script')
<script>
    @if (session()->has('error'))
        Toast.fire({
            icon: 'error',
            title: `{{session()->get('error')}}`
        })
    @endif

    @if (session()->has('success'))
        Toast.fire({
            icon: 'success',
            title: `{{session()->get('success')}}`
        })
    @endif
</script>

</html>
