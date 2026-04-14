@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="mb-3">
            <h5 class="fw-bold mb-1">Items Table</h5>
            <small class="text-muted">
                Data of <span style="color:#6c63ff;">items</span>
            </small>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table align-middle mb-0 text-center">

                        <thead style="background:#f4f6fb;">
                            <tr>
                                <th>#</th>
                                <th>Category</th>
                                <th>Name</th>
                                <th>Total</th>
                                <th>Available</th>
                                <th>Lending Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($items as $item)
                                @php
                                    $lendingCount = $item->lendings->whereNull('returned_at')->count();

                                    $borrowed = $item->lendings->whereNull('returned_at')->sum('total');

                                    $available = $item->total - $item->repair - $borrowed;
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->category->name }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->total }}</td>
                                    <td>{{ $available }}</td>
                                    <td>{{ $lendingCount }}</td>
                                </tr>
                            @endforeach

                            @if ($items->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No data available
                                    </td>
                                </tr>
                            @endif
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection