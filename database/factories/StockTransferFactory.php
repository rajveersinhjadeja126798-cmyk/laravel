<?php

namespace Database\Factories;

use App\Models\StockTransfer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockTransfer>
 */
class StockTransferFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $source = fake()->randomElement(StockTransfer::LOCATIONS);
        $destinations = array_values(array_diff(StockTransfer::LOCATIONS, [$source]));

        return [
            'product' => fake()->randomElement([
                'HP LaserJet Toner Cartridge',
                'Wireless Barcode Scanner',
                'USB-C Hub 6-in-1 Adapter',
                'A4 Printing Paper (Box)',
                'POS Thermal Receipt Rolls',
                'LED Monitor 24 Inch',
                'Thermal Shipping Labels',
                'Ethernet Switch 8-Port',
            ]),
            'source_location' => $source,
            'destination_location' => fake()->randomElement($destinations),
            'quantity' => fake()->numberBetween(1, 75),
            'transfer_date' => fake()->dateTimeBetween('-14 days', 'now')->format('Y-m-d'),
            'status' => fake()->randomElement(StockTransfer::STATUSES),
        ];
    }
}
