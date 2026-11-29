@extends('layouts.app')

@section('title', 'Add Stock Transfer - Stock Transfer Management System')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">New Stock Transfer</h1>
            <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to List
            </a>
        </div>

        <div class="card">
            <div class="card-header bg-white fw-semibold">
                Enter Stock Transfer Details
            </div>
            <div class="card-body">
                <div id="formSummaryError" class="alert alert-danger d-none" role="alert"></div>

                <form id="transferForm" data-mode="create" method="POST" action="{{ route('transfers.index') }}" novalidate>
                    @csrf

                    @include('transfers._form')

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('transfers.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Transfer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
