@extends('layouts.app')

@section('title', 'View Stock Transfer - Stock Transfer Management System')

@section('content')
<div class="row justify-content-center" id="transferDetailPage" data-transfer-id="{{ $transferId }}">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Transfer Record #{{ $transferId }}</h1>
            <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to List
            </a>
        </div>

        <div id="notFoundState" class="alert alert-warning d-none" role="alert">
            <h5 class="alert-heading">Record Not Found</h5>
            <p class="mb-2">The stock transfer record <strong>#{{ $transferId }}</strong> could not be found in browser LocalStorage.</p>
            <a href="{{ route('transfers.index') }}" class="btn btn-sm btn-outline-dark">Return to All Transfers</a>
        </div>

        <div class="card d-none" id="detailCard">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Stock Transfer Details</span>
                <span id="detailStatusBadge"></span>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th class="detail-label table-light">Transfer ID</th>
                            <td id="detailId"></td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Product</th>
                            <td id="detailProduct"></td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Source Location</th>
                            <td id="detailSource"></td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Destination Location</th>
                            <td id="detailDestination"></td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Quantity</th>
                            <td id="detailQuantity"></td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Transfer Date</th>
                            <td id="detailDate"></td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Status</th>
                            <td id="detailStatus"></td>
                        </tr>
                        <tr>
                            <th class="detail-label table-light">Last Updated</th>
                            <td id="detailUpdatedAt"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2">
                <a href="{{ route('transfers.edit', $transferId) }}" class="btn btn-warning">
                    Edit Record
                </a>
                <button type="button" id="detailDeleteBtn" class="btn btn-danger">
                    Delete Record
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
