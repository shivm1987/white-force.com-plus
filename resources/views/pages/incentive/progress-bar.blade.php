@extends('master.master')
@section('title', 'Client List')
@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <div class="content-body">
        <div class="container-fluid">
            <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
                <div class="col-xl-12 col-lg-12">
                    <div class="row">
                        <form name="search" method="post" action="{{ url('search-progress') }}">
                            @csrf
                            <div class="card col-10 offset-1">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div class="col-2">
                                        <h4>Users List </h4>
                                    </div>
                                    <div class="col-2">
                                        <div class="input-group">
                                            <select class="default-select form-control wide" name="user_id" id="user_id">
                                                <option selected value="0">All</option>
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->id }}"
                                                        {{ $user_id == $user->id ? 'selected' : '' }}>
                                                        {{ ucfirst($user->name) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="input-group">
                                            <select class="default-select form-control wide" name="month" id="month">
                                                <option value="0">All</option>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}"
                                                        {{ $i == $month ? 'selected' : '' }}>
                                                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <button type="submit" class="btn btn-primary"
                                            style="margin-left:62px;">Search</button>
                                    </div>
                                    <div class="col-1">
                                        <a href="{{ url('search-progress') }}" class="btn btn-primary">Reset</a>
                                    </div>
                                    <div class="col-2">
                                        <a href="{{ url('incentive-create') }}" class="btn btn-primary">Add New</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>


                    <div class="col-xl-10 col-xxl-10 col-sm-10 offset-1">
                        <div class="card me-auto" id="list">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card-body">
                                        <canvas id="myChart" style="width:100%; max-width:600px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <script>
        let dataPoints = @json($dataPoints);
        let labels = ['Assigned Target', 'Achieved Business'];
        let data = [
            dataPoints['Assigned Target'],
            dataPoints['Achieved Business']
        ];
        let colors = ['gray', 'lightblue'];

        for (let key in dataPoints) {
            if (key !== 'Assigned Target' && key !== 'Achieved Business') {
                labels.push(key);
                data.push(dataPoints[key].amount);
                colors.push(dataPoints[key].color);
            }
        }

        const ctx = document.getElementById('myChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Performance',
                    data: data,
                    backgroundColor: colors,
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

@endsection
