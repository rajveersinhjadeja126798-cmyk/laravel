<?php

namespace Tests\Feature;

use Tests\TestCase;

class TransferPagesTest extends TestCase
{
    public function test_transfers_index_page_renders_successfully(): void
    {
        $response = $this->get(route('transfers.index'));

        $response->assertStatus(200);
        $response->assertSee('Stock Transfer Records');
        $response->assertSee('Filter by Transfer Date');
        $response->assertSee('Filter by Status');
        $response->assertSee('transfers.js');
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

    public function test_transfers_show_page_renders_successfully(): void
    {
        $response = $this->get(route('transfers.show', 1));

        $response->assertStatus(200);
        $response->assertSee('Transfer Record #1');
        $response->assertSee('Stock Transfer Details');
    }

    public function test_transfers_edit_page_renders_successfully(): void
    {
        $response = $this->get(route('transfers.edit', 1));

        $response->assertStatus(200);
        $response->assertSee('Edit Transfer #1');
        $response->assertSee('Update Transfer');
    }

    public function test_non_numeric_transfer_id_returns_404(): void
    {
        $this->get('/transfers/abc')->assertStatus(404);
        $this->get('/transfers/abc/edit')->assertStatus(404);
    }
}
