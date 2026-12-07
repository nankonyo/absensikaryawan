# PRD — Logistik, Surat Jalan & BAST

| Field | Nilai |
| --- | --- |
| Kode modul | `logistics` |
| Prefix URL | `/logistics` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P1 |
| Pemilik | Warehouse / Logistik |
| Dependensi | Asset, Procurement, Project Management, Contract, Finance |

---

## 1. Latar Belakang

Untuk setiap proyek daerah, RST sering harus mengirim perangkat (server, PC,
switch, router, printer, media instalasi) dari gudang pusat ke lokasi klien di
kota/kabupaten. Proses ini membutuhkan dokumen resmi:

- **Surat Jalan** sebagai bukti pengiriman.
- **Berita Acara Serah Terima (BAST)** sebagai bukti penerimaan.
- Bukti pengiriman (foto, tanda tangan, resi ekspedisi).

Tanpa sistem, status pengiriman tidak terlacak, dokumen hilang, dan aset bisa
berpindah tanpa pembaruan inventaris. Modul ini mengelola pengiriman end-to-end
dan menghubungkan logistik dengan aset, proyek, kontrak, dan tagihan.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Ketertelusuran pengiriman | 100% pengiriman punya surat jalan bernomor |
| Kecepatan serah terima | Waktu konfirmasi terima < 24 jam setelah tiba |
| Akurasi aset | 0 selisih antara surat jalan, BAST, dan inventaris |
| Kepatuhan dokumen | 100% BAST tersimpan digital |
| Kecepatan tagihan | BAST memicu milestone invoice tepat waktu |

---

## 3. Ruang Lingkup

### In-scope

- Permintaan pengiriman (delivery request) dari proyek/klien.
- Pemeriksaan ketersediaan stok & reservasi aset.
- Pembuatan surat jalan dengan nomor otomatis.
- Packing list dan penugasan kurir/ekspedisi.
- Pelacakan status pengiriman.
- Konfirmasi penerimaan + upload bukti.
- Pembuatan BAST (serah terima) dengan tanda tangan.
- Retur/pengembalian aset.
- Integrasi ke aset (mutasi lokasi), proyek, kontrak, dan finance.

### Out-of-scope

- Optimasi rute kendaraan.
- Integrasi API ekspedisi komersial (fase lanjutan).

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Warehouse/Logistik | `warehouse` | Buat surat jalan, atur pengiriman, konfirmasi |
| Asset Officer | `asset_officer` | Reservasi & update aset |
| Project Manager | `project_manager` | Ajukan pengiriman, lihat status |
| Finance | `finance` | Lihat BAST untuk penagihan |
| Manager/Direksi | `manager`, `direksi` | Approval pengiriman bernilai tinggi |
| Klien (opsional) | portal | Konfirmasi terima + upload tanda tangan |

Permission: `erp.logistics.requests`, `erp.logistics.delivery-orders`,
`erp.logistics.bast`, `erp.logistics.shipments`, `erp.logistics.returns`.

---

## 5. Alur Bisnis

```text
PM/Staff ajukan Delivery Request
        ↓
Cek stok & reservasi aset (Asset)
        ↓
Buat Surat Jalan (nomor otomatis) ──► Approval (jika perlu)
        ↓
Pengiriman (kurir/ekspedisi) ──► Tracking status
        ↓
Barang tiba ──► Konfirmasi terima + bukti (foto/ttd/resi)
        ↓
BAST dibuat & ditandatangani
        ↓
Update lokasi aset (Asset) ──► deployed
        ↓
Trigger milestone invoice (Finance) & update proyek
```

### Status pengiriman

`draft → requested → approved → packed → shipped → in_transit → received →
completed` (dengan cabang `cancelled`, `returned`, `failed`).

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| LOG-01 | Delivery request | Sebagai PM, saya bisa mengajukan pengiriman barang ke lokasi proyek. | Must |
| LOG-02 | Cek stok | Sebagai warehouse, saya bisa melihat ketersediaan aset sebelum menyetujui. | Must |
| LOG-03 | Reservasi aset | Sistem mereservasi aset agar tidak dipakai pengiriman lain. | Must |
| LOG-04 | Surat jalan | Saya bisa membuat surat jalan bernomor dengan daftar barang & tujuan. | Must |
| LOG-05 | Approval | Surat jalan bernilai tertentu memerlukan approval sebelum dikirim. | Must |
| LOG-06 | Packing list | Saya bisa mencetak packing list dan label. | Should |
| LOG-07 | Tracking | Saya bisa memperbarui status pengiriman dan melihat timeline. | Must |
| LOG-08 | Bukti terima | Kurir/klien dapat upload foto, tanda tangan, resi. | Must |
| LOG-09 | BAST | Saya bisa membuat BAST dari surat jalan yang sudah diterima. | Must |
| LOG-10 | Retur | Saya bisa memproses pengembalian barang dan memperbarui aset. | Must |
| LOG-11 | Cetak dokumen | Surat jalan & BAST dapat dicetak PDF dengan kop dan QR verifikasi. | Must |
| LOG-12 | Integrasi invoice | BAST dapat memicu milestone tagihan pada kontrak/proyek. | Should |
| LOG-13 | Notifikasi | Pihak terkait mendapat notifikasi saat status berubah. | Should |
| LOG-14 | Multi-tujuan | Satu pengiriman bisa berisi beberapa tujuan/daerah bila diperlukan. | Could |

---

## 7. Struktur Menu

