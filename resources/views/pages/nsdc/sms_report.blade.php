@extends('master.master')
@section('title', 'Nsdc sms report')
@section('content')

    <div class="content-body">
        <div class="container-fluid">
            <div class="card col-12" style="border-radius: 15px !important;">
                <div class="card-body d-flex justify-content-between align-items-center"
                    style="border-radius: 25px !important;">
                    <div class="col-3">
                        <h4>NSDC Sms Report</h4>
                    </div>
                    <div class="col-6">
                        <form action="" method="get">
                            <div class="row">
                                <div class="col-4">
                                    <label for="from_date"></label>
                                    <input type="text" name="from_date" id="myInput" class="form-control"
                                        placeholder="Search...">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-3 " style="display: flex;justify-content: flex-end;"><span
                            class="btn custom-btn btn-success" id="totalCountDiv">
                            <h3>Total:{{ $reports->total() }}</h3>
                        </span>&nbsp;

                    </div>
                </div>
            </div>

            <div id="results" class="card" style="padding: 12px; 16px; border-radius: 15px !important;">
                <table class="table table-bordered table-striped" style="min-width: 845px" role="grid">
                    <thead style="overflow: auto;">
                        <tr>
                            <th>
                                <h6>S.No.</h6>
                            </th>

                            <th>
                                <h6>Name</h6>
                            </th>

                            <th>
                                <h6>Message Response</h6>
                            </th>

                            <th>
                                <h6>Date</h6>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="myTable">
                        @foreach ($reports as $key => $report)
                            <tr>

                                <td>
                                    <h6>{{ $key + 1 }}.</h6>
                                </td>

                                <td>
                                    <h6>{{ $report['name'] }}</h6>
                                </td>

                                @php
                                    $response = json_decode($report['message_response'], true);
                                @endphp
                                
                                <td>
                                    @if (!empty($response['result']) && $response['result'] == true)
                                        <h6 style="color: green;">Sent</h6>
                                    @else
                                        <h6 style="color: red;">Failed</h6>
                                    @endif
                                </td>

                                <td class="text-black font-w600">
                                    {{ $report->created_at->format('j M Y, h:i A') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $reports->links() }}
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $("#myInput").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#myTable tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>

@endsection
