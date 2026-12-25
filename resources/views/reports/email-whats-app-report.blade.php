@extends('master.master')
@section('title', 'Email Whatsapp Report')
@section('content')
<style>
    :root {
        --brand: #E8673A;
        --brand-light: #F5EDE8;
        --brand-dark: #C4522A;
    }

    .tbl-wrap {
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #E8D5CC;
        background: #fff;
    }

    .tbl-header {
        padding: 16px 20px 12px;
        border-bottom: 1.5px solid #E8D5CC;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .tbl-header-title {
        font-size: 15px;
        font-weight: 600;
    }

    .tbl-header-badge {
        font-size: 11px;
        background: var(--brand-light);
        color: var(--brand-dark);
        padding: 2px 10px;
        border-radius: 20px;
        font-weight: 500;
    }

    .email-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .email-table thead tr {
        background: var(--brand);
    }

    .email-table thead th {
        color: #fff;
        font-weight: 500;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 11px 16px;
        text-align: left;
    }

    .email-table tbody tr {
        border-bottom: 1px solid #E8D5CC;
        transition: background 0.15s;
    }

    .email-table tbody tr:last-child {
        border-bottom: none;
    }

    .email-table tbody tr:hover {
        background: #FDF3EE;
    }

    .email-table tbody td {
        padding: 11px 16px;
        vertical-align: middle;
    }

    .sr {
        color: #888;
        font-size: 12.5px;
    }

    .email-cell {
        color: #555;
        font-size: 13px;
    }

    .position-pill {
        background: var(--brand-light);
        color: var(--brand-dark);
        border-radius: 20px;
        padding: 3px 10px;
        font-size: 12px;
        font-weight: 500;
    }

    .password-cell {
        font-family: monospace;
        color: #888;
        background: #F5F5F3;
        border-radius: 6px;
        padding: 3px 8px;
    }

    .count-link {
        background: var(--brand);
        color: #fff;
        border-radius: 20px;
        padding: 4px 14px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
    }

    .count-link:hover {
        background: var(--brand-dark);
        color: #fff;
    }

    .empty-row td {
        text-align: center;
        padding: 32px;
        color: #E24B4A;
    }
