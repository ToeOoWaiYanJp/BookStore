@extends('User.Layout.master')

@section('content')
    <div class="container-fluid p-0 bg-secondary-subtle">
        <div class="container-lg my-5">
            <livewire:check-out>
        </div>
    </div>
@endsection

{{-- @section('script')
    <script>
        $(document).on('change','#payment',function() {
            $("#select").prop('disabled', true);
            $("#place").prop("disabled",false);
        })
    </script>
@endsection --}}