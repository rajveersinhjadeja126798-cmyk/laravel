<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TransferController extends Controller
{
    /**
     * Predefined warehouse, branch, and store locations.
     *
     * @return array<int, string>
     */
    private function getLocations(): array
    {
        return [
            'Main Warehouse',
            'East Warehouse',
            'North Branch',
            'South Branch',
            'City Center Store',
            'West Store',
            'Airport Outlet',
        ];
    }

    /**
     * Allowed transfer status values.
     *
     * @return array<int, string>
     */
    private function getStatuses(): array
    {
        return [
            'Pending',
            'In Transit',
            'Completed',
            'Cancelled',
        ];
    }

    /**
     * Display the stock transfers list page.
     */
    public function index(): View
    {
        return view('transfers.index', [
            'locations' => $this->getLocations(),
            'statuses' => $this->getStatuses(),
        ]);
    }

    /**
     * Show the form for creating a new stock transfer.
     */
    public function create(): View
    {
        return view('transfers.create', [
            'locations' => $this->getLocations(),
            'statuses' => $this->getStatuses(),
        ]);
    }

    /**
     * Display a single stock transfer record.
     */
    public function show(int $id): View
    {
        return view('transfers.show', [
            'transferId' => $id,
        ]);
    }

    /**
     * Show the form for editing an existing stock transfer.
     */
    public function edit(int $id): View
    {
        return view('transfers.edit', [
            'transferId' => $id,
            'locations' => $this->getLocations(),
            'statuses' => $this->getStatuses(),
        ]);
    }
}
