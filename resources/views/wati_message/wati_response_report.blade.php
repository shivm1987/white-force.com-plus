@extends('Master.master')
@section('title', 'Bulk Message Report')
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

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif


            <div class="row">
                <div class="col-md-12">
                    <h2 class="mb-4">Candidates for Position: {{ $candidates->total() }}</h2>
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ url('candidate-for-message') }}" method="post">
                                @csrf
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <td>S.No.</td>
                                                <th>Candidate Name</th>
                                                <th>Mobile</th>
                                                <th>Response</th>
                                                <th>Create Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($candidates as $i => $candidate)
                                                <tr>
                                                    <td>{{ $candidates->firstItem() + $i }}</td>
                                                    <td>{{ $candidate->name ?? 'name' }}</td>
                                                    <td class="name-text">{{ $candidate->contact ?? '1234567890' }}</td>
                                                    <td>
                                                        @php $response = json_decode($candidate->response); @endphp

                                                        @if ($response && $response->result == true)
                                                            <span class="badge bg-success">Sent</span>
                                                        @else
                                                            <span class="badge bg-danger">Failed</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $candidate->created_at }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-12"><a href="{{ url('position-wise-sent') }}"
                                        class="btn btn-send mt-3">back</a></div>

                                {{ $candidates->links() }}
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
