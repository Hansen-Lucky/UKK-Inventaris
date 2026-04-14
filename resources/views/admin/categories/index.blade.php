@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Categories Table</h5>
                <small class="text-muted">
                    Add, delete, update <span style="color:#6c63ff;">categories</span>
                </small>
            </div>

                <a href="/admin/categories/create" class="btn btn-success">
                    + Add
                </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">

                <table class="table text-center mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Division</th>
                            <th>Total Items</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->division }}</td>
                                <td>{{ $category->items_count }}</td>

                                <td class="d-flex justify-content-center gap-2">

                                    <a href="/admin/categories/edit/{{ $category->id }}" class="btn btn-sm text-white"
                                        style="background:#6c63ff;">
                                        Edit
                                    </a>

                                    <a href="/admin/categories/delete/{{ $category->id }}"
                                        onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">
                                        Delete
                                    </a>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">No Data Available</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection