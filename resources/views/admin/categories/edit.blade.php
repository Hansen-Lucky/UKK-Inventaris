@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Edit Category Forms</h5>
            <small class="text-muted">
                Please <span style="color:#6c63ff;">fill-all</span> input form with right value.
            </small>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="/admin/categories/update/{{ $category->id }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $category->name) }}">

                        @error('name')
                            <small class="text-danger">The name field is required.</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Division PJ</label>

                        <select name="division" class="form-select @error('division') is-invalid @enderror">

                            <option value="">Select Division PJ</option>

                            <option value="Sarpras"
                                {{ old('division', $category->division) == 'Sarpras' ? 'selected' : '' }}>
                                Sarpras
                            </option>

                            <option value="Tata Usaha"
                                {{ old('division', $category->division) == 'Tata Usaha' ? 'selected' : '' }}>
                                Tata Usaha
                            </option>

                            <option value="Tefa" {{ old('division', $category->division) == 'Tefa' ? 'selected' : '' }}>
                                Tefa
                            </option>

                        </select>

                        @error('division')
                            <small class="text-danger">The division field is required.</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="/admin/categories" class="btn btn-secondary px-4">
                            Cancel
                        </a>

                        <button type="submit" class="btn text-white px-4" style="background:#6c63ff;">
                            Update
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection