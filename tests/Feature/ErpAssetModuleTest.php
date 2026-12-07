<?php

namespace Tests\Feature;

use App\Models\Erp\ErpAsset;
use App\Models\Erp\ErpAssetCategory;
use App\Models\Erp\ErpAssetLocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpAssetModuleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_each_asset_submenu_has_its_own_content(): void
    {
        $this->actingAs($this->admin)->get(url('/asset/assets'))
            ->assertOk()
            ->assertSee('Nama Aset')
            ->assertSee('Serial Number');

        $this->actingAs($this->admin)->get(url('/asset/assets/create'))
            ->assertOk()
            ->assertSee('Merk')
            ->assertSee('Serial Number')
            ->assertDontSee('Lokasi Asal')
            ->assertDontSee('Seat Terpakai');

        $this->actingAs($this->admin)->get(url('/asset/mutations/create'))
            ->assertOk()
            ->assertSee('Lokasi Asal')
            ->assertSee('PIC Asal')
            ->assertSee('PIC Tujuan')
            ->assertDontSee('Merk');

        $this->actingAs($this->admin)->get(url('/asset/maintenance/create'))
            ->assertOk()
            ->assertSee('Jadwal')
            ->assertSee('Vendor / Teknisi')
            ->assertDontSee('Lokasi Asal');

        $this->actingAs($this->admin)->get(url('/asset/licenses/create'))
            ->assertOk()
            ->assertSee('Seat Terpakai')
            ->assertSee('Berlaku Sampai')
            ->assertDontSee('Lokasi Asal');

        $this->actingAs($this->admin)->get(url('/asset/opname/create'))
            ->assertOk()
            ->assertSee('Periode')
            ->assertSee('Mulai')
            ->assertDontSee('Merk');

        $this->actingAs($this->admin)->get(url('/asset/disposal/create'))
            ->assertOk()
            ->assertSee('Metode')
            ->assertSee('Nilai Jual')
            ->assertDontSee('Seat Terpakai');

        $this->actingAs($this->admin)->get(url('/asset/master'))
            ->assertOk()
            ->assertSee('Kategori Aset')
            ->assertSee('Lokasi Aset');

        $this->actingAs($this->admin)->get(url('/asset/reports'))
            ->assertOk()
            ->assertSee('Laporan Aset')
            ->assertSee('Rekap per Halaman');
    }

    public function test_asset_data_is_isolated_per_submenu(): void
    {
        ErpAsset::create([
            'code' => 'ASS-ASSE-202612-9999',
            'kind' => 'asset',
            'name' => 'Laptop Unik Asset',
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->get(url('/asset/assets'))
            ->assertOk()
            ->assertSee('Laptop Unik Asset');

        $this->actingAs($this->admin)->get(url('/asset/mutations'))
            ->assertOk()
            ->assertDontSee('Laptop Unik Asset');
    }

    public function test_asset_master_can_manage_categories_and_locations(): void
    {
        $this->actingAs($this->admin)
            ->post(route('erp.asset.master.category.store'), [
                'name' => 'Perangkat Jaringan',
                'type' => 'network',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('erp_asset_categories', ['name' => 'Perangkat Jaringan']);

        $this->actingAs($this->admin)
            ->post(route('erp.asset.master.location.store'), [
                'name' => 'Gudang Pusat',
                'type' => 'warehouse',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('erp_asset_locations', ['name' => 'Gudang Pusat']);

        $this->actingAs($this->admin)->get(url('/asset/master'))
            ->assertOk()
            ->assertSee('Perangkat Jaringan')
            ->assertSee('Gudang Pusat');
    }
}
