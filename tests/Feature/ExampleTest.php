<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Root URL redirects to the stock transfers index page.
     */
    public function test_root_redirects_to_transfers_index(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('transfers.index'));
    }
}
