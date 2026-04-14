@extends('layouts.app')

@section('content')
<div class="p-4">
    <div class="row mb-4">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <h6 class="fw-bold mb-3 text-start">Data Distribution</h6>
                    <div style="max-height: 250px;">
                        <canvas id="dashboardChart"
                            data-categories="{{ $stats['categories'] }}"
                            data-items="{{ $stats['items'] }}"
                            data-users="{{ $stats['users'] }}"
                            data-lendings="{{ $stats['lendings'] }}">
                        </canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="row">
                @foreach([
                ['label' => 'Total Categories', 'count' => $stats['categories'], 'color' => '#4e73df', 'icon' => 'list'],
                ['label' => 'Total Items', 'count' => $stats['items'], 'color' => '#1cc88a', 'icon' => 'box'],
                ['label' => 'Total Users', 'count' => $stats['users'], 'color' => '#f6c23e', 'icon' => 'users'],
                ['label' => 'Total Lendings', 'count' => $stats['lendings'], 'color' => '#36b9cc', 'icon' => 'handshake']
                ] as $s)
                <div class="col-md-6 mb-4">
                    <div class="card border-start border-4 shadow-sm h-100 py-2 custom-stat-card"
                        style="--color-primary: {{ $s['color'] }};">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="text-xs font-weight-bold text-uppercase mb-1 text-color-primary">
                                        {{ $s['label'] }}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $s['count'] }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-{{ $s['icon'] }} fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <h6 class="m-0 font-weight-bold text-primary">Data Lending</h6>

                <form action="/dashboard" method="GET" class="d-flex flex-wrap gap-2 mt-2 mt-md-0">
                    <select name="filter" class="form-select form-select-sm" style="width: auto;">
                        <option value="">-- All Time --</option>
                        <option value="today" {{ request('filter') == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="week" {{ request('filter') == 'week' ? 'selected' : '' }}>This Week</option>
                        <option value="month" {{ request('filter') == 'month' ? 'selected' : '' }}>This Month</option>
                    </select>
                    <input type="date" name="start_date" class="form-control form-control-sm" style="width: auto;" value="{{ request('start_date') }}">
                    <input type="date" name="end_date" class="form-control form-control-sm" style="width: auto;" value="{{ request('end_date') }}">
                    <button type="submit" class="btn btn-primary btn-sm px-3">Filter</button>
                    <a href="/staff/lending/export" class="btn btn-success btn-sm px-3">Export Excel</a>
                </form>
            </div>
        </div>
        <div class="card-body p-0">
            <div style="overflow-x:auto; width:100%;">
                <table class="table table-hover text-center align-middle mb-0" style="min-width:1400px;">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th>Total</th>
                            <th>Name</th>
                            <th style="min-width:200px;">Borrow Sign</th>
                            <th style="min-width:200px;">Return Sign</th>
                            <th>Returned By</th>
                            <th>Returned Total</th>
                            <th style="min-width:200px;">Note Return</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lendings as $l)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-bold text-dark">{{ $l->item->name }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $l->total }} Pcs</span></td>
                            <td>{{ $l->name }}</td>

                            <td>
                                @if($l->borrow_signature)
                                <img src="{{ $l->borrow_signature }}" style="width:180px;height:100px;object-fit:contain;">
                                @endif
                            </td>

                            <td>
                                @if($l->return_signature)
                                <img src="{{ $l->return_signature }}" style="width:180px;height:100px;object-fit:contain;">
                                @else -
                                @endif
                            </td>

                            <td>{{ $l->returner_name ?? '-' }}</td>
                            <td>{{ $l->returned_total ?? '-' }}</td>
                            <td>{{ $l->return_note ?? '-' }}</td>

                            <td>{{ date('d F Y', strtotime($l->date)) }}</td>

                            <td>
                                @if($l->returned_at)
                                <span class="badge badge-returned">{{ date('d F Y', strtotime($l->returned_at)) }}</span>
                                @else
                                <span class="badge badge-borrowed">Not Returned</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                <i class="fas fa-info-circle mb-2 d-block fa-2x"></i>
                                No lending records found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const chartElement = document.getElementById('dashboardChart');
        if (chartElement) {
            const ctx = chartElement.getContext('2d');
            const dataStats = [
                Number(chartElement.dataset.categories),
                Number(chartElement.dataset.items),
                Number(chartElement.dataset.users),
                Number(chartElement.dataset.lendings)
            ];

            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Categories', 'Items', 'Users', 'Lendings'],
                    datasets: [{
                        data: dataStats,
                        backgroundColor: ['#4e73df', '#1cc88a', '#f6c23e', '#36b9cc'],
                        hoverOffset: 10,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
        }
    });
</script>

<style>
    .custom-stat-card {
        border-color: var(--color-primary) !important;
    }

    .text-color-primary {
        color: var(--color-primary) !important;
    }

    .badge-returned {
        background-color: #e8f5e9;
        color: #2e7d32;
        border: 1px solid #2e7d32;
    }

    .badge-borrowed {
        background-color: #fff8e1;
        color: #f57f17;
        border: 1px solid #f57f17;
    }

    .card {
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-3px);
    }

    .table thead th {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>
@endsection