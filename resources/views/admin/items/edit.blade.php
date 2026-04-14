@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Edit Item Forms</h5>
        <small class="text-muted">
            Please <span style="color:#6c63ff;">update</span> your item data correctly.
        </small>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="/admin/items/update/{{ $item->id }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $item->name) }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Category</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Total</label>
                    <div class="input-group">
                        <input type="number" name="total" class="form-control @error('total') is-invalid @enderror"
                            value="{{ old('total', $item->total) }}">
                        <span class="input-group-text bg-light">item</span>
                    </div>
                    @error('total')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        New Broken Item (currently: {{ $item->repair }})
                    </label>
                    <div class="input-group">
                        <input type="number" name="new_broken" class="form-control" value="0">
                        <span class="input-group-text bg-light">item</span>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/admin/items" class="btn btn-secondary px-4">Cancel</a>
                    <button type="submit" class="btn text-white px-4" style="background:#6c63ff;">Update</button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection