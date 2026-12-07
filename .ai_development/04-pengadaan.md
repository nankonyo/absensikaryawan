# PRD — Pengadaan & Manajemen Vendor

| Field | Nilai |
| --- | --- |
| Kode modul | `procurement` |
| Prefix URL | `/procurement` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P2 |
| Pemilik | Procurement Officer |
| Dependensi | Finance, Approval Workflow, Asset, Logistics, Contract |

---

## 1. Latar Belakang

Untuk memenuhi proyek daerah, RST rutin membeli perangkat keras, lisensi,
jasa instalasi, dan layanan pendukung dari vendor. Proses pengadaan saat ini
rawan karena permintaan, perbandingan harga, PO, penerimaan, dan pembayaran
tidak selalu terhubung.

Masalah yang ingin diselesaikan:

- Permintaan pembelian tidak terlacak statusnya.
- Tidak ada perbandingan penawaran vendor yang terdokumentasi.
- PO dan penerimaan barang tidak selalu cocok (3-way matching).
- Pembayaran vendor tanpa rujukan PO/penerimaan.
- Riwayat kinerja vendor tidak tersimpan.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Efisiensi pengadaan | Lead time PR → PO turun 30% |
| Pengendalian biaya | 100% PO memiliki minimal 2 penawaran (di atas ambang) |
| Akurasi | 3-way matching (PR–PO–Penerimaan) 100% untuk pembayaran |
| Kepatuhan | 100% pengadaan melalui approval sesuai nilai |
| Kinerja vendor | Skor vendor terdokumentasi tiap transaksi |

---

## 3. Ruang Lingkup

### In-scope

- Permintaan pembelian (Purchase Requisition).
- Permintaan penawaran (RFQ) & perbandingan vendor.
- Purchase Order (PO).
- Penerimaan barang/jasa (Goods Receipt / BA Penerimaan).
- Tagihan vendor (Vendor Invoice) & 3-way matching.
- Master vendor & evaluasi kinerja.
- Approval berjenjang berdasarkan nilai.
- Hubungan ke proyek, aset, dan finance.

### Out-of-scope

- e-Procurement / tender publik LPSE.
- Integrasi marketplace vendor.
- Pembayaran otomatis ke bank (cukup instruksi pembayaran).

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Requester | staff/PM | Buat PR |
| Procurement | `procurement` | Proses RFQ, PO, vendor |
| Manager/PM | `manager`, `project_manager` | Approval PR/PO |
| Finance | `finance` | Verifikasi tagihan, pembayaran |
| Direksi | `direksi` | Approval di atas ambang |
| Auditor | `auditor` | Read-only |

Permission: `erp.procurement.requests`, `erp.procurement.rfq`,
`erp.procurement.purchase-orders`, `erp.procurement.receipts`,
`erp.procurement.vendors`, `erp.procurement.invoices`.

---

## 5. Alur Bisnis

