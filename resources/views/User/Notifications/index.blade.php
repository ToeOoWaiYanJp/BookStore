@extends('User.Layout.master')

@section('content')
    <div class="min-vh-100 container-fluid-lg p-0">

        <livewire:notification :notifications="$notifications" />

    </div>
@endsection
