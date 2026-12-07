# PRD — Keuangan, Invoice & Piutang

| Field | Nilai |
| --- | --- |
| Kode modul | `finance` |
| Prefix URL | `/finance` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P1 |
| Pemilik | Finance Officer / Direksi |
| Dependensi | Contract, Project Management, Procurement, Approval Workflow |

---

## 1. Latar Belakang

Pendapatan RST berasal dari kontrak proyek daerah yang dibayar bertahap
(termin/milestone). Biaya muncul dari pengadaan, perjalanan dinas, gaji, dan
operasional. Saat ini penagihan dan pemantauan piutang cenderung manual,
sehingga:

- Termin yang jatuh tempo terlewat.
- Status pembayaran klien tidak real-time.
- Kesulitan menghitung profitabilitas proyek.
- Pajak dan retensi tidak terpantau.
- Rekonsiliasi kas/bank memakan waktu.

Modul Keuangan menyatukan invoice, piutang, pembayaran, kas/bank, dan pajak,
serta menghubungkannya ke kontrak dan proyek.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Percepatan penagihan | Waktu BAST → invoice < 3 hari kerja |
| Pengurangan piutang macet | AR > 90 hari turun 50% |
| Akurasi tagihan | 0 invoice tanpa rujukan kontrak/milestone |
| Profitabilitas | 100% proyek punya laporan laba-rugi |
| Rekonsiliasi | Selisih kas/bank < 0.1% per bulan |

---

## 3. Ruang Lingkup

### In-scope

- Master klien penagihan, termin, dan syarat pembayaran.
- Invoice (DP, termin, final), kuitansi, nota kredit.
- Faktur pajak (PPN/PPh) dan retensi.
- Piutang (AR) & aging.
- Pembayaran masuk (collection) & alokasi ke invoice.
- Kas & bank, transfer, rekonsiliasi.
- Pengeluaran & reimbursement (lihat juga Payroll/Klaim).
- Jurnal sederhana & laporan keuangan.
- Anggaran & realisasi per proyek.

### Out-of-scope

- Akuntansi double-entry lengkap dengan COA kompleks (fase lanjutan).
- Integrasi langsung core banking / e-Faktur (fase lanjutan).
- Payroll detail (dikelola modul Payroll).

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Finance Officer | `finance` | CRUD invoice, AR, kas/bank, pajak |
| Direksi | `direksi` | Approval & view semua |
| Manager/PM | `manager`, `project_manager` | Lihat biaya & profitabilitas proyek |
| Auditor | `auditor` | Read-only |
| Staff | `staff` | Lihat reimbursement/klaim sendiri |

Permission: `erp.finance.invoices`, `erp.finance.receivables`,
`erp.finance.payments`, `erp.finance.cash-bank`, `erp.finance.tax`,
`erp.finance.expenses`, `erp.finance.reports`.

---

## 5. Alur Bisnis

### Penagihan proyek

```text
Kontrak disetujui (milestone/termin)
        ↓
BAST / progres milestone terverifikasi
        ↓
Buat Invoice (nomor otomatis, pajak, retensi)
        ↓
Approval & kirim ke klien
        ↓
Pembayaran masuk ──► Alokasi ke invoice ──► Kuitansi
        ↓
Update AR & status kontrak
```

### Pengeluaran

