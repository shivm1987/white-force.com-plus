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
                            <form action="{{ url('news-room/update-news_room', $new->id) }}" method="POST"
                                enctype="multipart/form-data" class="mt-3" id="newsForm">
                                @csrf

                                {{-- Success / Error --}}
                                @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Heading</label>
                                    <div class="col-sm-6">
                                        <input name="heading" class="form-control" placeholder="Heading" type="text"
                                            value="{{ old('heading', $new->heading) }}">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Sub Heading</label>
                                    <div class="col-sm-6">
                                        <input name="sub_heading" class="form-control" placeholder="Sub Heading"
                                            type="text" value="{{ old('sub_heading', $new->sub_heading) }}">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">News Link</label>
                                    <div class="col-sm-6">
                                        <input name="news_link" class="form-control" placeholder="News Link.."
                                            type="text" value="{{ old('news_link', $new->news_link) }}">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Type</label>
                                    <div class="col-sm-6">
                                        <select name="type" id="type" class="form-control">
                                            <option value="">Select Type</option>
                                            <option value="image" {{ $new->type === 'image' ? 'selected' : '' }}>Image
                                            </option>
                                            <option value="video/pm4" {{ $new->type === 'video/pm4' ? 'selected' : '' }}>
                                                Video/pm4</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Current Preview --}}
                                @if (!empty($new->news_image))
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Current File</label>
                                        <div class="col-sm-6">
                                            @if ($new->type === 'video/pm4')
                                                <video width="200" controls>
                                                    <source src="{{ asset('news_images_video/' . $new->news_image) }}">
                                                </video>
                                            @else
                                                <img src="{{ asset('news_images_video/' . $new->news_image) }}"
                                                    width="120" height="90"
                                                    style="object-fit:cover; border-radius:6px; border:1px solid #eee;"
                                                    onerror="this.style.display='none'">
                                            @endif
                                            <div class="text-muted small mt-1">{{ $new->news_image }}</div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Image Upload --}}
                                <div class="mb-3 row" id="imageDiv">
                                    <label class="col-sm-3 col-form-label">Replace Image</label>
                                    <div class="col-sm-6">
                                        <span class="text-muted small d-block mb-1">
                                            Recommended size: 323 × 465 px. Leave blank to keep current.
                                        </span>
                                        <input type="file" name="news_image" class="form-control" accept="image/*">
                                    </div>
                                </div>

                                {{-- Video Upload --}}
                                <div class="mb-3 row" id="videoDiv" style="display:none;">
                                    <label class="col-sm-3 col-form-label">Replace Video</label>
                                    <div class="col-sm-6">
                                        <input type="file" name="video" class="form-control" accept="video/*">
                                    </div>
                                </div>

                                {{-- Buttons --}}
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label"></label>
                                    <div class="col-sm-3 my-2">
                                        <button type="submit" class="btn btn-warning w-100">Update</button>
                                    </div>
                                    <div class="col-sm-3 my-2">
                                        <a href="{{ url('news-room/show-news_room') }}"
                                            class="btn btn-secondary w-100">Cancel</a>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>

                    <script>
                        // Image/Video toggle — type select ke basis pe
                        const typeSelect = document.getElementById('type');
                        const imageDiv = document.getElementById('imageDiv');
                        const videoDiv = document.getElementById('videoDiv');

                        function toggleFileField() {
                            if (typeSelect.value === 'video/pm4') {
                                imageDiv.style.display = 'none';
                                videoDiv.style.display = '';
                            } else {
                                imageDiv.style.display = '';
                                videoDiv.style.display = 'none';
                            }
                        }

                        typeSelect.addEventListener('change', toggleFileField);
                        toggleFileField(); // on page load — existing type ke hisaab se set karo
                    </script>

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
