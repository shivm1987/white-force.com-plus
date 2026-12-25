@extends('master.master')
@section('title', 'Client List')
@section('content')
    <style>
        .client_logoDiv {
            width: 65px;
            height: 65px;
            background: #f1f1f1;
            border-radius: 10px;
            margin: 0;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px dashed #00000049;
            padding: 4px;
        }

        .client_logoDiv img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 10px;
        }

        .pagination {
            margin-bottom: 0.25rem;
            display: flex;
            flex-wrap: nowrap;
            justify-content: center;
        }

        .pagination-gutter {
            background-color: white;
            width: auto;
            padding: 4px;
            border-radius: 5px;
            margin: auto;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
                <div class="col-xl-12 col-lg-12">
                    <div class="row">
                        <form name="search" method="post" action="{{ url('incentive-list') }}">@csrf
                            <div class="card col-10 offset-1">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div class="col-2">
                                        <h4>Incentive List </h4>
                                    </div>
                                    <div class="col-2">
                                        <div class="input-group ">
                                            <select class="default-select form-control wide" name="name" id="name">
                                                <option selected value="0">All</option>
                                                @foreach ($incentives as $incentive)
                                                    <option value="{{ $incentive->id }}">{{ ucfirst($incentive->name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    &nbsp;&nbsp;&nbsp;
                                    <div class="col-1">
                                        <span class="btn bgl-warning text-danger  status-btn me-3"
                                            style="width:100px"><b>Amount</b></span>
                                    </div>
                                    <span style="margin-left:30px;"></span>
                                    <div class="input-group search-area right d-lg-inline-flex d-none col-2">
                                        <input type="text" class="form-control" placeholder="Search Amount here..."
                                            name="amount">
                                        <span class="input-group-text"><i class="flaticon-381-search-2" id="serchIcon"
                                                style="cursor: pointer;"></i></span>
                                    </div>
                                    <div class="col-2">
                                        <a href="">
                                            <button class="btn btn-primary">Search/Reset</button>
                                        </a>
                                    </div>
                                    <div class="col-2">
                                        <a href="{{ url('incentive-create') }}" class="btn btn-primary">Add New</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="col-xl-10 col-xxl-10 col-sm-10 offset-1">
                        <div class="card me-auto" id="list">
                            @foreach ($incentives as $incentive)
                                <div class="project-info my-2">
                                    <div class="col-4">
                                        <div class="d-flex align-items-center">
                                            <div class="client_logoDiv mx-2 mt-1" id="client_logoDiv">
                                                <img class="" id="client_logo_img"
                                                    src="{{ url($incentive->image ?? 'images/incentive.webp') }}"
                                                    alt="no image" />
                                            </div>
                                            <div>
                                                <h5 class="mb-1 text-black name"></h5>
                                                <div class="text-dark"><b>Amount :</b> {{ $incentive->amount ?? '-' }}
                                                </div>
                                            </div>

                                            <div>
                                                <h5 class="mb-1 text-black name"></h5>
                                                <div class="text-dark"><b>Role :</b> {{ $incentive->role ?? '' }}
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="d-flex justify-content-around">
                                            <a href=""><span
                                                    class="btn bgl-success text-dark status-btn me-3 "><b>&#8377;
                                                    </b></span></a>

                                            <a href="">
                                                <span class="btn bgl-secondary text-secondary  status-btn me-3"><b>Software
                                                        Category :{{ $incentive->software_category ?? '-' }}</b></span>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="col-3">
                                        <h5 class="title font-w600 mb-2"><a href="" class="text-black">Name :
                                                {{ ucfirst($incentive->name ?? '-') }}</a></h5>
                                    </div>

                                    <div class="col-1 text-center">
                                        <div class="d-flex project-status align-items-center">
                                            <div class="dropdown">
                                                <a href="javascript:void(0);" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13Z"
                                                            stroke="#575757" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path
                                                            d="M12 6C12.5523 6 13 5.55228 13 5C13 4.44772 12.5523 4 12 4C11.4477 4 11 4.44772 11 5C11 5.55228 11.4477 6 12 6Z"
                                                            stroke="#575757" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                        <path
                                                            d="M12 20C12.5523 20 13 19.5523 13 19C13 18.4477 12.5523 18 12 18C11.4477 18 11 18.4477 11 19C11 19.5523 11.4477 20 12 20Z"
                                                            stroke="#575757" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                    </svg>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item">Incentive list</a>
                                                    <hr>
                                                    <a class="dropdown-item"
                                                        href="{{ url('edit-incentive', $incentive->id) }}">Edit</a>
                                                    <a class="dropdown-item"
                                                        href="{{ url('delete-incentive', $incentive->id) }}">Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="">
                        {{ $incentives->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Modal -->
@endsection
