<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    @include('Admin.Shared.header.head-link')
</head>

<body>
    @include('Admin.Shared.header.header')

    @include('Admin.Shared.sidebar')

    @yield('content')

</body>

@include('Admin.Shared.foot-link')
@yield('script')
<script>
    @if (session()->has('unauthorized'))
        Toast.fire({
            icon: 'error',
            title: `{{ session()->get('unauthorized') }}`
        })
    @endif

    @if (session()->has('update'))
        Toast.fire({
            icon: 'success',
            title: `{{ session()->get('update') }} updated successfully!`
        })
    @endif

    @if (session()->has('create'))
        Toast.fire({
            icon: 'success',
            title: `{{ session()->get('create') }} created successfully!`
        })
    @endif

    @if (session()->has('delete'))
        Toast.fire({
            icon: 'success',
            title: `{{ session()->get('delete') }} deleted successfully!`
        })
    @endif
</script>

</html>
