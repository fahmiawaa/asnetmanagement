<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class InvoiceControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_invoices_index_renders_ok_with_customer_package_and_no_pppoe(): void
    {
        $customer = Customer::factory()->create([
            'pppoe_account_id' => null,
        ]);
        Invoice::factory()->for($customer)->create();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('invoices.index'))
            ->assertOk();
    }

    public function test_invoices_index_renders_ok_when_customer_has_no_internet_package(): void
    {
        $customer = Customer::factory()->create([
            'internet_package_id' => null,
            'pppoe_account_id' => null,
        ]);
        Invoice::factory()->for($customer)->create();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('invoices.index'))
            ->assertOk();
    }

    public function test_invoices_index_renders_ok_when_customer_is_missing(): void
    {
        $customer = Customer::factory()->create();
        Invoice::factory()->for($customer)->create();
        $customer->delete();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('invoices.index'))
            ->assertOk();
    }
}
