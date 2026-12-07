<?php

namespace Tests\Feature;

use App\Models\Erp\ErpDeliveryRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpOperationsModulesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_logistics_submenus_have_distinct_forms(): void
    {
        $this->actingAs($this->admin)->get(url('/logistics/requests/create'))
            ->assertOk()
            ->assertSee('Tujuan Pengiriman')
            ->assertDontSee('No. Resi');

        $this->actingAs($this->admin)->get(url('/logistics/delivery-orders/create'))
            ->assertOk()
            ->assertSee('No. Resi')
            ->assertSee('Kurir / Ekspedisi')
            ->assertDontSee('Tujuan Pengiriman');

        $this->actingAs($this->admin)->get(url('/logistics/bast/create'))
            ->assertOk()
            ->assertSee('Jabatan Penerima')
            ->assertSee('Ref. Surat Jalan');

        $this->actingAs($this->admin)->get(url('/logistics/returns/create'))
            ->assertOk()
            ->assertSee('Alasan Retur');

        $this->actingAs($this->admin)->get(url('/logistics/tracking/create'))
            ->assertOk()
            ->assertSee('Lokasi Terakhir');

        $this->actingAs($this->admin)->get(url('/logistics/master/create'))
            ->assertOk()
            ->assertSee('Nama Kurir')
            ->assertSee('URL Tracking');
    }

    public function test_correspondence_submenus_have_distinct_forms(): void
    {
        $this->actingAs($this->admin)->get(url('/correspondence/outgoing/create'))
            ->assertOk()
            ->assertSee('Isi Surat')
            ->assertDontSee('Ringkasan');

        $this->actingAs($this->admin)->get(url('/correspondence/incoming/create'))
            ->assertOk()
            ->assertSee('Ringkasan')
            ->assertSee('No. Register');

        $this->actingAs($this->admin)->get(url('/correspondence/regional/create'))
            ->assertOk()
            ->assertSee('OPD / Dinas')
            ->assertSee('Maksud / Tujuan');

        $this->actingAs($this->admin)->get(url('/correspondence/dispositions/create'))
            ->assertOk()
            ->assertSee('Batas Waktu')
            ->assertSee('Instruksi');

        $this->actingAs($this->admin)->get(url('/correspondence/templates/create'))
            ->assertOk()
            ->assertSee('Template Isi');

        $this->actingAs($this->admin)->get(url('/correspondence/archive/create'))
            ->assertOk()
            ->assertSee('Retensi Sampai');
    }

    public function test_procurement_submenus_have_distinct_forms(): void
    {
        $this->actingAs($this->admin)->get(url('/procurement/requests/create'))
            ->assertOk()
            ->assertSee('Estimasi Nilai')
            ->assertDontSee('Harga Satuan');

        $this->actingAs($this->admin)->get(url('/procurement/rfq/create'))
            ->assertOk()
            ->assertSee('Jumlah Vendor')
            ->assertSee('Batas Penawaran');

        $this->actingAs($this->admin)->get(url('/procurement/purchase-orders/create'))
            ->assertOk()
            ->assertSee('Harga Satuan')
            ->assertSee('Estimasi Tiba');

        $this->actingAs($this->admin)->get(url('/procurement/receipts/create'))
            ->assertOk()
            ->assertSee('Ref. PO')
            ->assertSee('Diterima Oleh');

        $this->actingAs($this->admin)->get(url('/procurement/invoices/create'))
            ->assertOk()
            ->assertSee('No. Invoice')
            ->assertSee('Jatuh Tempo');

        $this->actingAs($this->admin)->get(url('/procurement/vendors/create'))
            ->assertOk()
            ->assertSee('NPWP')
            ->assertSee('Kontak Person');

        $this->actingAs($this->admin)->get(url('/procurement/vendor-evaluations/create'))
            ->assertOk()
            ->assertSee('Skor Kualitas')
            ->assertSee('Skor Pengiriman');
    }

    public function test_logistics_records_are_isolated_per_submenu(): void
    {
        ErpDeliveryRequest::create([
            'code' => 'LOG-REQU-202612-9999',
            'title' => 'Permintaan Unik Logistik',
            'destination' => 'Kabupaten Uji',
            'status' => 'draft',
        ]);

        $this->actingAs($this->admin)->get(url('/logistics/requests'))
            ->assertOk()
            ->assertSee('Permintaan Unik Logistik');

        $this->actingAs($this->admin)->get(url('/logistics/delivery-orders'))
            ->assertOk()
            ->assertDontSee('Permintaan Unik Logistik');
    }
}