</style>
    <style>
        th {
            text-align: center;
            padding: 10px;
            font-size: 15px !important;
            color: black;
        }

        td {
            text-align: center;
            font-weight: 500 !important;
            font-size: 14px !important;
            color: black;
        }

        table.table tr {
            border-top: 1px solid #cfcfcf !important;
            border-bottom: 1px solid #cfcfcf !important;
        }

        table.table tr>td,
        table.table tr>th {
            border: 1px solid #cfcfcf !important;
        }

        .table-container {
            position: relative;

        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            position: sticky;
            top: 0;
            background-color: white;
            z-index: 1;
        }

        .table-scroll {
            max-height: 400px;
            overflow-y: scroll;
            border-top: 1px solid #ccc;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card alljobPortals">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color: #fff;">Related Candidate Mail / WhatsApp Report</h4>
                    </div>
                    <div class="card-body">
                        <div class="row col-md-12">
                            <div class="col-md-2">
                                <label for="parent">Select Parent</label>
                                <select name="parent" id="parent" class="form-control" required
                                    onchange="getChildrens(this.value)">
                                    <option value="">Select</option>
                                    @foreach ($allParents as $role => $users)
                                        @if (count($users))
                                            <optgroup label="{{ $role }}">
                                                @foreach ($users as $id => $user)
                                                    <option value="{{ $id }}">{{ $user }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="">Select User</label>
                                <select name="team" id="team" class="form-control">

                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="from_date">Select From Date</label>
                                <input type="date" name="from_date" id="from_date" value="" class="form-control"
                                    required>
                            </div>
                            <div class="col-md-2">
                                <label for="to_date">Select To Date</label>
                                <input type="date" name="to_date" id="to_date" value="" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label for="type">Type</label>
                                <select class="form-control" name="type" id="type">
                                    <option value="">-select-</option>
                                    <option value="0" selected>Email</option>
                                    <option value="1">WhatsApp</option>
                                </select>
                            </div>


                            <div class="col-md-2" style="padding-top:5px">
                                <label for=""></label>
                                <button class="btn btn-info col-md-12" onclick="getReport()">Get Report</button>
                            </div>

                            <div class="col-md-2" style="padding-top:5px">
                                <label for=""></label>
                                <a href="{{ url('reports/email-whatsapp-report') }}"
                                    class="btn btn-info col-md-12">Reset</a>
                            </div>
                        </div>
                        <hr>
                        {{--  <div class="table-responsive table-scroll">
                            <table  class="table table-bordered table-hover"
                                style="min-width: 845px" role="grid">
                                <thead>
                                    <tr role="row">
                                        <th><strong>S. No</strong></th>
                                        <th><strong>Recruiter Name</strong></th>
                                        <th><strong>Email</strong></th>
                                        <th><strong>Position Name</strong></th>
                                        <th><strong>App Password</strong></th>
                                        <th><strong>Total Count</strong></th>

                                    </tr>
                                </thead>
                            </table>


                        </div>  --}}
                        <div id="summary-cards-wrapper" style="display: none; gap: 16px; margin-bottom: 20px;">
                            <div style="background: #F5EDE8; border-radius: 10px; padding: 12px 20px; flex: 1; text-align: center; border: 1px solid #E8D5CC;">
                                <div id="total-sent-label" style="font-size: 11px; color: #C4522A; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600;">
                                    Total Sent
                                </div>
                                <div id="total-mails-sent" style="font-size: 24px; font-weight: 700; color: #E8673A; margin-top: 4px;">
                                    0
                                </div>
                            </div>
                            <div style="background: #EAF3DE; border-radius: 10px; padding: 12px 20px; flex: 1; text-align: center; border: 1px solid #C4DCA0;">
                                <div id="total-reverts-label" style="font-size: 11px; color: #3B6D11; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600;">
                                    Total Reverts
                                </div>
                                <div id="total-mail-reverts" style="font-size: 24px; font-weight: 700; color: #639922; margin-top: 4px;">
                                    0
                                </div>
                            </div>
                        </div>

                        <div class="tbl-wrap">
                            <div class="tbl-header">
                                <i class="bi bi-arrow-right"></i>
                                <span class="tbl-header-title">Outbound Activity</span>
                                {{--  <span class="tbl-header-badge">{{ $emails->count() }} records</span>  --}}
                            </div>
                        
                            <table class="email-table" id="interview_pannel_report_table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Recruiter Name</th>
                                        <th>Recruiter Email</th>
                                        <th>Position</th>
                                        <th>Channel</th>
                                        <th>App Password</th>
                                        <th>Total Count</th>
                                        <th>Reverts</th>
                                        <th>Send Date</th>
                                    </tr>
                                </thead>
                              
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="myModal4"></div>
    <script>
        function getChildrens(id) {
            $.ajax({
                url: "{{ url('getChildrenRollWiseWithParent') }}" + '/' + id,
                success: function(reponse) {
                    $('#team').html(reponse);
                }
            })
        }
        function getReport() {
            let parent = $("#parent").val();
            if (!parent) {
                errorMsg("Please select parent");
                return false;
            }
            $.ajax({
                type: 'POST',
                url: "{{ url('reports/email-whatsapp-report-data') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    parent: $("#parent").val(),
                    team: $("#team").val(),
                    from_date: $("#from_date").val(),
                    to_date: $("#to_date").val(),
                    type: $("#type").val(),
                },
                success: function(response) {
                    $('#interview_pannel_report_table tbody').remove();
                    $('#interview_pannel_report_table tfoot').remove();
                    $('#interview_pannel_report_table').append(response);

                    let totalSent = $('#hidden-total-sent').val() || 0;
                    let totalRevert = $('#hidden-total-revert').val() || 0;
                    $('#total-mails-sent').text(totalSent);
                    $('#total-mail-reverts').text(totalRevert);
                    $('#summary-cards-wrapper').css('display', 'flex');

                    let typeVal = $("#type").val();
                    if (typeVal === '1') {
                        $('#total-sent-label').text('Total WhatsApp Sent');
                        $('#total-reverts-label').text('Total WhatsApp Reverts');
                    } else if (typeVal === '0') {
                        $('#total-sent-label').text('Total Mails Sent');
                        $('#total-reverts-label').text('Total Mail Reverts');
                    } else {
                        $('#total-sent-label').text('Total Sent');
                        $('#total-reverts-label').text('Total Reverts');
                    }
                }
            })
        }
    </script>

@endsection
