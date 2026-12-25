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
                        <h4 class="card-title" style="color:white">Investor Updates</h4>
                        {{-- <button class="btn btn-light btn-sm">
                            <a href="{{ url('home') }}">
                                <span class="btn-start text-info">
                                    <i class="fa fa-angle-double-left color-info"></i>
                                </span>Back</a>

                        </button> --}}
                        <button class="btn btn-light btn-sm">
                            <a href="{{ url('candidate-master/section-list') }}">All Section</a>
                        </button>
                    </div>


                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ url('candidate-master/update-section-store') }}" method="POST"
                                enctype="multipart/form-data" class="mt-3">
                                @csrf

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Section</label>
                                    <div class="col-sm-6">
                                        <select name="section" class="form-control">
                                            <option value="">-section-</option>
                                            @foreach ($sections as $key => $section)
                                                <option value="{{ $section->id }}">{{ ucfirst($section->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#staticBackdrop">
                                            Add new Section
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Name/Title</label>
                                    <div class="col-sm-6">
                                        <input name="name" class="form-control" placeholder="Name" type="text">
                                    </div>
                                </div>


                                {{-- <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Parent</label>
                                    <div class="col-sm-6">
                                        <select name="parent_id" class="form-control">
                                            <option value="">Select</option>
                                        </select>
                                    </div>
                                </div> --}}


                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Sort Order</label>
                                    <div class="col-sm-6">
                                        <input name="sort_order" class="form-control" placeholder="Name" type="text">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Description</label>
                                    <div class="col-sm-6">
                                        <textarea name="description" class="form-control" type="text"></textarea>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Icon</label>
                                    <div class="col-sm-6">
                                        <input name="icon" class="form-control" placeholder="Icon" type="text">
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

    <form action="{{ url('candidate-master/add-section') }}" method="POST" enctype="multipart/form-data">@csrf
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius:10px !important;">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Section</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <lable>Name</lable>
                        <input name="name" class="form-control" type="text">

                        <center><button class="btn btn-primary mt-3">Submit</button>
                            <center>
                    </div>
                </div>
            </div>
        </div>
    </form>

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
                            $.each(data, function(key, value) {
                                $('#parent').append('<option value="' + value.id +
                                    '">' + value.title + '</option>');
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
