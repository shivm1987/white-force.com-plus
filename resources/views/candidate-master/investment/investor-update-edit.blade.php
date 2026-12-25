@extends('master.master')
@section('title', 'Candidate Dashboard')
@section('content')
    <style>
        .hidden {
            display: none;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">Investor Edit</h4>
                        <button class="btn btn-light btn-sm">
                            <a href="{{ url('home') }}">
                                <span class="btn-start text-info">
                                    <i class="fa fa-angle-double-left color-info"></i>
                                </span>Back</a>

                        </button>
                        {{-- <button class="btn btn-light btn-sm">
                            <a href="{{ url('candidate-master/section-list') }}">All Section</a>
                        </button> --}}
                    </div>


                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ url('candidate-master/update-section-edit', $investorUpdate->id) }}"
                                method="POST" enctype="multipart/form-data" class="mt-3">
                                @csrf

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Section</label>
                                    <div class="col-sm-6">
                                        <select name="section" class="form-control">
                                            <option>-section-</option>
                                            @foreach ($sections as $key => $section)
                                                <option value="{{ $section->id }}"
                                                    {{ $investorUpdate->section_id == $section->id ? 'selected' : '' }}>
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
                                            value="{{ $investorUpdate->name ?? '-' }}">
                                    </div>
                                </div>


                                {{-- <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Sub section</label>
                                    <div class="col-sm-6">
                                        <input name="sub_section" class="form-control" placeholder="Sub Section"
                                            type="text" value="{{ $investorUpdate->sub_section ?? '-' }}">
                                    </div>
                                </div> --}}



                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Sort Order</label>
                                    <div class="col-sm-6">
                                        <input name="sort_order" class="form-control" placeholder="Name" type="text"
                                            value="{{ $investorUpdate->sort_order ?? '-' }}">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Description</label>
                                    <div class="col-sm-6">
                                        <textarea name="description" class="form-control" type="text">{{ $investorUpdate->description ?? '-' }}</textarea>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Icon</label>
                                    <div class="col-sm-6">
                                        <input name="icon" class="form-control" placeholder="Icon" type="text"
                                            value="{{ $investorUpdate->icon ?? '-' }}">
                                    </div>
                                </div>



                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label"></label>
                                    <div class="col-sm-6 my-2">
                                        <button type="submit" class="btn btn-primary  w-100">Edit</button>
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
