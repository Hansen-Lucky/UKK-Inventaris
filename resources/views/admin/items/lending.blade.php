@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Lending Table</h5>
                <small class="text-muted">
                    Data of <span style="color:#6c63ff;">lendings</span>
                </small>
            </div>

            <a href="/admin/items" class="btn btn-secondary px-4">Back</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">

                <table class="table align-middle mb-0 text-center">

                    <thead style="background:#f4f6fb;">
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th>Total</th>
                            <th>Name</th>
                            <th>Note</th>
                            <th>Date</th>
                            <th>Returned</th>
                            <th>Edited By</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($item->lendings as $lend)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $lend->total }}</td>
                                <td>{{ $lend->name }}</td>

                                {{-- NOTE --}}
                                <td>{{ $lend->note ?? '-' }}</td>

                                {{-- DATE --}}
                                <td>
                                    {{ $lend->date ? date('d F Y', strtotime($lend->date)) : '-' }}
                                </td>

                                {{-- RETURN STATUS --}}
                                <td>
                                    @if ($lend->returned_at)
                                        <span class="badge bg-success">
                                            {{ date('d F Y', strtotime($lend->returned_at)) }}
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Not Returned
                                        </span>
                                    @endif
                                </td>

                                {{-- EDITED BY --}}
                                <td class="fw-semibold">
                                    {{ $lend->edited_by ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No lending data
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection