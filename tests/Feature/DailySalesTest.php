<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DailySalesTest extends TestCase
{
    use RefreshDatabase;

    public function test_midnight_in_india_resets_payments_and_preserves_searchable_history(): void
    {
        $this->travelTo(Carbon::parse('2026-12-30 18:29:59', 'UTC'));
        DB::table('sales')->insert([
            'invoice_number' => 'DEMO-30',
            'sale_date' => '2026-12-30',
            'medicine' => 'Sample',
            'quantity' => 2,
            'unit_price' => 25,
            'total_amount' => 50,
            'payment_method' => 'Cash',
        ]);

        $this->get('/')->assertOk()
            ->assertViewHas('today', '2026-12-30')
            ->assertViewHas('payments', fn ($rows) => $rows->sole()->amount == 50);

        $this->travel(2)->seconds();
        $this->get('/')->assertOk()
            ->assertViewHas('today', '2026-12-31')
            ->assertViewHas('summary', fn ($summary) => $summary->invoices === 0)
            ->assertSeeText('No sales today')
            ->assertSeeText('DEMO-30');

        $this->get('/?day=2026-12-30&q=DEMO-30')->assertOk()
            ->assertViewHas('summary', fn ($summary) => $summary->revenue == 50)
            ->assertViewHas('payments', fn ($rows) => $rows->isEmpty())
            ->assertSeeText('DEMO-30');
    }
}
