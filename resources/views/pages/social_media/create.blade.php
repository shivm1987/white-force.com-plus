@extends('master.master')
@section('title', 'Create Post')
@section('content')



    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">Post to Social Handles</h4>
                        <button class="btn btn-light btn-sm"><a href="{{ url('home') }}"><span class="btn-start text-info"><i
                                        class="fa fa-angle-double-left color-info"></i>
                                </span>Back</a></button>
                    </div>
                    <div class="card-body">
                        <div class="basic-form">
                            {{-- Create Form --}}
                            @if (!isset($post))
                                <form id="userForm" action="{{ route('social.store') }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Name</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="name" class="form-control"
                                                placeholder="Enter Name of HR" value="{{ old('name') }}">
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Email</label>
                                        <div class="col-sm-6">
                                            <input type="email" name="email" class="form-control"
                                                placeholder="Enter Email Id of HR" value="{{ old('email') }}">
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Mobile Number</label>
                                        <div class="col-sm-6">
                                            <input type="number" name="contact" class="form-control"
                                                placeholder="Enter Mobile Number of Contact Person"
                                                value="{{ old('contact') }}">
                                            @error('contact')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Title</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="title" class="form-control"
                                                placeholder="Enter Title of the post" value="{{ old('title') }}">
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Caption</label>
                                        <div class="col-sm-6">
                                            <textarea type="text" name="caption" class="form-control"
                                                placeholder="Enter the full description of the Job Post...">{{ old('caption') }}</textarea>
                                            @error('caption')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter HashTags</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="hashtags" class="form-control"
                                                placeholder="Enter the hashtags for the Job Post..."
                                                value="{{ old('hashtags') }}" />
                                            @error('hashtags')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Select Company</label>
                                        <div class="col-sm-6">
                                            <select type="text" name="company" class="form-control"
                                                placeholder="Enter the company for the Job Post...">
                                                <option value="whiteforce">White Force</option>
                                                <option value="happiest">Happiest Resume</option>
                                                <option value="homes">Rajpal Homes</option>
                                                <option value="petro">Rajpal Petroleum</option>
                                            </select>
                                            @error('company')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Upload Image</label>
                                        <div class="col-sm-6">
                                            <input type="file" name="image" class="form-control"
                                                accept="image/jpeg, image/png" placeholder="Upload Image..."
                                                id="uploadImage" />

                                            @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <div class="col-12">
                                            <p class="text-muted text-center"><b>OR</b></p>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Link to Image</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="img_link" class="form-control"
                                                placeholder="Enter the public link of image to be uploaded"
                                                id="img_link">
                                            <img class="socialImage"
                                                style="display:none;width: calc(100% - 40px); height:auto; margin: 20px;border:1px solid #cecece;border-radius:12px"
                                                alt="">
                                            @error('img_link')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label"></label>
                                        <div class="col-sm-6 my-2">
                                            <button type="submit" class="btn btn-primary  w-100">Save to List</button>
                                        </div>
                                    </div>
                                </form>
                            @endif

                            {{-- Update Form --}}
                            @if (isset($post))
                                <form id="userForm" action="{{ route('social.update') }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" value="{{ $post->id }}" name="id">
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Name</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="name" class="form-control"
                                                placeholder="Enter Name of HR" value="{{ $post->name }}">
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Email</label>
                                        <div class="col-sm-6">
                                            <input type="email" name="email" class="form-control"
                                                placeholder="Enter Email Id of HR" value="{{ $post->email }}">
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Mobile Number</label>
                                        <div class="col-sm-6">
                                            <input type="number" name="contact" class="form-control"
                                                placeholder="Enter Mobile Number of Contact Person"
                                                value="{{ $post->contact }}">
                                            @error('contact')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Title</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="title" class="form-control"
                                                placeholder="Enter Title of the post" value="{{ $post->title }}">
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Caption</label>
                                        <div class="col-sm-6">
                                            <textarea type="text" name="caption" class="form-control"
                                                placeholder="Enter the full description of the Job Post...">{{ $post->caption }}</textarea>
                                            @error('caption')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Upload Image</label>
                                        <div class="col-sm-6">
                                            <input type="file" name="image" class="form-control"
                                                accept="image/jpeg, image/png" placeholder="Upload Image..."
                                                id="uploadImage" />

                                            @error('caption')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <div class="col-12">
                                            <p class="text-muted text-center"><b>OR</b></p>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Enter Link to Image</label>
                                        <div class="col-sm-6">
                                            <input type="text" name="img_link" class="form-control"
                                                placeholder="Enter the public link of image to be uploaded"
                                                value="{{ $post->img_link }}">
                                            <img class="socialImage"
                                                style="width: calc(100% - 40px); height:auto; margin: 20px;border:1px solid #cecece;border-radius:12px"
                                                src="{{ $post->img_link }}" data-src="{{ $post->img_link }}"
                                                alt="">
                                            @error('img_link')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label"></label>
                                        <div class="col-sm-6 my-2">
                                            <button type="submit" class="btn btn-primary  w-100">Update Post</button>
                                        </div>
                                    </div>
                                </form>
                            @endif

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.slim.min.js"></script>
    <script src="{{ url('assets') }}/vendor/jquery-validation/jquery.validate.min.js"></script>
    @if (isset($post))
        <script>
            const editPage = true
        </script>
    @else
        <script>
            const editPage = false
        </script>
    @endif
    <script>
        $(document).ready(function($) {

            $("#userForm").validate({
                rules: {
                    title: 'required',
                    caption: 'required',
                    contact: 'required',
                    img_link: function(element) {
                        return ($('#img_link').is(':empty') && $('#uploadImage').is(':empty'));
                    },
                    image: function(element) {
                        return ($('#uploadImage').is(':empty') && $('#img_link').is(':empty'));
                    },
                },
                messages: {
                    title: '*Please Enter Title of the post.',
                    caption: '*Please Enter Caption for the post.',
                    img_link: '*Please Enter Link for the image (public)',
                    image: '*Please Upload Image',
                },
                errorPlacement: function(error, element) {
                    error.insertBefore(element);
                },
                submitHandler: function(form) {
                    form.submit();
                }

            });
        });

        const imageInput = document.querySelector('input[name="img_link"]');
        const imagePreview = document.querySelector('.socialImage');
        const submitButton = document.querySelector('button[type="submit"]');
        const uploadImage = document.querySelector('#uploadImage')




        imageInput.src !== "" && setTimeout(function() {
            checkImageRatio()
        }, 500);
        !editPage && imageInput.src === "" && (imagePreview.style.display = "none", imagePreview.removeAttribute('src'));
        editPage && (imagePreview.style.display = "block");

        imageInput.onkeyup = () => {
            if (imageInput.value.trim().replace(/[\s]/g, "") !== "") {
                imagePreview.src = imageInput.value;
                imagePreview.style.display = "block";

                uploadImage.setAttribute('disabled', true);
                uploadImage.value = "";
                checkImageRatio();
            } else {
                uploadImage.removeAttribute('disabled');
                imagePreview.style.display = "none";
                imagePreview.removeAttribute('src');
            }
        };
        uploadImage.addEventListener('change', function(event) {

            const fileInput = event.target;

            if (fileInput.files && fileInput.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                    imageInput.value = "";

                    setTimeout(() => {
                        imageInput.setAttribute('disabled', true)
                        checkImageRatio();
                    }, 500)
                };

                reader.readAsDataURL(fileInput.files[0]);
            }
        });

        function checkImageRatio() {
            submitButton.setAttribute('disabled', 'true');
            const max = Math.max(imagePreview.offsetWidth, imagePreview.offsetHeight);
            const min = Math.min(imagePreview.offsetWidth, imagePreview.offsetHeight);
            const ratio = min / max

            if (ratio >= 0.8) {
                submitButton.removeAttribute('disabled');
            } else errorMsg("Image must be almost square.");
        }
    </script>
@endsection