```text
Logistik
├── Dashboard Logistik
├── Permintaan Pengiriman
├── Surat Jalan
│   ├── Draft
│   ├── Menunggu Approval
│   ├── Dikirim
│   └── Selesai
├── BAST (Serah Terima)
├── Retur & Pengembalian
├── Tracking Pengiriman
├── Master
│   ├── Ekspedisi/Kurir
│   └── Tujuan/Lokasi
└── Laporan
```

---

## 8. Model Data

### `delivery_requests`
`id, code, project_id, client_id, destination_location_id, requested_by,
needed_at, purpose, status (draft|submitted|approved|rejected|fulfilled),
notes, timestamps`

### `delivery_request_items`
`id, delivery_request_id, asset_id (nullable), item_name, description, qty,
unit, serial_numbers (json), condition, timestamps`

### `delivery_orders` (surat jalan)
`id, document_number, delivery_request_id, project_id, client_id,
origin_location_id, destination_location_id, recipient_name, recipient_phone,
courier_type (internal|expedition), courier_id, courier_name, tracking_number,
ship_date, estimated_arrival, status, notes, approval_request_id, created_by,
qr_token, timestamps, deleted_at`

### `delivery_order_items`
`id, delivery_order_id, asset_id, item_name, description, qty, unit,
serial_number, condition, notes`

### `shipment_trackings`
`id, delivery_order_id, status, location, description, occurred_at, updated_by,
attachment_path, timestamps`

### `bast_documents`
`id, document_number, delivery_order_id, project_id, client_id, received_by,
received_position, received_at, condition_notes, signed_document_path,
signed_by_company, qr_token, status (draft|signed|archived), timestamps`

### `bast_items`
`id, bast_document_id, delivery_order_item_id, asset_id, qty_received,
condition, notes`

### `delivery_returns`
`id, delivery_order_id, return_number, reason, requested_by, status,
received_at, notes, document_path, timestamps`

---

## 9. Aturan Bisnis & Validasi

1. Nomor surat jalan otomatis, unik, tidak dapat diubah.
2. Surat jalan tidak dapat dikirim jika stok/aset belum direservasi.
3. Jumlah barang di surat jalan ≤ jumlah yang direservasi.
4. Serial number wajib untuk perangkat yang dilacak aset.
5. BAST hanya dapat dibuat dari surat jalan berstatus `received`.
6. Konfirmasi terima wajib memiliki minimal satu bukti (foto/ttd/resi).
7. Retur wajib memiliki alasan dan approval jika aset bernilai tinggi.
8. Pengiriman ke klien baru dianggap selesai setelah BAST ditandatangani.
9. Semua perubahan status tercatat di timeline dan audit log.
10. Dokumen yang sudah `completed/archived` hanya bisa diubah oleh admin dengan
    jejak audit.

---

## 10. Route/Endpoint Utama

```text
GET    /logistics                     dashboard
GET    /logistics/requests            daftar permintaan
POST   /logistics/requests            buat permintaan
GET    /logistics/delivery-orders     daftar surat jalan
POST   /logistics/delivery-orders     buat surat jalan
GET    /logistics/delivery-orders/{id}
POST   /logistics/delivery-orders/{id}/status  ubah status
GET    /logistics/delivery-orders/{id}/print   cetak PDF
POST   /logistics/delivery-orders/{id}/bast    buat BAST
POST   /logistics/delivery-orders/{id}/return  proses retur
GET    /logistics/bast/{id}/print     cetak BAST
GET    /logistics/tracking            papan pelacakan
```

---

## 11. Notifikasi & Integrasi

- Notifikasi ke PM, warehouse, finance saat status berubah.
- Peringatan pengiriman terlambat melewati estimasi tiba.
- Pengingat BAST belum ditandatangani > 3 hari.
- Integrasi Asset: reservasi & mutasi lokasi otomatis.
- Integrasi Procurement: pengiriman barang dari PO/penerimaan.
- Integrasi Project: progres pengiriman pada proyek.
- Integrasi Finance: BAST memicu syarat penagihan.
- Integrasi Contract: pengiriman sesuai ruang lingkup kontrak.

---

## 12. Laporan

1. Rekap surat jalan per periode/proyek/daerah.
2. Status pengiriman (on-time vs late).
3. Barang dalam perjalanan.
4. BAST yang belum ditandatangani.
5. Retur dan penyebabnya.
6. Biaya pengiriman per proyek.
7. Selisih barang terkirim vs diterima.

---

## 13. Acceptance Criteria

- [ ] PM dapat mengajukan pengiriman dan warehouse dapat memprosesnya.
- [ ] Surat jalan bernomor dapat dicetak PDF dan memiliki QR verifikasi.
- [ ] Status pengiriman dapat diperbarui dan terlihat sebagai timeline.
- [ ] BAST dapat dibuat, ditandatangani, dan diarsipkan.
- [ ] Aset otomatis berubah lokasi/status setelah BAST.
- [ ] Retur mengembalikan status aset ke gudang.
- [ ] Finance dapat melihat BAST untuk penagihan.
- [ ] Hak akses dan audit log berjalan.

---

## 14. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Delivery request, surat jalan, cetak PDF, status dasar |
| 2 | Reservasi aset, tracking, bukti terima, notifikasi |
| 3 | BAST digital, retur, integrasi finance & kontrak |
| 4 | Portal klien, QR verifikasi, laporan lanjutan |

---

## 15. Risiko & Pertanyaan Terbuka

1. Apakah pengiriman menggunakan ekspedisi pihak ketiga? Perlu field resi.
2. Apakah klien perlu portal untuk konfirmasi terima sendiri?
3. Format nomor surat jalan dan BAST resmi seperti apa?
4. Apakah perlu multi-tujuan dalam satu surat jalan?
5. Bagaimana perlakuan barang rusak saat transit (klaim asuransi)?
