@extends('layouts.app')

@section('title', 'Edit Stock Transfer - Stock Transfer Management System')

@section('content')
<div class="row justify-content-center" id="transferEditPage">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Edit Transfer #{{ $transferId }}</h1>
            <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to List
            </a>
        </div>

        <div id="notFoundState" class="alert alert-warning d-none" role="alert">
            <h5 class="alert-heading">Record Not Found</h5>
            <p class="mb-2">The stock transfer record <strong>#{{ $transferId }}</strong> could not be found in browser LocalStorage.</p>
            <a href="{{ route('transfers.index') }}" class="btn btn-sm btn-outline-dark">Return to All Transfers</a>
        </div>

        <div class="card" id="editFormCard">
            <div class="card-header bg-white fw-semibold">
                Update Stock Transfer Details
            </div>
            <div class="card-body">
                <div id="formSummaryError" class="alert alert-danger d-none" role="alert"></div>

                <form id="transferForm" data-mode="edit" data-transfer-id="{{ $transferId }}" method="POST" action="{{ route('transfers.show', $transferId) }}" novalidate>
                    @csrf
                    @method('PUT')

                    @include('transfers._form')

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('transfers.show', $transferId) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Transfer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
