<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_admin_does_not_see_network_or_infrastructure_menus(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('invoices.index'))
            ->assertOk()
            ->assertDontSee('Infrastruktur')
            ->assertDontSee('Akun PPPoE')
            ->assertDontSee('ONT Devices')
            ->assertDontSee('Topologi PON')
            ->assertDontSee('Perangkat MikroTik')
            ->assertDontSee('Log Isolasi')
            ->assertDontSee('GenieACS')
            ->assertDontSee('Paket Internet')
            ->assertDontSee('Manajemen User')
            ->assertSee('Laporan Billing');
    }

    public function test_owner_sees_network_and_infrastructure_menus(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->get(route('invoices.index'))
            ->assertOk()
            ->assertSee('Infrastruktur')
            ->assertSee('Akun PPPoE')
            ->assertSee('Topologi PON')
            ->assertSee('GenieACS')
            ->assertSee('Paket Internet')
            ->assertSee('Manajemen User');
    }

    public function test_technician_sees_network_but_not_infrastructure_menus(): void
    {
        $teknisi = User::factory()->create(['role' => 'teknisi']);

        Http::preventStrayRequests();
        Http::fake();

        $this->actingAs($teknisi)
            ->get(route('network.topology'))
            ->assertOk()
            ->assertSee('Akun PPPoE')
            ->assertSee('Topologi PON')
            ->assertDontSee('Infrastruktur')
            ->assertDontSee('GenieACS')
            ->assertDontSee('Paket Internet')
            ->assertDontSee('Manajemen User');
    }
}
