@extends('master.master')
@section('title', 'Candidate Dashboard')
@section('content')
    <style>
        .hidden {
            display: none;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">Financial Report</h4>
                        <button class="btn btn-light btn-sm">
                            <a href="{{ url('home') }}">
                                <span class="btn-start text-info">
                                    <i class="fa fa-angle-double-left color-info"></i>
                                </span>Back</a>
                        </button>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ url('candidate-master/store-investment') }}" method="POST"
                                enctype="multipart/form-data" class="mt-3">
                                @csrf
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Enter Title</label>
                                    <div class="col-sm-6">
                                        <input name="title" class="form-control" placeholder="Title" type="text">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Select Section</label>

                                    <div class="col-sm-6">
                                        <select name="section" id="section" class="form-control">
                                            <option value="">Select Type</option>
                                            <option value="financial-report">Financial-Report</option>
                                            <option value="corporate">Corporate-Report</option>
                                            <option value="certificate">Certificate</option>
                                        </select>
                                    </div>

                                    <div class="col-sm-3" id="imageInsert" style="display: none;">
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label>Logo:</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input class="form-control" type="file" id="imageUpload" name="logo"
                                                    accept="image/*">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-3" id="heading" style="display: none;">
                                        <div class="row">
                                            <div class="col-sm-3 mt-2">
                                                <label>Icon:</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input name="icon" class="form-control" placeholder="Insert icon code"
                                                    type="text">
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                {{-- <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Sub Section</label>
                                    <div class="col-sm-6">
                                        <select name="sub_section" id="sub_section" class="form-control">
                                            <option value="">Select</option>
                                            <option value="drhp">DRHP</option>
                                            <option value="policies">Policies</option>
                                            <option value="committees">Committees</option>
                                        </select>
                                    </div>
                                </div> --}}

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Web Site</label>
                                    <div class="col-sm-6">
                                        <select name="website" id="website" class="form-control">
                                            <option value="">Select Type</option>
                                            <option value="happy-square">Happy Square</option>
                                            <option value="white-force">Whiteforce</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Parent</label>
                                    <div class="col-sm-6">
                                        <select name="parent" id="parent" class="form-control">

                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">File</label>
                                    <div class="col-sm-6">
                                        <input name="file" class="form-control" type="file">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Description</label>
                                    <div class="col-sm-6">
                                        <textarea name="description" class="form-control" type="text"></textarea>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label"></label>
                                    <div class="col-sm-6 my-2">
                                        <button type="submit" class="btn btn-primary  w-100">Create</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.getElementById('section').addEventListener('change', function() {
            const imageInsertDiv = document.getElementById('imageInsert');
            if (this.value === 'certificate') {
                imageInsertDiv.style.display = 'block';
            } else {
                imageInsertDiv.style.display = 'none';
            }
        });


        document.getElementById('section').addEventListener('change', function() {
            const imageInsertDiv = document.getElementById('heading');
            if (this.value === 'corporate-announcment') {
                imageInsertDiv.style.display = 'block';
            } else {
                imageInsertDiv.style.display = 'none';
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#website, #section').on('change', function() {
                var website = $('#website').val();
                var section = $('#section').val();

                if (website && section) {
                    $.ajax({
                        url: '{{ route('get-parents') }}',
                        type: 'GET',
                        data: {
                            website: website,
                            section: section
                        },
                        success: function(data) {
                            $('#parent').empty();
                            $('#parent').append(
                                '<option value="">Select Parent</option>'
                            ); // Add a blank option
                            // $.each(data, function(key, value) {
                            //     $('#parent').append('<option value="' + value.id +
                            //         '">' + value.title + '</option>');
                            // });
                            $.each(data, function(key, value) {
                                let parentName = value.parent_name ? '&nbsp;&nbsp;(' +
                                    value.parent_name + ')' : '';
                                $('#parent').append(
                                    '<option value="' + value.id + '">' + value
                                    .title + parentName + '</option>'
                                );
                            });
                        }
                    });
                } else {
                    $('#parent').empty();
                    $('#parent').append(
                        '<option value="">Select Parent</option>'); // Add a blank option if no data
                }
            });
        });
    </script>


@endsection
