<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasirTest extends TestCase
{
    use RefreshDatabase;

    public function test_kasir_hanya_bisa_buka_pesanan_dan_pembayaran(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']), 'web');

        foreach (['admin-dashboard', 'admin-pos.index', 'admin-pesanans.index', 'admin-transaksis.index'] as $route) {
            $this->get(route($route))->assertOk();
        }

        foreach (['admin-produks.index', 'admin-mejas.index', 'admin-members.index', 'admin-rewards.index', 'admin-penukarans.index', 'admin-kasirs.index'] as $route) {
            $this->get(route($route))->assertForbidden();
        }

        $this->get(route('admin-pesanans.index'))
            ->assertSee('Kasir')
            ->assertDontSee(route('admin-produks.index'))
            ->assertDontSee(route('admin-kasirs.index'));
    }

    public function test_admin_mengelola_akun_kasir_dan_kasir_bisa_login(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->post(route('admin-kasirs.store'), ['name' => 'Rina', 'email' => 'rina@kopi.test', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin-kasirs.index'));

        $kasir = User::where('email', 'rina@kopi.test')->firstOrFail();
        $this->assertSame('kasir', $kasir->role);
        $this->get(route('admin-kasirs.index'))->assertSee('Rina');

        // Akun admin tidak bisa diubah lewat menu kasir
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->get(route('admin-kasirs.edit', $admin->id))->assertNotFound();

        $this->post(route('admin-logout'));
        $this->post(route('admin-login.proses'), ['email' => 'rina@kopi.test', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin-dashboard'));
        $this->assertAuthenticatedAs($kasir->fresh(), 'web');
    }
}