```text
Pengajuan biaya (perjalanan/operasional/procurement)
        ↓
Approval berjenjang
        ↓
Pembayaran / reimbursement
        ↓
Catat ke kas/bank & proyek
```

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| FIN-01 | Invoice | Saya bisa membuat invoice dari milestone kontrak/proyek. | Must |
| FIN-02 | Penomoran | Invoice memiliki nomor unik otomatis. | Must |
| FIN-03 | Pajak & retensi | Saya bisa menambahkan PPN/PPh dan retensi pada invoice. | Must |
| FIN-04 | Approval invoice | Invoice melewati approval sebelum dikirim. | Must |
| FIN-05 | Kirim invoice | Invoice dapat dikirim via email dan dicetak PDF. | Must |
| FIN-06 | Pembayaran masuk | Saya bisa mencatat pembayaran dan mengalokasikannya ke invoice. | Must |
| FIN-07 | Piutang & aging | Saya bisa melihat piutang per klien dan umur piutang. | Must |
| FIN-08 | Nota kredit | Saya bisa membuat nota kredit/koreksi invoice. | Should |
| FIN-09 | Kas & bank | Saya bisa mencatat transaksi kas/bank dan transfer. | Must |
| FIN-10 | Rekonsiliasi | Saya bisa merekonsiliasi mutasi bank dengan transaksi sistem. | Should |
| FIN-11 | Pengeluaran | Saya bisa mencatat biaya operasional & proyek. | Must |
| FIN-12 | Reimbursement | Staff dapat mengajukan reimbursement dengan bukti. | Should |
| FIN-13 | Profitabilitas | Saya bisa melihat pendapatan vs biaya per proyek. | Must |
| FIN-14 | Jurnal | Sistem menghasilkan jurnal sederhana per transaksi. | Could |
| FIN-15 | Laporan keuangan | Neraca saldo, arus kas, laba-rugi ringkas. | Should |

---

## 7. Struktur Menu

```text
Keuangan
├── Dashboard Keuangan
├── Invoice
│   ├── Semua Invoice
│   ├── Draft
│   ├── Terkirim
│   └── Lunas
├── Piutang (AR)
│   └── Aging
├── Pembayaran Masuk
├── Kas & Bank
├── Pengeluaran
├── Reimbursement
├── Pajak & Retensi
├── Rekonsiliasi
├── Master
│   └── Syarat Pembayaran
└── Laporan
```

---

## 8. Model Data

### `invoices`
`id, document_number, type (dp|termin|final|other), client_id, contract_id,
project_id, milestone_id, invoice_date, due_date, currency, subtotal, discount,
tax_type, tax_rate, tax_amount, retention_rate, retention_amount, total,
paid_amount, balance, status (draft|waiting_approval|approved|sent|partial|paid|
overdue|cancelled), notes, attachment_path, created_by, approval_request_id,
timestamps, deleted_at`

### `invoice_items`
`id, invoice_id, description, qty, unit_price, discount, tax, subtotal`

### `payments`
`id, document_number, client_id, invoice_id, payment_date, amount, method
(transfer|cash|cheque), bank_account_id, reference_number, proof_path, notes,
created_by, timestamps`

### `payment_allocations`
`id, payment_id, invoice_id, amount`

### `bank_accounts`
`id, name, bank_name, account_number_encrypted, branch, currency, opening_balance,
current_balance, is_active, timestamps`

### `cash_transactions`
`id, type (in|out|transfer), bank_account_id, target_bank_account_id,
date, amount, category, description, reference_type, reference_id,
attachment_path, created_by, timestamps`

### `expenses`
`id, document_number, project_id, department_id, category, date, amount, tax,
description, payee, status (draft|submitted|approved|paid|rejected),
approval_request_id, attachment_path, created_by, timestamps`

### `reimbursements`
`id, document_number, user_id, project_id, date, category, amount,
description, status (draft|submitted|approved|paid|rejected),
approval_request_id, attachments (json), timestamps`

### `tax_records`
`id, invoice_id, tax_type (ppn|pph21|pph23|pph4), tax_rate, taxable_amount,
tax_amount, period, status (draft|reported|paid), reference_number, timestamps`

### `retentions`
`id, contract_id, invoice_id, retention_rate, amount, released_at, status`

### `receivables_snapshots`
`id, client_id, period, total_invoice, total_paid, total_outstanding,
bucket_0_30, bucket_31_60, bucket_61_90, bucket_90_plus, created_at`

---

## 9. Status & Lifecycle

