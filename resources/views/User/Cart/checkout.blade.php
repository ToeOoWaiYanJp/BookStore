@extends('User.Layout.master')

@section('content')
    <div class="container-fluid p-0 bg-secondary-subtle">
        <div class="container-lg my-5">
            <livewire:check-out>
        </div>
    </div>

    <div id="loadingScreen"
        class="fs-2 vh-100 d-none align-items-center justify-content-center position-fixed top-0 end-0 bottom-0 start-0 bg-light z-100">
        <div class="border border-secondary border-2 p-3 p-md-4 rounded-pill">
            <div class="loading-container d-flex gap-3 my-2 my-md-4 mx-3 mx-md-5">
                <span>L</span>
                <span>O</span>
                <span>A</span>
                <span>D</span>
                <span>I</span>
                <span>N</span>
                <span>G</span>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $(document).on("click", ".triggerLoading", function() {
                $("#loadingScreen").removeClass('d-none');
                $("#loadingScreen").addClass('d-flex');
            });
        });
    </script>
@endsection
