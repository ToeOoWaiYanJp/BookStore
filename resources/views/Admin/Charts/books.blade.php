@extends('Admin.Layout.master')

@section('content')
    <div class="container-fluid my-5">
        <form class="col-md-8 offset-md-2 d-flex my-4 column-gap-4" action="{{route('admin.books-sold.chart')}}" method="GET">
            <select name="authorFilter" class="form-select">
                <option value="" {{!empty(request()->get('authorFilter') ? "" : "selected")}}>All</option>
                @foreach ($authors as $author)
                    <option value="{{ $author['id'] }}" {{!empty(request()->get('authorFilter')) && request()->get('authorFilter') == $author['id'] ? 'selected' : ''}}>{{ $author['name'] }}</option>
                @endforeach
            </select>
            <input type="submit" value="Filter" class="btn btn-primary">
        </form>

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
                type: 'line',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: {!! json_encode($datasets) !!}
                }
            });
        });
    </script>
@endsection
