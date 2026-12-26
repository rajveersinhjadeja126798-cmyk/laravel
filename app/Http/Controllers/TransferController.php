<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockTransferRequest;
use App\Models\StockTransfer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransferController extends Controller
{
    /**
     * Display the stock transfers list page with optional filters.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['transfer_date', 'status', 'search']);

        $summary = StockTransfer::query()
            ->selectRaw(
                'COUNT(*) as total, '
                ."SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_count, "
                ."SUM(CASE WHEN status = 'In Transit' THEN 1 ELSE 0 END) as in_transit_count, "
                ."SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_count"
            )
            ->first();

        $transfers = StockTransfer::query()
            ->filter($filters)
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('transfers.index', [
            'transfers' => $transfers,
            'statuses' => StockTransfer::STATUSES,
            'filters' => [
                'transfer_date' => $filters['transfer_date'] ?? '',
                'status' => $filters['status'] ?? '',
                'search' => $filters['search'] ?? '',
            ],
            'counts' => [
                'total' => (int) ($summary->total ?? 0),
                'pending' => (int) ($summary->pending_count ?? 0),
                'in_transit' => (int) ($summary->in_transit_count ?? 0),
                'completed' => (int) ($summary->completed_count ?? 0),
            ],
        ]);
    }

    /**
     * Show the form for creating a new stock transfer.
     */
    public function create(): View
    {
        return view('transfers.create', [
            'locations' => StockTransfer::LOCATIONS,
            'statuses' => StockTransfer::STATUSES,
        ]);
    }

    /**
     * Store a newly created stock transfer in the database.
     */
    public function store(StockTransferRequest $request): RedirectResponse
    {
        $transfer = StockTransfer::query()->create($request->validated());

        return redirect()
            ->route('transfers.index')
            ->with('success', "Stock transfer #{$transfer->id} created successfully.");
    }

    /**
     * Display a single stock transfer record.
     */
    public function show(StockTransfer $transfer): View
    {
        return view('transfers.show', [
            'transfer' => $transfer,
        ]);
    }

    /**
     * Show the form for editing an existing stock transfer.
     */
    public function edit(StockTransfer $transfer): View
    {
        return view('transfers.edit', [
            'transfer' => $transfer,
            'locations' => StockTransfer::LOCATIONS,
            'statuses' => StockTransfer::STATUSES,
        ]);
    }

    /**
     * Update an existing stock transfer in the database.
     */
    public function update(StockTransferRequest $request, StockTransfer $transfer): RedirectResponse
    {
        $transfer->update($request->validated());

        return redirect()
            ->route('transfers.index')
            ->with('success', "Stock transfer #{$transfer->id} updated successfully.");
    }

    /**
     * Remove a stock transfer from the database.
     */
    public function destroy(StockTransfer $transfer): RedirectResponse
    {
        $transferId = $transfer->id;
        $transfer->delete();

        return redirect()
            ->route('transfers.index')
            ->with('success', "Stock transfer #{$transferId} was deleted.");
    }
}