```text
Purchase Requisition (PR)
        ↓
Approval PR (sesuai nilai)
        ↓
RFQ ke vendor (min. 2) ──► Perbandingan & pilih vendor
        ↓
Purchase Order (PO) ──► Approval PO
        ↓
Kirim PO ke vendor
        ↓
Penerimaan Barang/Jasa (Goods Receipt)
        ↓
3-Way Matching (PR ↔ PO ↔ Penerimaan ↔ Invoice)
        ↓
Tagihan Vendor (AP) ──► Jadwal Pembayaran
        ↓
Pembayaran (Finance) ──► Update status
```

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| PRC-01 | Purchase Requisition | Sebagai PM, saya bisa mengajukan permintaan pembelian untuk proyek. | Must |
| PRC-02 | Approval PR | PR melewati approval sesuai nilai dan departemen. | Must |
| PRC-03 | RFQ | Procurement dapat mengirim RFQ ke beberapa vendor. | Must |
| PRC-04 | Perbandingan penawaran | Saya bisa membandingkan harga, term, dan lead time vendor. | Must |
| PRC-05 | Purchase Order | Saya bisa membuat PO dari vendor terpilih dan mencetak PDF. | Must |
| PRC-06 | Approval PO | PO di atas ambang tertentu memerlukan approval Direksi. | Must |
| PRC-07 | Penerimaan | Gudang/requester mencatat penerimaan barang/jasa. | Must |
| PRC-08 | 3-way matching | Sistem memvalidasi kecocokan PR–PO–penerimaan–invoice. | Should |
| PRC-09 | Master vendor | Saya bisa mengelola data vendor, NPWP, rekening, kontak. | Must |
| PRC-10 | Evaluasi vendor | Saya bisa memberi skor kualitas, ketepatan waktu, harga. | Should |
| PRC-11 | Tagihan vendor | Finance dapat mencatat tagihan vendor dari PO/penerimaan. | Must |
| PRC-12 | Retur ke vendor | Saya bisa memproses retur barang tidak sesuai. | Should |
| PRC-13 | Dokumen | Semua dokumen pengadaan tersimpan & dapat diunduh. | Must |
| PRC-14 | Laporan | Rekap pengadaan per proyek/vendor/periode. | Should |

---

## 7. Struktur Menu

```text
Pengadaan
├── Dashboard Pengadaan
├── Permintaan Pembelian (PR)
├── RFQ & Perbandingan
├── Purchase Order (PO)
├── Penerimaan Barang/Jasa
├── Tagihan Vendor
├── Retur Vendor
├── Master Vendor
├── Evaluasi Vendor
└── Laporan
```

---

## 8. Model Data

### `vendors`
`id, code, name, type (company|individual), npwp, address, city, phone, email,
contact_person, bank_name, bank_account_name, bank_account_number_encrypted,
rating, status (active|inactive|blacklisted), notes, timestamps, deleted_at`

### `purchase_requisitions`
`id, code, project_id, department_id, requested_by, needed_at, purpose,
status (draft|submitted|approved|rejected|converted|cancelled),
total_estimated, approval_request_id, created_by, timestamps`

### `purchase_requisition_items`
`id, purchase_requisition_id, item_name, description, specification, qty, unit,
estimated_price, subtotal, asset_category_id, timestamps`

### `rfqs`
`id, code, purchase_requisition_id, status (draft|sent|closed|cancelled),
due_date, notes, created_by, timestamps`

### `rfq_vendors`
`id, rfq_id, vendor_id, sent_at, responded_at, status, timestamps`

### `rfq_quotes`
`id, rfq_id, vendor_id, quote_number, quote_date, valid_until, currency,
subtotal, discount, tax, total, lead_time_days, payment_term, attachment_path,
is_selected, notes, timestamps`

### `purchase_orders`
`id, document_number, purchase_requisition_id, rfq_id, vendor_id, project_id,
order_date, expected_delivery_date, currency, subtotal, discount, tax,
total, payment_term, delivery_term, status (draft|waiting_approval|approved|
sent|partially_received|received|closed|cancelled), approval_request_id,
created_by, timestamps, deleted_at`

### `purchase_order_items`
`id, purchase_order_id, purchase_requisition_item_id, item_name, description,
qty, received_qty, unit, unit_price, discount, tax, subtotal, timestamps`

### `goods_receipts`
`id, document_number, purchase_order_id, received_date, received_by,
location_id, status (draft|completed), notes, document_path, timestamps`

### `goods_receipt_items`
`id, goods_receipt_id, purchase_order_item_id, qty_received, condition,
serial_numbers (json), notes`

### `vendor_invoices`
`id, document_number, vendor_id, purchase_order_id, goods_receipt_id,
invoice_number, invoice_date, due_date, subtotal, tax, total, status
(draft|verified|approved|paid|partial|overdue|disputed), paid_amount,
paid_at, attachment_path, timestamps`

### `vendor_evaluations`
`id, vendor_id, purchase_order_id, evaluator_id, quality_score, delivery_score,
price_score, service_score, average_score, notes, evaluated_at, timestamps`

