<?php

namespace Tests\Feature;

use App\Models\StockTransfer;
use Database\Seeders\StockTransferSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransferPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfers_index_page_displays_database_records_and_summary_counts(): void
    {
        $pending = StockTransfer::factory()->create([
            'product' => 'Barcode Scanner Pro',
            'status' => 'Pending',
        ]);
        $completed = StockTransfer::factory()->create([
            'product' => 'Thermal Paper Pack',
            'status' => 'Completed',
        ]);

        $response = $this->get(route('transfers.index'));

        $response->assertStatus(200);
        $response->assertSee('Stock Transfer Records');
        $response->assertSee($pending->product);
        $response->assertSee($completed->product);
        $response->assertViewHas('counts', [
            'total' => 2,
            'pending' => 1,
            'in_transit' => 0,
            'completed' => 1,
        ]);
    }

    public function test_transfers_index_filters_by_date_status_and_search(): void
    {
        StockTransfer::factory()->create([
            'product' => 'Office Laser Printer',
            'source_location' => 'Main Warehouse',
            'destination_location' => 'North Branch',
            'transfer_date' => '2026-12-20',
            'status' => 'Pending',
        ]);
        StockTransfer::factory()->create([
            'product' => 'USB Mouse Bundle',
            'source_location' => 'East Warehouse',
            'destination_location' => 'West Store',
            'transfer_date' => '2026-12-21',
            'status' => 'Completed',
        ]);

        $byDate = $this->get(route('transfers.index', ['transfer_date' => '2026-12-20']));
        $byDate->assertStatus(200)
            ->assertSee('Office Laser Printer')
            ->assertDontSee('USB Mouse Bundle');

        $byStatus = $this->get(route('transfers.index', ['status' => 'Completed']));
        $byStatus->assertStatus(200)
            ->assertSee('USB Mouse Bundle')
            ->assertDontSee('Office Laser Printer');

        $bySearch = $this->get(route('transfers.index', ['search' => 'East Warehouse']));
        $bySearch->assertStatus(200)
            ->assertSee('USB Mouse Bundle')
            ->assertDontSee('Office Laser Printer');
    }

    public function test_transfers_create_page_renders_blade_form(): void
    {
        $response = $this->get(route('transfers.create'));

        $response->assertStatus(200);
        $response->assertSee('New Stock Transfer');
        $response->assertSee('Product Name');
        $response->assertSee('Source Location');
        $response->assertSee('Destination Location');
        $response->assertSee('Quantity');
        $response->assertSee('Transfer Date');
        $response->assertSee('Status');
        $response->assertSee('Main Warehouse');
    }

    public function test_store_creates_stock_transfer_record_in_database(): void
    {
        $payload = [
            'product' => 'Wireless Keyboard Kit',
            'source_location' => 'Main Warehouse',
            'destination_location' => 'South Branch',
            'quantity' => 25,
            'transfer_date' => '2026-12-23',
            'status' => 'In Transit',
        ];

        $response = $this->post(route('transfers.store'), $payload);

        $response->assertRedirect(route('transfers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('stock_transfers', [
            'product' => 'Wireless Keyboard Kit',
            'source_location' => 'Main Warehouse',
            'destination_location' => 'South Branch',
            'quantity' => 25,
            'status' => 'In Transit',
        ]);

        $saved = StockTransfer::query()->where('product', 'Wireless Keyboard Kit')->firstOrFail();
        $this->assertSame('2026-12-23', $saved->transfer_date->toDateString());
    }

    public function test_store_validates_positive_quantity_and_distinct_locations(): void
    {
        $basePayload = [
            'product' => 'Label Maker',
            'source_location' => 'Main Warehouse',
            'destination_location' => 'Main Warehouse',
            'quantity' => 0,
            'transfer_date' => '2026-12-23',
            'status' => 'Pending',
        ];

        $this->post(route('transfers.store'), $basePayload)
            ->assertSessionHasErrors(['destination_location', 'quantity']);

        $this->post(route('transfers.store'), [
            ...$basePayload,
            'destination_location' => 'West Store',
            'quantity' => -4,
        ])->assertSessionHasErrors(['quantity']);

        $this->post(route('transfers.store'), [
            ...$basePayload,
            'destination_location' => 'West Store',
            'quantity' => '2.5',
        ])->assertSessionHasErrors(['quantity']);

        $this->assertDatabaseCount('stock_transfers', 0);
    }

    public function test_show_and_edit_display_existing_database_record(): void
    {
        $transfer = StockTransfer::factory()->create([
            'product' => 'POS Cash Drawer',
            'source_location' => 'East Warehouse',
            'destination_location' => 'Airport Outlet',
            'quantity' => 12,
            'transfer_date' => '2026-12-19',
            'status' => 'Pending',
        ]);

        $this->get(route('transfers.show', $transfer))
            ->assertStatus(200)
            ->assertSee("Transfer Record #{$transfer->id}")
            ->assertSee('POS Cash Drawer')
            ->assertSee('12 unit(s)');

        $this->get(route('transfers.edit', $transfer))
            ->assertStatus(200)
            ->assertSee("Edit Transfer #{$transfer->id}")
            ->assertSee('POS Cash Drawer')
            ->assertSee('Update Transfer');
    }

    public function test_update_modifies_database_record_and_validates_inputs(): void
    {
        $transfer = StockTransfer::factory()->create([
            'product' => 'Old Product Name',
            'source_location' => 'Main Warehouse',
            'destination_location' => 'North Branch',
            'quantity' => 10,
            'status' => 'Pending',
        ]);

        $this->put(route('transfers.update', $transfer), [
            'product' => 'Updated Product Name',
            'source_location' => 'Main Warehouse',
            'destination_location' => 'Main Warehouse',
            'quantity' => 0,
            'transfer_date' => '2026-12-23',
            'status' => 'Completed',
        ])->assertSessionHasErrors(['destination_location', 'quantity']);

        $updatedPayload = [
            'product' => 'Updated Product Name',
            'source_location' => 'North Branch',
            'destination_location' => 'City Center Store',
            'quantity' => 18,
            'transfer_date' => '2026-12-23',
            'status' => 'Completed',
        ];

        $this->put(route('transfers.update', $transfer), $updatedPayload)
            ->assertRedirect(route('transfers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('stock_transfers', [
            'id' => $transfer->id,
            'product' => 'Updated Product Name',
            'source_location' => 'North Branch',
            'destination_location' => 'City Center Store',
            'quantity' => 18,
            'status' => 'Completed',
        ]);

        $transfer->refresh();
        $this->assertSame('2026-12-23', $transfer->transfer_date->toDateString());
    }

    public function test_destroy_deletes_record_from_database(): void
    {
        $transfer = StockTransfer::factory()->create();

        $this->delete(route('transfers.destroy', $transfer))
            ->assertRedirect(route('transfers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('stock_transfers', [
            'id' => $transfer->id,
        ]);
    }

    public function test_missing_or_non_numeric_transfer_id_returns_404(): void
    {
        $this->get('/transfers/abc')->assertStatus(404);
        $this->get('/transfers/abc/edit')->assertStatus(404);
        $this->get('/transfers/99999')->assertStatus(404);
    }

    public function test_seeder_populates_sample_records_once(): void
    {
        $this->seed(StockTransferSeeder::class);
        $this->assertDatabaseCount('stock_transfers', 5);

        $this->seed(StockTransferSeeder::class);
        $this->assertDatabaseCount('stock_transfers', 5);
    }
}