| Entitas | Alur |
| --- | --- |
| Invoice | draft → waiting_approval → approved → sent → partial → paid (atau overdue/cancelled) |
| Pembayaran | recorded → allocated → verified |
| Pengeluaran | draft → submitted → approved → paid (atau rejected) |
| Reimbursement | draft → submitted → approved → paid (atau rejected) |
| Pajak | draft → reported → paid |

---

## 10. Aturan Bisnis & Validasi

1. Invoice harus terhubung ke kontrak/proyek (kecuali invoice non-proyek).
2. Total invoice tidak boleh melebihi nilai milestone/termin yang tersedia.
3. Invoice yang sudah dibayar tidak dapat diubah nominal; koreksi via nota
   kredit.
4. Alokasi pembayaran tidak boleh melebihi saldo invoice.
5. Pembayaran masuk mengurangi saldo invoice dan AR secara atomik.
6. Pajak dihitung otomatis dari tarif; dapat di-override dengan alasan.
7. Retensi dipotong sesuai kontrak dan dilepas sesuai ketentuan.
8. Pengeluaran di atas ambang wajib approval Direksi.
9. Semua transaksi kas/bank wajib memiliki kategori dan bukti.
10. Rekonsiliasi bank tidak boleh menutup periode dengan selisih tanpa catatan.

---

## 11. Route/Endpoint Utama

```text
GET/POST /finance/invoices
GET      /finance/invoices/{id}
POST     /finance/invoices/{id}/approve
POST     /finance/invoices/{id}/send
GET      /finance/invoices/{id}/print
GET/POST /finance/payments
GET      /finance/receivables
GET      /finance/receivables/aging
GET/POST /finance/cash-bank
GET/POST /finance/expenses
GET/POST /finance/reimbursements
GET      /finance/reports/profitability
GET      /finance/reports/cash-flow
```

---

## 12. Notifikasi & Integrasi

- Pengingat invoice jatuh tempo (H-7, H-1, lewat).
- Notifikasi pembayaran masuk & alokasi.
- Notifikasi pengeluaran menunggu approval.
- Integrasi Contract: milestone & retensi.
- Integrasi Project: biaya & profitabilitas.
- Integrasi Procurement: AP vendor.
- Integrasi Payroll: gaji & reimbursement.
- Integrasi email untuk pengiriman invoice.

---

## 13. Laporan

1. Daftar invoice & status.
2. Piutang per klien & aging.
3. Penerimaan pembayaran per periode.
4. Arus kas.
5. Pengeluaran per kategori/proyek.
6. Profitabilitas proyek (revenue vs cost).
7. Rekap pajak & retensi.
8. Rekonsiliasi bank.

---

## 14. Acceptance Criteria

- [ ] Invoice dapat dibuat dari milestone kontrak dan bernomor otomatis.
- [ ] Pajak dan retensi terhitung pada invoice.
- [ ] Pembayaran dapat dialokasikan dan mengurangi AR.
- [ ] Aging piutang tampil akurat.
- [ ] Pengeluaran/reimbursement melalui approval.
- [ ] Profitabilitas proyek dapat dilihat.
- [ ] Export & cetak PDF berjalan.
- [ ] Hak akses finance vs staff diterapkan.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Invoice, item, pajak/retensi, pembayaran, AR dasar |
| 2 | Aging, kas/bank, pengeluaran, reimbursement |
| 3 | Rekonsiliasi, profitabilitas, laporan keuangan |
| 4 | Integrasi e-Faktur, bank, dan otomasi reminder |

---

## 16. Risiko & Pertanyaan Terbuka

1. Apakah perlu akuntansi double-entry penuh atau cukup jurnal ringkas?
2. Format nomor invoice & faktur pajak yang berlaku?
3. Integrasi e-Faktur / e-Bupot diperlukan sekarang atau nanti?
4. Kebijakan retensi & jaminan pelaksanaan per kontrak?
5. Apakah ada multi-currency dan kurs tengah?
