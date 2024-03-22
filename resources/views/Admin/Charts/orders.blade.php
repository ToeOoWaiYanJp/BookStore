@extends('Admin.Layout.master')

@section('content')
    <div class="container-fluid my-5">
        <div class="col-md-8 offset-md-2">
            <canvas id="chart"></canvas>
        </div>
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let ctx = document.getElementById('chart').getContext('2d');
            let userChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: {!! json_encode($datasets) !!}
                }
            });
        });
    </script>
@endsection
