@extends('master.master')
@section('title', 'News Room')
@section('content')

    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">

                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">News Room</h4>
                        <button class="btn btn-light btn-sm">
                            <a href="{{ url('home') }}">
                                <span class="btn-start text-info">
                                    <i class="fa fa-angle-double-left color-info"></i>
                                </span>Back</a>
                        </button>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            {{-- resources/views/news-room/show.blade.php --}}

                            <div class="container-fluid px-4 py-4">

                                {{-- Header --}}
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4 class="mb-0 fw-semibold" style="color: #e8600a;">
                                        <i class="fa fa-newspaper-o me-2"></i> News Room
                                    </h4>
                                    {{-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-secondary">
                                        &laquo; Back
                                    </a> --}}
                                </div>

                                {{-- Table Card --}}
                                <div class="card shadow-sm border-0">
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table id="newsTable"
                                                class="table table-hover table-bordered align-middle mb-0">
                                                <thead style="background: #e8600a; color: #fff;">
                                                    <tr>
                                                        <th style="width:50px">#</th>
                                                        <th style="min-width:180px">Heading</th>
                                                        <th style="min-width:150px">Sub Heading</th>
                                                        <th>Link</th>
                                                        <th style="width:80px">Type</th>
                                                        <th style="width:110px">Preview</th>
                                                        <th style="width:130px">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($newss as $key => $new)
                                                        <tr>
                                                            <td class="text-center text-muted">
                                                                {{ $newss->firstItem() + $key }}</td>

                                                            <td class="fw-medium">{{ $new->heading }}</td>

                                                            <td class="text-muted small">{{ $new->sub_heading ?? '—' }}</td>

                                                            {{-- Link — truncated with tooltip --}}
                                                            <td>
                                                                @if (!empty($new->news_link))
                                                                    <a href="{{ $new->news_link }}" target="_blank"
                                                                        class="text-primary small text-truncate d-inline-block"
                                                                        style="max-width: 280px;"
                                                                        title="{{ $new->news_link }}">
                                                                        {{ $new->news_link }}
                                                                    </a>
                                                                @else
                                                                    <span class="text-muted">—</span>
                                                                @endif
                                                            </td>

                                                            {{-- Type badge --}}
                                                            <td class="text-center">
                                                                @if ($new->type === 'video')
                                                                    <span class="badge bg-primary">Video</span>
                                                                @elseif ($new->type === 'image')
                                                                    <span class="badge bg-success">Image</span>
                                                                @else
                                                                    <span
                                                                        class="badge bg-secondary">{{ $new->type }}</span>
                                                                @endif
                                                            </td>

                                                            {{-- Preview: image or video icon --}}
                                                            <td class="text-center">
                                                                @if ($new->type === 'video')
                                                                    <span title="{{ $new->news_image }}"
                                                                        class="text-primary" style="font-size:2rem;">
                                                                        <i class="fa fa-play-circle"></i>
                                                                    </span>
                                                                @elseif (!empty($new->news_image))
                                                                    <img src="{{ asset('news_images_video/' . $new->news_image) }}"
                                                                        width="80" height="60"
                                                                        style="object-fit:cover; border-radius:6px; border:1px solid #eee;"
                                                                        onerror="this.src='{{ asset('images/no-image.png') }}'">
                                                                @else
                                                                    <span class="text-muted small">No file</span>
                                                                @endif
                                                            </td>

                                                            {{-- Actions --}}
                                                            <td class="text-center">
                                                                <a href="{{ url('news-room/edit-news_room', $new->id) }}"
                                                                    class="btn btn-info btn-sm px-2 py-1 me-1"
                                                                    title="Edit">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
                                                                <a href="{{ url('news-room/delete-news_room', $new->id) }}"
                                                                    class="btn btn-danger btn-sm px-2 py-1" title="Delete"
                                                                    onclick="return confirm('Delete this news?')">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="7" class="text-center text-muted py-4">
                                                                No news entries found.
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    {{-- Pagination --}}
                                    @if ($newss->hasPages())
                                        <div
                                            class="card-footer bg-white border-top d-flex justify-content-between align-items-center px-3 py-2">
                                            <small class="text-muted">
                                                Showing {{ $newss->firstItem() }}–{{ $newss->lastItem() }}
                                                of {{ $newss->total() }} entries
                                            </small>
                                            {{ $newss->links('pagination::bootstrap-5') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




@endsection
