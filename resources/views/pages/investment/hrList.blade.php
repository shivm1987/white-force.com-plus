@extends('master.master')
@section('title', 'Investment Section')
@section('content')

    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">

                <div class="card">
                    <form id="searchInvestmentForm">@csrf
                        <div class="card-header bg-primary">
                            <h4 class="card-title" style="color:white">HR List </h4>
                            <div class="col-sm-3 offset-1">
                                <select class="single-select" name="company-name" id="companyName">
                                    <option value="">Select Company</option>
                                    @foreach ($hrs as $hr)
                                        <option value="{{ $hr->clientName->id }}">{{ ucfirst($hr->clientName->name) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-2">
                                <select name="hr-name" id="hrName" class="single-select">
                                    <option value="">Select Hr</option>
                                    @foreach ($hrs as $hr)
                                        <option value="{{ $hr->id }}">{{ ucfirst($hr->name) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-1">
                                <button type="button" id="searchButton" onclick="searchTask()"
                                    class="btn btn-light">Search</button>
                            </div>

                            <div class="col-sm-1">
                                <a href="{{ url('investment') }}" class="btn btn-light btn-sm">Refresh</a>
                            </div>
                            <a href="{{ url('consolidated-investment') }}">
                                <span class="btn btn-dark">Show Consolidated</span>
                            </a>
                        </div>
                    </form>

                    <div id="searchResults">
                        @include('pages/investment/searchResultHrlist')
                    </div>
                    <div style="margin-bottom: 10px;"></div>
                </div>


            </div>
        </div>
    </div>
@endsection
