@extends('master.master')
@section('title', 'Gift Consolidated Report')
@section('content')

    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card alljobPortals">
                    <form id="hrconsolidate">
                        <div class="card-header bg-primary">
                            <h4 class="card-title" style="color: white">
                                Gift Consolidated List
                            </h4>

                            <div class="col-sm-3 offset-1">
                                <select class="single-select" name='company-name' id="companyName">
                                    <option value="">Select Company</option>
                                    @foreach ($clients as $id => $name)
                                        <option value="{{ $id }}"
                                            {{ request('company-name') == $id ? 'selected' : '' }}>{{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-2">
                                <select name="hr-name" class="single-select" id="hrName">
                                    <option value="">Select Hr</option>
                                    @foreach ($fullHrList as $hr)
                                        <option value="{{ $hr->id }}"
                                            {{ request('hr-name') == $hr->id ? 'selected' : '' }}>
                                            {{ $hr->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-1">
                                <button type="button" onclick="searchTaskConsolidate()"
                                    class="btn btn-light">Search</button>
                            </div>

                            <div class="col-sm-1">
                                <a href="{{ url('consolidated-investment') }}" class="btn btn-light btn-sm"
                                    type="reset">Refresh</a>
                            </div>

                            <button class="btn btn-light btn-sm">
                                <a href="{{ url('investment') }}"><span class="btn-start text-info"><i
                                            class="fa fa-angle-double-left color-info" aria-hidden="true"></i>
                                    </span>Back</a>
                            </button>
                        </div>
                    </form>

                    <div id="searchResultsConsolidate">
                        @include('pages/investment/searchResultConsolidate')
                    </div>
                    <div style="margin-bottom: 10px;"></div>
                </div>
            </div>
        </div>
    </div>

@endsection
