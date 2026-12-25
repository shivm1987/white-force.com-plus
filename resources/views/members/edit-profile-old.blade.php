@extends('master.master')
@section('title', 'Candidate Dashboard')
@section('content')
<style>
    .hidden {
        display: none;
    }
</style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">Manage Team</h4>
                        <button class="btn btn-light btn-sm"><a href="{{ url('home') }}"><span class="btn-start text-info"><i
                                        class="fa fa-angle-double-left color-info"></i>
                                </span>Back</a></button>
                    </div>
                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ url('candidate-master/update-profile', $director->id) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                                @csrf

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Enter Name</label>
                                    <div class="col-sm-6">
                                        <input name="name" class="form-control" value="{{ $director->name }}" type="text">
                                        <input type="hidden" value="{{ $director->sno }}" name="order_no">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Designation</label>
                                    <div class="col-sm-6">
                                        <input name="role" class="form-control" value="{{ $director->designation }}" type="text">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Select Category</label>
                                    <div class="col-sm-6">

                                    <select name="category" id="category" class="form-control" onchange="selectCategory()">
                                        <option value="">Select Type</option>
                                        <option value="director" {{ $director->role == 'director' ? 'selected' : '' }}>Director</option>
                                        <option value="key-person" {{ $director->role == 'key-person' ? 'selected' : '' }}>Key Person</option>
                                        <option value="managers" {{ $director->role == 'managers' ? 'selected' : '' }}>Managers</option>
                                        <option value="it-team" {{ $director->role == 'it-team' ? 'selected' : '' }}>IT Team</option>
                                        <option value="core-team" {{ $director->role == 'core-team' ? 'selected' : '' }}>Core Team</option>
                                    </select>


                                        <div id="responseDisplay"></div>

                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Content</label>
                                    <div class="col-sm-6">
                                        <textarea  class="form-control tinymce-editor" placeholder="Content" name="content">{{ $director->content }}</textarea>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Image</label>
                                    <div class="col-sm-6">
                                        @include('cropper.cropper')
                                    </div>
                                </div>


                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label"></label>
                                    <div class="col-sm-6 my-2">
                                        <button type="submit" class="btn btn-primary  w-100">Update</button>
                                    </div>
                                </div>
                                <input type="hidden" name="page" value="{{ $page }}">
                                <img src="{{ url('member_images', $director->image)}}" alt="image" height="60">
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        function selectCategory() {
            var selectedOption = document.getElementById("category").selectedOptions[0];
            var selectedValue = selectedOption.value;

            $.ajax({
                url: '/get-response',
                type: 'GET',
                data: { category: selectedValue },
                success: function(response) {
                    var displayDiv = document.getElementById("responseDisplay");

                    // Clear previous content
                    displayDiv.innerHTML = "";

                    if (response.sno !== null) {
                        // Display the fetched data
                        var itemDiv = document.createElement("div");
                        itemDiv.innerHTML = "S.No: " + response.sno + "&nbsp;&nbsp;&nbsp;&nbsp;Name: " + response.name;
                        displayDiv.appendChild(itemDiv);
                    } else {
                        // Handle case where no data is found
                        displayDiv.innerHTML = "No data found for the selected category.";
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error: ", status, error);
                    var displayDiv = document.getElementById("responseDisplay");
                    displayDiv.innerHTML = "Error fetching data. Please try again later.";
                }
            });
        }
    </script>


@endsection
