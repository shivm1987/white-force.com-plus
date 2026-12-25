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
                                                <option value="director">Director</option>
                                                <option value="key-person">key Person</option>
                                                <option value="managers">Managers</option>
                                                <option value="it-team">IT Team</option>
                                                <option value="core-team">CoreTeam</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" id="nameSearch" onkeyup="searchName()"
                                                placeholder="Search for names.." class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ url('candidate-master/manage-order') }}" method="POST"
                                enctype="multipart/form-data">@csrf
                                <div id="searchResults">
                                    @include('members.searchResult')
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
            var category = $('#category').val();

            $.ajax({
                type: 'POST',
                url: "{{ url('search-category') }}", // Assuming 'search-category' is the correct route name
                data: {
                    category: category,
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



        function searchName() {
            var nameSearch = $('#nameSearch').val();

                $.ajax({
                    type: 'POST',
                    url: "{{ url('candidate-master/search-name') }}", // Assuming 'search-name' is the correct route name
                    data: {
                        name: nameSearch,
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
    </script>


@endsection
