@extends('master.master')
@section('title', 'Resume Matching')
@section('content')

    <style>
        body {
            font-family: "poppins", sans-serif;
        }

        .modal-backdrop-custom {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9998;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .click-custom {
            background: #ffffff;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            padding: 35px 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            position: relative;
            z-index: 9999;
            animation: modalFadeIn 0.3s ease-out;
            border: none;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 28px;
            color: #aaa;
            cursor: pointer;
            transition: color 0.2s;
            border: none;
            background: none;
            outline: none;
            line-height: 1;
        }

        .modal-close-btn:hover {
            color: #ff5e5b;
        }

        .modal-title-custom {
            font-size: 20px;
            font-weight: 500;
            color: #444;
            margin-bottom: 20px;
            text-align: center;
            line-height: 1.4;
        }
    </style>

    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">Resume Matching Request</h4>
                        <button class="btn btn-light btn-sm"><a href="{{ url('multiple_resume_matching') }}"><span
                                    class="btn-start text-info">
                                </span>New Matching Request</a></button>
                    </div>
                    @if (count($matching_requests))
                        <div class="card-body">
                            <table id="example" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">S.No</th>
                                        <th scope="col">Request Name</th>
                                        <th scope="col">Resume Count</th>
                                        <th scope="col">Created By</th>
                                        <th scope="col">Created Date</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $a = 1;
                                    @endphp

                                    @foreach ($matching_requests as $request)
                                        <tr class="odd" role="row">
                                            <td>{{ $a++ }}. </td>
                                            <td>{{ $request->name }}</td>
                                            <td><span
                                                    class="badge badge-success">{{ $request->requested_resume_count }}</span>
                                            </td>
                                            <td>{{ $request->createdUser->name }}</td>
                                            <td>{{ date('M d,Y', strtotime($request->created_at)) }}</td>
                                            <td>
                                                @if ($request->status === 'completed')
                                                    <span class="text-success" style="font-weight:900">Completed</span>
                                                @elseif($request->status === 'pending')
                                                    <span class="text-warning" style="font-weight:900">Pending</span>
                                                @elseif($request->status === 'inQueue')
                                                    <span class="text-info" style="font-weight:900">In Queue</span>
                                                @elseif($request->status === 'failed')
                                                    <span class="text-danger" style="font-weight:900">Failed</span>
                                                @elseif($request->status === 'timeOut')
                                                    <span class="text-secondary" style="font-weight:900">Time Out</span>
                                                @elseif($request->status === 'gatewayError')
                                                    <span class="text-primary" style="font-weight:900">Gateway Error</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($request->status === 'completed')
                                                    <a href="{{ url('multiple_resume_matching/view_analysed_result') . '/' . $request->id }}"
                                                        target="_blank" class="btn bgl-info text-info btn-outline"
                                                        style="padding:5px;font-size:12px;font-weight:bold">View Result</a>
                                                    {{-- @elseif($request->status == 5) --}}
                                                    <!-- <a href="{{ url('multiple_resume_matching/reanalysed') . '/' . $request->id }}" class="btn bgl-success text-success btn-outline" style="padding:5px;font-size:12px;font-weight:bold">Re-Analyse</a> -->
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-gutter" style="background: none;">
                            {{ $matching_requests->appends(request()->except('page'))->links() }}
                        </div>
                    @else
                        <div class="card">
                            @include('master.404')
                        </div>
                    @endif
                </div>
                @if (session('model'))
                    <div class="modal-backdrop-custom" id="viewLoader">
                        <div class="click-custom">
                            <button class="modal-close-btn" onclick="closeLoader()">&times;</button>
                            <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel"
                                data-bs-interval="3000">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <h3 class="modal-title-custom">Server is working on your request</h3>
                                        <div class="gif text-center">
                                            <img class="mx-auto d-block" style="height: 12rem; object-fit: contain;"
                                                src="https://media1.giphy.com/media/3o7btQ0NH6Kl8CxCfK/giphy.gif?cid=6c09b952v30fwzmsv1yy5az6nkb73r8d8rnmcj0epze4h9nd&ep=v1_internal_gif_by_id&rid=giphy.gif&ct=g"
                                                alt="Working" />
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <h3 class="modal-title-custom">Your request is Processing in Queue</h3>
                                        <div class="gif text-center">
                                            <img class="mx-auto d-block" style="height: 12rem; object-fit: contain;"
                                                src="https://cdn.dribbble.com/users/4874/screenshots/1776423/inboxiconanimation_30.gif"
                                                alt="Processing" />
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <h3 class="modal-title-custom">Meanwhile, you can continue your work</h3>
                                        <div class="gif text-center">
                                            <img class="mx-auto d-block" style="height: 12rem; object-fit: contain;"
                                                src="https://user-images.githubusercontent.com/69011963/137184767-79a13ec7-1bb3-4341-a6da-3a149c9c159a.gif"
                                                alt="Continue" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <script>
                    function closeLoader() {
                        location.reload();
                    }

                    // Auto refresh if any request is currently processing in queue
                    document.addEventListener('DOMContentLoaded', function() {
                        const hasProcessing = document.querySelectorAll('.text-info, .badge-info').length > 0;
                        if (hasProcessing) {
                            setTimeout(function() {
                                location.reload();
                            }, 8000);
                        }
                    });
                </script>
            @endsection
