@extends('partner_master.master')
@section('title', 'User Address')
@section('content')

    <div class="container-fluid mt-4">

        <h4 class="mb-3">User Address Management</h4>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Pincode</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration + $users->firstItem() - 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>

                                    <form action="{{ route('user-addresses.userStore') }}" method="POST">
                                        @csrf

                                        <input type="hidden" name="user_id" value="{{ $user->id }}">


                                        <td>
                                            <input type="text" name="city" class="form-control"
                                                value="{{ $user->city }}">
                                        </td>

                                        <td>
                                            <input type="text" name="state" class="form-control"
                                                value="{{ $user->state }}">
                                        </td>

                                        <td>
                                            <input type="text" name="pincode" class="form-control"
                                                value="{{ $user->pincode }}">
                                        </td>

                                        <td>
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                Save
                                            </button>
                                        </td>
                                    </form>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        No users found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
