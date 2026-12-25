@extends('master.master')
@section('title', 'Bulk Message')
@section('content')
    <style>
        /* ==== Page Action Bar ==== */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .action-bar h5 {
            margin: 0;
            font-weight: 600;
        }

        /* ==== Card Wrapper ==== */
        .table-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        /* ==== Table Styling ==== */
        .table {
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(135deg, #f8f9fa, #eef1f5);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table thead th {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            color: #444;
            border-bottom: 1px solid #dee2e6;
        }

        .table tbody tr {
            transition: all 0.2s ease-in-out;
        }

        .table tbody tr:hover {
            background: #f6faff;
            transform: scale(1.002);
        }

        /* ==== Checkbox Style ==== */
        .custom-check {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        /* ==== Name Style ==== */
        .name-text {
            font-weight: 600;
            color: #2c3e50;
        }

        /* ==== Mobile Badge ==== */
        .mobile-badge {
            background: #e8f4ff;
            color: #0d6efd;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        /* ==== Date Style ==== */
        .date-text {
            font-size: 13px;
            color: #777;
        }

        /* ==== Button Style ==== */
        .btn-send {
            background: linear-gradient(135deg, #28a745, #1e9b60);
            border: none;
            color: #fff;
            padding: 8px 18px;
            font-weight: 600;
            border-radius: 6px;
        }

        .btn-send:hover {
            background: linear-gradient(135deg, #1e9b60, #28a745);
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">


            <div class="col-md-12">
                <div class="card-body">
                    <form action="{{ url('search-position-wise') }}" method="post">@csrf
                        <input type="hidden" name="position_name" value="{{ $position }}">
                        <div class="row">
                            <div class="col-sm-6">
                                <select class="form-control" name="position_name" required>
                                    <option value="" disabled selected>Select Position</option>
                                    <option value="Inside sales">Inside sales</option>
                                    <option value="BDA">BDA</option>
                                    <option value="Counselor">Counselor</option>
                                </select>
                            </div>

                            <div class="col-sm-3">
                                <button type="submit" class="btn btn-send">search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{--  <div class="row">
                <div class="col-md-12">
                    <h2 class="mb-4">Candidates for Position: {{ $candidates->total() }}</h2>
                    <a href="{{ url('show-report-wati') }}" class="btn btn-primary">Report</a>
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ url('candidate-for-message') }}" method="get">
                                @csrf
                                <input type="hidden" name="position_name" value="{{ $position }}">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <td>Check All</td>
                                                <th><input type="checkbox" id="selectAll"></th>
                                                <th>Candidate Name</th>
                                                <th>Mobile</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($candidates as $i => $candidate)
                                                <tr>
                                                    <td>{{ $candidates->firstItem() + $i }}</td>
                                                    <td><input type="checkbox" class="custom-check" name="candidate_ids[]"
                                                            value="{{ $candidate->id }}"></td>
                                                    <td class="name-text">{{ $candidate->name }}</td>
                                                    <td><span class="mobile-badge">{{ $candidate->mobile }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-12"><button type="submit" class="btn btn-send mt-3">Send
                                        Message</button></div>

                            </form>
                            <div class="mt-3">
                                {{ $candidates->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>  --}}

        </div>

    </div>
@endsection
@section('scripts')
    <script>
        document.addEventListener('change', function(e) {
            if (e.target.id === 'selectAll') {
                document.querySelectorAll('.custom-check').forEach(cb => {
                    cb.checked = e.target.checked;
                });
            }
        });
    </script>
