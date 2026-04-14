@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Admin Accounts Table</h5>
                <small class="text-muted" style="line-height:1.6;">
                    Add, delete, update <span style="color:#6c63ff;">admin-accounts</span><br>
                    <span style="color:#6c63ff;">p.s password</span>
                    4 character of email and nomor.
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="/admin/users/export/admin" class="btn text-white" style="background:#6c63ff;">
                    Export Excel
                </a>

                <a href="/admin/users/create" class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i> Add
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">

                <table class="table align-middle mb-0">
                    <thead style="background:#f4f6fb;">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-4">{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td class="text-center">
                                     <a href="/admin/users/reset/{{ $user->id }}" class="btn btn-sm btn-warning">Reset Password</a>

                                    <a href="/admin/users/edit/{{ $user->id }}" class="btn btn-sm text-white"
                                        style="background:#6c63ff;">Edit</a>

                                    <a href="/admin/users/delete/{{ $user->id }}" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin hapus?')">Delete</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection