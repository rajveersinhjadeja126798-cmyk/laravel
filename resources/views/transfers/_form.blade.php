<div class="row g-3">
    <div class="col-12">
        <label for="product" class="form-label fw-semibold">
            Product Name <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            class="form-control"
            id="product"
            name="product"
            maxlength="120"
            placeholder="e.g., Wireless Barcode Scanner"
            required
        >
        <div class="invalid-feedback" id="productError"></div>
    </div>

    <div class="col-md-6">
        <label for="sourceLocation" class="form-label fw-semibold">
            Source Location <span class="text-danger">*</span>
        </label>
        <select class="form-select" id="sourceLocation" name="source_location" required>
            <option value="">-- Select Source Location --</option>
            @foreach ($locations as $location)
                <option value="{{ $location }}">{{ $location }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback" id="sourceLocationError"></div>
    </div>

    <div class="col-md-6">
        <label for="destinationLocation" class="form-label fw-semibold">
            Destination Location <span class="text-danger">*</span>
        </label>
        <select class="form-select" id="destinationLocation" name="destination_location" required>
            <option value="">-- Select Destination Location --</option>
            @foreach ($locations as $location)
                <option value="{{ $location }}">{{ $location }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback" id="destinationLocationError"></div>
    </div>

    <div class="col-md-4">
        <label for="quantity" class="form-label fw-semibold">
            Quantity <span class="text-danger">*</span>
        </label>
        <input
            type="number"
            class="form-control"
            id="quantity"
            name="quantity"
            min="1"
            step="1"
            placeholder="e.g., 10"
            required
        >
        <div class="invalid-feedback" id="quantityError"></div>
        <div class="form-text">Must be a positive whole number.</div>
    </div>

    <div class="col-md-4">
        <label for="transferDate" class="form-label fw-semibold">
            Transfer Date <span class="text-danger">*</span>
        </label>
        <input
            type="date"
            class="form-control"
            id="transferDate"
            name="transfer_date"
            required
        >
        <div class="invalid-feedback" id="transferDateError"></div>
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label fw-semibold">
            Status <span class="text-danger">*</span>
        </label>
        <select class="form-select" id="status" name="status" required>
            <option value="">-- Select Status --</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}">{{ $status }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback" id="statusError"></div>
    </div>
</div>
