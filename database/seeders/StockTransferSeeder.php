<?php

namespace Database\Seeders;

use App\Models\StockTransfer;
use Illuminate\Database\Seeder;

class StockTransferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (StockTransfer::query()->count() > 0) {
            return;
        }

        $today = now()->startOfDay();

        $records = [
            [
                'product' => 'HP LaserJet Toner Cartridge',
                'source_location' => 'Main Warehouse',
                'destination_location' => 'North Branch',
                'quantity' => 15,
                'transfer_date' => $today->copy()->format('Y-m-d'),
                'status' => 'Pending',
            ],
            [
                'product' => 'Wireless Barcode Scanner',
                'source_location' => 'North Branch',
                'destination_location' => 'West Store',
                'quantity' => 8,
                'transfer_date' => $today->copy()->format('Y-m-d'),
                'status' => 'In Transit',
            ],
            [
                'product' => 'USB-C Hub 6-in-1 Adapter',
                'source_location' => 'East Warehouse',
                'destination_location' => 'City Center Store',
                'quantity' => 30,
                'transfer_date' => $today->copy()->subDay()->format('Y-m-d'),
                'status' => 'In Transit',
            ],
            [
                'product' => 'A4 Printing Paper (Box)',
                'source_location' => 'Main Warehouse',
                'destination_location' => 'South Branch',
                'quantity' => 50,
                'transfer_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'status' => 'Completed',
            ],
            [
                'product' => 'POS Thermal Receipt Rolls',
                'source_location' => 'City Center Store',
                'destination_location' => 'Airport Outlet',
                'quantity' => 40,
                'transfer_date' => $today->copy()->subDays(3)->format('Y-m-d'),
                'status' => 'Cancelled',
            ],
        ];

        foreach ($records as $record) {
            StockTransfer::query()->create($record);
        }
    }
}
