@php
    $transfer = $transfer ?? null;
    $selectedSource = old('source_location', $transfer?->source_location);
    $selectedDestination = old('destination_location', $transfer?->destination_location);
    $defaultDate = $transfer?->transfer_date?->format('Y-m-d') ?? now()->format('Y-m-d');
    $selectedStatus = old('status', $transfer?->status ?? 'Pending');
@endphp

<div class="row g-3">
    <div class="col-12">
        <label for="product" class="form-label fw-semibold">
            Product Name <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            class="form-control @error('product') is-invalid @enderror"
            id="product"
            name="product"
            maxlength="120"
            value="{{ old('product', $transfer?->product) }}"
            placeholder="e.g., Wireless Barcode Scanner"
            required
        >
        @error('product')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="sourceLocation" class="form-label fw-semibold">
            Source Location <span class="text-danger">*</span>
        </label>
        <select
            class="form-select @error('source_location') is-invalid @enderror"
            id="sourceLocation"
            name="source_location"
            required
        >
            <option value="">-- Select Source Location --</option>
            @foreach ($locations as $location)
                <option value="{{ $location }}" @selected($selectedSource === $location)>{{ $location }}</option>
            @endforeach
        </select>
        @error('source_location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="destinationLocation" class="form-label fw-semibold">
            Destination Location <span class="text-danger">*</span>
        </label>
        <select
            class="form-select @error('destination_location') is-invalid @enderror"
            id="destinationLocation"
            name="destination_location"
            required
        >
            <option value="">-- Select Destination Location --</option>
            @foreach ($locations as $location)
                <option value="{{ $location }}" @selected($selectedDestination === $location)>{{ $location }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback" id="destinationLocationError">
            @error('destination_location'){{ $message }}@enderror
        </div>
    </div>

    <div class="col-md-4">
        <label for="quantity" class="form-label fw-semibold">
            Quantity <span class="text-danger">*</span>
        </label>
        <input
            type="number"
            class="form-control @error('quantity') is-invalid @enderror"
            id="quantity"
            name="quantity"
            min="1"
            step="1"
            value="{{ old('quantity', $transfer?->quantity) }}"
            placeholder="e.g., 10"
            required
        >
        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Must be a positive whole number.</div>
    </div>

    <div class="col-md-4">
        <label for="transferDate" class="form-label fw-semibold">
            Transfer Date <span class="text-danger">*</span>
        </label>
        <input
            type="date"
            class="form-control @error('transfer_date') is-invalid @enderror"
            id="transferDate"
            name="transfer_date"
            value="{{ old('transfer_date', $defaultDate) }}"
            required
        >
        @error('transfer_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label fw-semibold">
            Status <span class="text-danger">*</span>
        </label>
        <select
            class="form-select @error('status') is-invalid @enderror"
            id="status"
            name="status"
            required
        >
            <option value="">-- Select Status --</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
