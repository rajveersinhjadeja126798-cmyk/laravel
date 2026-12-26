@extends('layouts.app')

@section('title', 'All Stock Transfers - Stock Transfer Management System')

@section('content')
@php
    $hasActiveFilter = $filters['transfer_date'] !== '' || $filters['status'] !== '' || $filters['search'] !== '';
@endphp

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Stock Transfer Records</h1>
            <p class="text-muted mb-0">Track inventory moved between warehouses, branches, and stores.</p>
        </div>
        <div>
            <a href="{{ route('transfers.create') }}" class="btn btn-primary">
                + Add New Transfer
            </a>
        </div>
    </div>

    <!-- Summary Counts -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card summary-card">
                <div class="card-body py-3">
                    <div class="summary-label">Total Transfers</div>
                    <div class="summary-value">{{ $counts['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card summary-card">
                <div class="card-body py-3">
                    <div class="summary-label">Pending</div>
                    <div class="summary-value text-warning">{{ $counts['pending'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card summary-card">
                <div class="card-body py-3">
                    <div class="summary-label">In Transit</div>
                    <div class="summary-value text-info">{{ $counts['in_transit'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card summary-card">
                <div class="card-body py-3">
                    <div class="summary-label">Completed</div>
                    <div class="summary-value text-success">{{ $counts['completed'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-header bg-white fw-semibold">
            Filter Records
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('transfers.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="filterDate" class="form-label">Filter by Transfer Date</label>
                    <input
                        type="date"
                        id="filterDate"
                        name="transfer_date"
                        class="form-control"
                        value="{{ $filters['transfer_date'] }}"
                    >
                </div>
                <div class="col-md-3">
                    <label for="filterStatus" class="form-label">Filter by Status</label>
                    <select id="filterStatus" name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filterSearch" class="form-label">Search Product or Location</label>
                    <input
                        type="text"
                        id="filterSearch"
                        name="search"
                        class="form-control"
                        value="{{ $filters['search'] }}"
                        placeholder="Type product or branch name..."
                    >
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Transfers Table -->
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Transfer List</span>
            <span class="text-muted small">
                @if ($transfers->total() > 0)
                    Showing {{ $transfers->firstItem() }} to {{ $transfers->lastItem() }} of {{ $transfers->total() }} record(s)
                @else
                    Showing 0 records
                @endif
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th>Product</th>
                            <th>Source Location</th>
                            <th>Destination Location</th>
                            <th style="width: 100px;">Quantity</th>
                            <th style="width: 130px;">Transfer Date</th>
                            <th style="width: 120px;">Status</th>
                            <th style="width: 200px;" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transfers as $transfer)
                            <tr>
                                <td>#{{ $transfer->id }}</td>
                                <td class="fw-semibold">{{ $transfer->product }}</td>
                                <td>{{ $transfer->source_location }}</td>
                                <td>{{ $transfer->destination_location }}</td>
                                <td>{{ $transfer->quantity }}</td>
                                <td>{{ $transfer->transfer_date->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge {{ $transfer->statusBadgeClass() }}">{{ $transfer->status }}</span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('transfers.show', $transfer) }}" class="btn btn-sm btn-outline-primary me-1">View</a>
                                    <a href="{{ route('transfers.edit', $transfer) }}" class="btn btn-sm btn-outline-warning me-1">Edit</a>
                                    <form
                                        method="POST"
                                        action="{{ route('transfers.destroy', $transfer) }}"
                                        class="d-inline delete-transfer-form"
                                        data-record-label="#{{ $transfer->id }} ({{ $transfer->product }})"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    @if ($hasActiveFilter)
                                        No stock transfer records match your selected filters.
                                    @else
                                        No stock transfer records found in the database. Click "+ Add New Transfer" to create one.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($transfers->hasPages())
            <div class="card-footer bg-white d-flex justify-content-end">
                {{ $transfers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
