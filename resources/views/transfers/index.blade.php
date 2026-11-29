@extends('layouts.app')

@section('title', 'All Stock Transfers - Stock Transfer Management System')

@section('content')
<div id="transfersIndexPage">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Stock Transfer Records</h1>
            <p class="text-muted mb-0">Track inventory moved between warehouses, branches, and stores.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" id="resetSampleDataBtn" class="btn btn-outline-secondary">
                Reset Sample Data
            </button>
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
                    <div class="summary-value" id="totalCount">0</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card summary-card">
                <div class="card-body py-3">
                    <div class="summary-label">Pending</div>
                    <div class="summary-value text-warning" id="pendingCount">0</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card summary-card">
                <div class="card-body py-3">
                    <div class="summary-label">In Transit</div>
                    <div class="summary-value text-info" id="inTransitCount">0</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card summary-card">
                <div class="card-body py-3">
                    <div class="summary-label">Completed</div>
                    <div class="summary-value text-success" id="completedCount">0</div>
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
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="filterDate" class="form-label">Filter by Transfer Date</label>
                    <input type="date" id="filterDate" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="filterStatus" class="form-label">Filter by Status</label>
                    <select id="filterStatus" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}">{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filterSearch" class="form-label">Search Product or Location</label>
                    <input type="text" id="filterSearch" class="form-control" placeholder="Type product or branch name...">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" id="resetFiltersBtn" class="btn btn-outline-secondary">
                        Clear Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Transfers Table -->
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Transfer List</span>
            <span id="recordsCountLabel" class="text-muted small">Loading...</span>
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
                            <th style="width: 190px;" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="transfersTableBody">
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Loading transfer records...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
