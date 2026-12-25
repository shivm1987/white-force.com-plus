@extends('master.master')
@section('title', 'Job Hiring Posters - ' . $position->position_name)
@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ url('position') }}" class="btn btn-outline-secondary btn-sm mb-3">
                    <i class="fa fa-arrow-left me-1"></i> Back to Positions List
                </a>
            </div>
        </div>
        <div class="card shadow-sm border-0" style="border-radius: 14px; overflow: hidden;">
            @include('poster.load')
        </div>
    </div>
</div>
@endsection
