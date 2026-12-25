@extends('master.master')
@section('title', 'Candidate Dashboard')

@section('content')
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header bg-secondary" style="background-color: #eb8153 !important;">
                        <h4 class="card-title" style="color:white;">Team List</h4>
                        <button class="btn btn-light btn-sm">
                            <a href="{{ url('home') }}"><span class="btn-start text-info">
                                    <i class="fa fa-angle-double-left color-info"></i>
                                </span>Back</a>
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card o-hidden mb-4">
                                <div class="card-body col-xl-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <select name="category" id="category" class="form-control"
                                                onchange="selectCategory()">
                                                <option value="">All</option>
                                                <option value="Director">Director</option>
                                                <option value="Senior Manager">Senior Manager</option>
                                                <option value="Manager">Manager</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="myInput" onkeyup="myFunction()"
                                                placeholder="Search for names.." class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ url('candidate-master/change-together') }}" method="POST"
                                enctype="multipart/form-data">@csrf
                                <div id="searchResults">
                                    @include('director-profile.searchResult')
                                </div>
                                <div style="margin-top: 25px; float:right !important;">{{ $directors->links() }}</div>
                                <center><button type="submit" class="btn btn-primary">Change Order</button></center>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function selectCategory() {
            $.ajax({
                type: 'POST',
                url: "{{ url('search-category') }}", // Assuming 'search-category' is the correct route name
                data: {
                    category: $('#category').val(),
                    '_token': "{{ csrf_token() }}"
                },
                success: function(response) {
                    $('#searchResults').html(response);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function myFunction() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("myInput");
            filter = input.value.toUpperCase();
            table = document.getElementById("myTable");
            tr = table.getElementsByTagName("tr");
            for (i = 1; i < tr.length; i++) { // Start from 1 to skip the header row
                td = tr[i].getElementsByTagName("td")[1]; // Change index to 1 to target the "Name" column
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>

@endsection
