<?php

namespace Tests\Feature;

use App\Models\Erp\ErpInvoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpFinanceCrmContractTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_finance_submenus_have_distinct_forms(): void
    {
        $this->actingAs($this->admin)->get(url('/finance/invoices/create'))
            ->assertOk()
            ->assertSee('No. Invoice')
            ->assertDontSee('Ref. Invoice');

        $this->actingAs($this->admin)->get(url('/finance/payments/create'))
            ->assertOk()
            ->assertSee('Ref. Invoice')
            ->assertSee('Metode');

        $this->actingAs($this->admin)->get(url('/finance/cash-bank/create'))
            ->assertOk()
            ->assertSee('Rekening')
            ->assertSee('Jenis');

        $this->actingAs($this->admin)->get(url('/finance/expenses/create'))
            ->assertOk()
            ->assertSee('Penerima')
            ->assertSee('Kategori');

        $this->actingAs($this->admin)->get(url('/finance/reimbursements/create'))
            ->assertOk()
            ->assertSee('Karyawan')
            ->assertSee('Tanggal Klaim');

        $this->actingAs($this->admin)->get(url('/finance/tax/create'))
            ->assertOk()
            ->assertSee('Jenis Pajak')
            ->assertSee('Dasar Pajak');
    }

    public function test_crm_submenus_have_distinct_forms(): void
    {
        $this->actingAs($this->admin)->get(url('/crm/clients/create'))
            ->assertOk()
            ->assertSee('Tipe Klien')
            ->assertDontSee('Probabilitas');

        $this->actingAs($this->admin)->get(url('/crm/leads/create'))
            ->assertOk()
            ->assertSee('Sumber')
            ->assertSee('Estimasi Nilai');

        $this->actingAs($this->admin)->get(url('/crm/opportunities/create'))
            ->assertOk()
            ->assertSee('Probabilitas')
            ->assertSee('Perkiraan Closing');

        $this->actingAs($this->admin)->get(url('/crm/activities/create'))
            ->assertOk()
            ->assertSee('Jenis')
            ->assertSee('Hasil');

        $this->actingAs($this->admin)->get(url('/crm/quotations/create'))
            ->assertOk()
            ->assertSee('No. Penawaran')
            ->assertSee('Berlaku Sampai');

        $this->actingAs($this->admin)->get(url('/crm/targets/create'))
            ->assertOk()
            ->assertSee('Target')
            ->assertSee('Tercapai');
    }

    public function test_contract_submenus_have_distinct_forms(): void
    {
        $this->actingAs($this->admin)->get(url('/contract/contracts/create'))
            ->assertOk()
            ->assertSee('Nilai Kontrak')
            ->assertSee('Retensi (%)');

        $this->actingAs($this->admin)->get(url('/contract/addendums/create'))
            ->assertOk()
            ->assertSee('No. Addendum')
            ->assertSee('Perubahan Nilai');

        $this->actingAs($this->admin)->get(url('/contract/milestones/create'))
            ->assertOk()
            ->assertSee('Nama Milestone')
            ->assertSee('Jatuh Tempo');

        $this->actingAs($this->admin)->get(url('/contract/guarantees/create'))
            ->assertOk()
            ->assertSee('Bank Penerbit')
            ->assertSee('No. Jaminan');

        $this->actingAs($this->admin)->get(url('/contract/obligations/create'))
            ->assertOk()
            ->assertSee('Penanggung Jawab')
            ->assertSee('Jatuh Tempo');
    }

    public function test_finance_records_are_isolated_per_submenu(): void
    {
        ErpInvoice::create([
            'code' => 'FIN-INVO-202612-9999',
            'title' => 'Invoice Unik Finance',
            'client_name' => 'Pemda Uji',
            'status' => 'sent',
        ]);

        $this->actingAs($this->admin)->get(url('/finance/invoices'))
            ->assertOk()
            ->assertSee('Invoice Unik Finance');

        $this->actingAs($this->admin)->get(url('/finance/payments'))
            ->assertOk()
            ->assertDontSee('Invoice Unik Finance');
    }
}
