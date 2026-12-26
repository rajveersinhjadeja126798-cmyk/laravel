@extends('layouts.app')

@section('title', 'View Stock Transfer - Stock Transfer Management System')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Transfer Record #{{ $transfer->id }}</h1>
            <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to List
            </a>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Stock Transfer Details</span>
                <span class="badge {{ $transfer->statusBadgeClass() }}">{{ $transfer->status }}</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th class="detail-label table-light">Transfer ID</th>
                            <td>#{{ $transfer->id }}</td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Product</th>
                            <td class="fw-semibold">{{ $transfer->product }}</td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Source Location</th>
                            <td>{{ $transfer->source_location }}</td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Destination Location</th>
                            <td>{{ $transfer->destination_location }}</td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Quantity</th>
                            <td>{{ $transfer->quantity }} unit(s)</td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Transfer Date</th>
                            <td>{{ $transfer->transfer_date->format('M d, Y') }} ({{ $transfer->transfer_date->format('Y-m-d') }})</td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Status</th>
                            <td>
                                <span class="badge {{ $transfer->statusBadgeClass() }}">{{ $transfer->status }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Last Updated</th>
                            <td>{{ $transfer->updated_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2">
                <a href="{{ route('transfers.edit', $transfer) }}" class="btn btn-warning">
                    Edit Record
                </a>
                <form
                    method="POST"
                    action="{{ route('transfers.destroy', $transfer) }}"
                    class="d-inline delete-transfer-form"
                    data-record-label="#{{ $transfer->id }} ({{ $transfer->product }})"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Record</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
