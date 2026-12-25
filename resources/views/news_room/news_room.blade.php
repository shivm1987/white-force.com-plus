@extends('master.master')
@section('title', 'News Room')
@section('content')

    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">

                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">News Room</h4>
                        <button class="btn btn-light btn-sm">
                            <a href="{{ url('home') }}">
                                <span class="btn-start text-info">
                                    <i class="fa fa-angle-double-left color-info"></i>
                                </span>Back</a>
                        </button>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ url('news-room/store-news-room') }}" method="POST"
                                enctype="multipart/form-data" class="mt-3" id="newsForm">
                                @csrf
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Heading</label>
                                    <div class="col-sm-6">
                                        <input name="heading" class="form-control" placeholder="Heading" type="text"
                                            id="heading">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Sub Heading</label>
                                    <div class="col-sm-6">
                                        <input name="sub_heading" class="form-control" placeholder="Sub Heading"
                                            type="text" id="sub_heading">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">News Link</label>
                                    <div class="col-sm-6">
                                        <input name="news_link" class="form-control" placeholder="News Link.."
                                            type="text" id="news_link">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Type</label>
                                    <div class="col-sm-6">
                                        <select name="type" id="type" class="form-control">
                                            <option value="">Select Type</option>
                                            <option value="image" selected>Image</option>
                                            <option value="video/pm4">Video/pm4</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3 row" id="imageDiv">
                                    <label class="col-sm-3 col-form-label">File</label>
                                    <div class="col-sm-6">
                                        Please select an image of size 323 x 465 pixels only.
                                        <input type="file" name="news_image" class="form-control">
                                    </div>
                                </div>

                                <div class="mb-3 row" id="videoDiv" style="display:none;">
                                    <label class="col-sm-3 col-form-label">Upload Video</label>
                                    <div class="col-sm-6">
                                        <input type="file" name="video" class="form-control" accept="video/*">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label"></label>
                                    <div class="col-sm-6 my-2">
                                        <button type="submit" class="btn btn-primary  w-100"
                                            id="createTaskBtn">Create</button>
                                    </div>

                                    <div class="col-sm-6 my-2">
                                        <a href="{{ url('news-room/show-news_room') }}" class="btn btn-primary">Show
                                            Report</a>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function($) {

            // Toggle image/video div
            function toggleType() {
                var type = $('#type').val();
                if (type === 'image') {
                    $('#imageDiv').show();
                    $('#videoDiv').hide();
                } else {
                    $('#imageDiv').hide();
                    $('#videoDiv').show();
                }
            }
            toggleType();
            $('#type').on('change', function() {
                toggleType();
            });

            // Form validation
            $("#newsForm").validate({
                ignore: [],
                rules: {
                    heading: {
                        required: true
                    },
                    sub_heading: {
                        required: true
                    },
                    news_link: {
                        required: true
                    },
                    type: {
                        required: true
                    },
                    news_image: {
                        required: function() {
                            return $('#type').val() === 'image';
                        }
                    },
                    video: {
                        required: function() {
                            return $('#type').val() !== 'image';
                        }
                    }
                },
                messages: {
                    heading: '*Please Enter Heading Name',
                    sub_heading: '*Please Enter Sub Heading Name',
                    news_link: '*Please Enter News Link',
                    type: '*Please Select Type',
                    news_image: '*Please upload an image',
                    video: '*Please upload a video'
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element);
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });

        });
    </script>

@endsection