---

## 9. Status & Lifecycle

| Dokumen | Alur Status |
| --- | --- |
| PR | draft → submitted → approved → converted (atau rejected/cancelled) |
| RFQ | draft → sent → closed |
| PO | draft → waiting_approval → approved → sent → partially_received → received → closed |
| Penerimaan | draft → completed |
| Tagihan vendor | draft → verified → approved → paid/partial → overdue |

---

## 10. Aturan Bisnis & Validasi

1. PR wajib memiliki minimal 1 item dan tujuan.
2. PR di atas ambang wajib approval Manager; di atas ambang lebih tinggi wajib
   Direksi.
3. RFQ minimal 2 vendor untuk pembelian di atas ambang yang ditetapkan.
4. Vendor yang dipilih harus memiliki penawaran valid.
5. PO tidak dapat disetujui tanpa RFQ (jika wajib) atau alasan penunjukan
   langsung yang tercatat.
6. Penerimaan tidak boleh melebihi qty PO (kecuali toleransi terkontrol).
7. Pembayaran vendor hanya diproses jika invoice cocok dengan PO & penerimaan.
8. Vendor blacklist tidak dapat dipilih untuk PO baru.
9. Perubahan PO setelah dikirim harus melalui revisi/addendum bernomor.
10. Semua dokumen pengadaan wajib diarsipkan.

---

## 11. Route/Endpoint Utama

```text
GET/POST /procurement/requests
POST     /procurement/requests/{id}/approve
GET/POST /procurement/rfqs
POST     /procurement/rfqs/{id}/quote
GET/POST /procurement/purchase-orders
GET      /procurement/purchase-orders/{id}/print
POST     /procurement/purchase-orders/{id}/send
GET/POST /procurement/receipts
GET/POST /procurement/vendor-invoices
GET/POST /procurement/vendors
GET      /procurement/vendors/{id}/evaluations
```

---

## 12. Notifikasi & Integrasi

- Notifikasi approval PR/PO, RFQ due, PO belum dikirim.
- Pengingat tagihan vendor jatuh tempo.
- Integrasi Asset: penerimaan membuat draft aset.
- Integrasi Logistics: pengiriman barang dari gudang.
- Integrasi Finance: AP, pembayaran, dan jurnal.
- Integrasi Project: biaya pengadaan per proyek.
- Integrasi Approval Engine.

---

## 13. Laporan

1. Rekap PR/PO per periode, proyek, vendor.
2. Perbandingan harga vendor.
3. Status penerimaan & PO outstanding.
4. 3-way matching exception.
5. Utang vendor & jatuh tempo.
6. Evaluasi kinerja vendor.
7. Pengadaan langsung vs RFQ.

---

## 14. Acceptance Criteria

- [ ] PR dapat diajukan dan melalui approval sesuai nilai.
- [ ] RFQ dapat dikirim dan penawaran dapat dibandingkan.
- [ ] PO dapat dibuat, disetujui, dikirim, dan dicetak.
- [ ] Penerimaan barang tercatat dan memperbarui qty diterima.
- [ ] Tagihan vendor tervalidasi terhadap PO & penerimaan.
- [ ] Evaluasi vendor tersimpan.
- [ ] Hak akses, audit log, dan dokumen berjalan.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Master vendor, PR, approval, PO, cetak PDF |
| 2 | RFQ, perbandingan, penerimaan barang |
| 3 | Tagihan vendor, 3-way matching, retur |
| 4 | Evaluasi vendor, laporan lanjutan, integrasi finance |

---

## 16. Risiko & Pertanyaan Terbuka

1. Ambang nilai approval PR/PO untuk tiap level?
2. Apakah RFQ wajib untuk semua pembelian atau hanya di atas nominal tertentu?
3. Apakah perlu multi-currency untuk pembelian impor?
4. Integrasi e-Faktur pajak untuk tagihan vendor?
5. Siapa yang berwenang memasukkan/mengubah master vendor?
