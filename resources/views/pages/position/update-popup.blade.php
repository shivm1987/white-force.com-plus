@extends('master.master')
@section('title', 'Manage Software Updates')
@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <!-- Add New Update Form -->
            <div class="col-xl-5 col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Add New Software Update</h4>
                    </div>
                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ url('save-software-update') }}" method="post">
                                @csrf

                                <div class="form-group my-3">
                                    <label class="form-label font-w600 text-dark">Update Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="e.g. New Update Available" required>
                                </div>

                                <div class="form-group my-3">
                                    <label class="form-label font-w600 text-dark">Description</label>
                                    <textarea name="description" class="form-control" rows="4" placeholder="Enter update details..." required></textarea>
                                </div>

                                <div class="form-group my-3">
                                    <label class="form-label font-w600 text-dark">Update Date</label>
                                    <input type="date" name="update_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>

                                <div class="form-group my-3">
                                    <label class="form-label font-w600 text-dark">Link</label>
                                    <input type="text" name="link" class="form-control" value="" >
                                </div>

                                <div class="form-group my-3">
                                    <label class="form-label font-w600 text-dark">Color Tag / Category</label>
                                    <select name="color_tag" class="form-control default-select" required>
                                        <option value="gray" style="color: gray; font-weight: bold;">Normal (Gray)</option>
                                        <option value="#8d5939" style="color: #8d5939; font-weight: bold;">Minor Update (Brown)</option>
                                        <option value="#cd8940" style="color: #cd8940; font-weight: bold;">Feature Release (Orange)</option>
                                        <option value="#398d5e" style="color: #398d5e; font-weight: bold;">Platform Enhancement (Green)</option>
                                        <option value="#39778d" style="color: #39778d; font-weight: bold;">Performance Upgrade (Blue)</option>
                                        <option value="#e35e5e" style="color: #e35e5e; font-weight: bold;">Critical Fix (Red)</option>
                                    </select>
                                </div>

                                <div class="my-4">
                                    <button class="btn btn-primary col-12 btn-block" type="submit">Publish Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Existing Updates List -->
            <div class="col-xl-7 col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Existing Software Updates</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-responsive-md">
                                <thead>
                                    <tr>
                                        <th><strong>Tag</strong></th>
                                        <th><strong>Title</strong></th>
                                        <th><strong>Date</strong></th>
                                        <th><strong>Action</strong></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($updates as $update)
                                    <tr>
                                        <td>
                                            <span class="badge" style="background-color: {{ $update->color_tag }}; color: white; padding: 5px 10px;">
                                                {{ $update->color_tag == 'gray' ? 'Normal' : $update->color_tag }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="w-space-no">{{ $update->title }}</span>
                                            </div>
                                            <small class="text-muted">{{ Str::limit($update->description, 50) }}</small>
                                        </td>
                                        <td>{{ date('d-m-Y', strtotime($update->update_date)) }}</td>
                                        <td>
                                            <a href="{{ url('delete-software-update', $update->id) }}"
                                               onclick="return confirm('Are you sure you want to delete this update?');"
                                               class="btn btn-danger shadow btn-xs sharp">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No updates posted yet.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
