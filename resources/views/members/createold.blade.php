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
                            <form action="{{ url('candidate-master/store-profile') }}" method="POST"
                                enctype="multipart/form-data" class="mt-3">
                                @csrf
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Enter Name</label>
                                    <div class="col-sm-6">
                                        <input name="name" class="form-control" placeholder="Name" type="text">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Designation</label>
                                    <div class="col-sm-6">
                                        <input name="designation" class="form-control" placeholder="Designation" type="text">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Select Category</label>
                                    <div class="col-sm-6">

                                        <select name="category" id="category" class="form-control" onchange="selectCategory()">
                                            <option value="">Select Type</option>
                                            <option value="director">Director</option>
                                            <option value="key-person">key Person</option>
                                            <option value="managers">Managers</option>
                                            <option value="it-team">IT Team</option>
                                            <option value="core-team">CoreTeam</option>
                                        </select>
                                        <div id="responseDisplay"></div>

                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Content</label>
                                    <div class="col-sm-6">
                                        <textarea name="content" class="form-control" type="text"></textarea>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">File</label>
                                    <div class="col-sm-6">
                                        <!-- <input name="image" class="form-control" type="file"> -->
                                        @include('cropper.cropper')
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
