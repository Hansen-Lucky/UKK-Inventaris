@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Edit Account Forms</h5>
            <small class="text-muted">
                Please <span style="color:#6c63ff;">fill-all</span> input form with right value.
            </small>
        </div>

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <form action="/staff/users/update" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $user->name) }}">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $user->email) }}">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            New Password <span style="color:orange;">optional</span>
                        </label>
                        <input type="password" name="new_password" class="form-control">
                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="/dashboard" class="btn btn-secondary px-4">
                            Cancel
                        </a>

                        <button type="submit" class="btn text-white px-4" style="background:#6c63ff;">
                            Submit
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
@endsection