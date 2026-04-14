@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Items Table</h5>
                <small class="text-muted">
                    Add, delete, update <span style="color:#6c63ff;">items</span>
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="/admin/items/export" class="btn text-white" style="background:#6c63ff;">
                    Export Excel
                </a>

                <a href="/admin/items/create" class="btn btn-success">
                    + Add
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table align-middle mb-0">
                    <thead style="background:#f4f6fb;">
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Total</th>
                            <th>Repair</th>
                            <th>Lending</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($items as $item)
                            @php
                                $lendingCount = $item->lendings->whereNull('returned_at')->count();
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->category->name }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->total }}</td>

                                <td>
                                    {{ $item->repair == 0 ? '-' : $item->repair }}
                                </td>

                                <td>
                                    @if ($lendingCount > 0)
                                        <a href="/admin/items/lending/{{ $item->id }}"
                                            class="text-primary text-decoration-none">
                                            {{ $lendingCount }}
                                        </a>
                                    @else
                                        0
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="/admin/items/edit/{{ $item->id }}" class="btn btn-sm text-white"
                                        style="background:#6c63ff;">
                                        Edit
                                    </a>

                                    <a href="/admin/items/delete/{{ $item->id }}" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin hapus item ini?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                        @if ($items->isEmpty())
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No data available
                                </td>
                            </tr>
                        @endif

                    </tbody>

                </table>
            </div>
        </div>

    </div>
@endsection