@extends('layouts.app')

@section('title', 'Edit Stock Transfer - Stock Transfer Management System')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Edit Transfer #{{ $transfer->id }}</h1>
            <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to List
            </a>
        </div>

        <div class="card">
            <div class="card-header bg-white fw-semibold">
                Update Stock Transfer Details
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        Please fix the highlighted fields below before saving.
                    </div>
                @endif

                <form id="transferForm" method="POST" action="{{ route('transfers.update', $transfer) }}">
                    @csrf
                    @method('PUT')

                    @include('transfers._form', ['transfer' => $transfer])

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('transfers.show', $transfer) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Transfer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
