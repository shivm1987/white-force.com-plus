@extends('partner_master.master')
@section('title', 'Calling Sheet')
@section('content')


    <style>
        .deznav .metismenu {
            padding-top: 25px;
            padding-bottom: 15px;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
                <div class="card col-12">
                    <div class="card-header d-sm-flex d-block">
                        <div class="col-3">
                            <h4 class="card-title mb-2">Calling Sheet Upload:</h4>

                        </div>

                        <div class="col-6 ">
                            <div class="row">
                                <div class="col-8">
                                    <div class="form-file">
                                        <form action="{{ url('importExcel') }}" style="display:inline;" method="post"
                                            enctype="multipart/form-data" id="excelForm">
                                            @csrf
                                            <input type="file" class="form-file-input form-control" name="file"
                                                id="sheet" required>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <button type="submit" class="btn btn-info">+ Import Sheet</button>
                                </div>
                                </form>
                            </div>
                        </div>

                        <a href="{!! url('assets/Sample_sheet.xlsx') !!}" class="btn btn-success me-3" download><i
                                class="las la-download scale3 me-2"></i>Download Sample Sheet</a>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
