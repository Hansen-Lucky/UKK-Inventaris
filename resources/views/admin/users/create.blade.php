@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Add User Forms</h5>
        <small class="text-muted">
            Please <span style="color:#6c63ff;">fill all</span> input form with right value.
        </small>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="/admin/users" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}">

                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}">

                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Role</label>
                    <select name="role"
                        class="form-select @error('role') is-invalid @enderror">

                        <option value="">Select Role</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>

                    @error('role')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/admin/users/admin" class="btn btn-secondary px-4">Cancel</a>
                    <button type="submit" class="btn text-white px-4" style="background:#6c63ff;">
                        Submit
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection