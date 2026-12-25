@extends('master.master')
@section('title', 'Candidate Dashboard')
@section('content')

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">Investor Document Edit</h4>
                        <button class="btn btn-light btn-sm">
                            <a href="{{ url('home') }}">
                                <span class="btn-start text-info">
                                    <i class="fa fa-angle-double-left color-info"></i>
                                </span>Back</a>
                        </button>
                    </div>


                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ url('candidate-master/investor-document-store', $investorDocs->id) }}"
                                method="POST" enctype="multipart/form-data" class="mt-3">
                                @csrf

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Section</label>
                                    <div class="col-sm-6">
                                        <select name="section" class="form-control">
                                            <option>-section-</option>
                                            @foreach ($sections as $key => $section)
                                                <option value="{{ $section->id }}"
                                                    {{ $investorDocs->section_id == $section->id ? 'selected' : '' }}>
                                                    {{ ucfirst($section->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Name/Title</label>
                                    <div class="col-sm-6">
                                        <input name="name" class="form-control" placeholder="Name" type="text"
                                            value="{{ $investorDocs->name ?? '-' }}">
                                    </div>
                                </div>


                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Icon</label>
                                    <div class="col-sm-6">
                                        <input name="icon" class="form-control" placeholder="Icon" type="text"
                                            value="{{ $investorDocs->icon ?? '-' }}">
                                    </div>
                                </div>


                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">File</label>
                                    <div class="col-sm-6">
                                        <input name="file" class="form-control" placeholder="Icon" type="file">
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


@endsection
