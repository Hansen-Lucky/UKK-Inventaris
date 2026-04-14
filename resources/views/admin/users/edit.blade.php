@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Edit User Forms</h5>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="/admin/users/update/{{ $user->id }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">New Password</label>
                    <input type="text" name="new_password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Role</label>
                    <select name="role" class="form-select">
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/admin/users/{{ $user->role }}" class="btn btn-secondary px-4">Cancel</a>
                    <button type="submit" class="btn text-white px-4" style="background:#6c63ff;">Update</button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection