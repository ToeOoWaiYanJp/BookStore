@extends('Admin.Layout.master')

@section('content')
    <div class="container-fluid my-5">
        <div class="col-md-6 offset-md-3">
            <canvas id="chart"></canvas>
        </div>
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let ctx = document.getElementById('chart').getContext('2d');
            let userChart = new Chart(ctx, {
                type: 'polarArea',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: {!! json_encode($datasets) !!}
                }
            });
        });
    </script>
@endsection
