# PRD — Manajemen Aset & Inventaris

| Field | Nilai |
| --- | --- |
| Kode modul | `asset` |
| Prefix URL | `/asset` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P1 |
| Pemilik | Asset Officer / Finance |
| Dependensi | General Setting, Procurement, Logistics, Project Management |

---

## 1. Latar Belakang

RST membeli, menyimpan, mengirim, dan menempatkan banyak perangkat (laptop,
server, switch/router, printer, perangkat jaringan) serta lisensi software.
Sebagian aset berada di kantor, sebagian dipinjamkan ke karyawan, dan sebagian
**ditempatkan di lokasi klien daerah** untuk kebutuhan implementasi aplikasi.

Saat ini pencatatan cenderung tersebar (spreadsheet, dokumen serah terima, ingatan
tim). Akibatnya:

- Sulit mengetahui posisi dan penanggung jawab aset.
- Risiko kehilangan aset dan lisensi kedaluwarsa.
- Opname aset memakan waktu dan tidak akurat.
- Nilai aset dan penyusutan tidak terhubung ke proyek/klien.
- Tidak ada riwayat maintenance dan garansi.

Modul Manajemen Aset menyediakan satu sumber kebenaran (single source of truth)
untuk seluruh siklus hidup aset.

---

## 2. Tujuan & Metrik Keberhasilan

| Tujuan | Metrik |
| --- | --- |
| Akurasi inventaris | ≥ 99% hasil stock opname sesuai sistem |
| Kecepatan opname | Turun ≥ 50% dibanding proses manual |
| Keterlacakan lokasi | 100% aset aktif punya lokasi & penanggung jawab |
| Kepatuhan garansi/maintenance | 0 aset kritikal melewati jadwal maintenance |
| Pengendalian lisensi | 0 lisensi software kedaluwarsa tanpa peringatan |

---

## 3. Ruang Lingkup

### In-scope

- Master kategori, lokasi, vendor, dan model aset.
- Registrasi aset dengan kode unik + QR/barcode.
- Penugasan aset ke karyawan, proyek, atau lokasi klien.
- Mutasi aset (pindah lokasi/penanggung jawab) dengan berita acara.
- Maintenance preventif & korektif, garansi.
- Penyusutan (depresiasi) dan nilai buku.
- Stock opname / audit aset.
- Penghapusan / disposal aset.
- Pengelolaan lisensi software (seat, masa berlaku).
- Aset konsinyasi/penempatan di klien (consignment / deployed asset).

### Out-of-scope (fase ini)

- Integrasi langsung RFID/IoT.
- Integrasi akuntansi eksternal (cukup jurnal internal/ekspor).
- Tracking GPS real-time perangkat.

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Asset Officer | `asset_officer` | CRUD aset, mutasi, opname, maintenance |
| Warehouse | `warehouse` | Penerimaan, penempatan gudang, serah terima |
| Manager / PM | `manager`, `project_manager` | Lihat aset tim/proyek, ajukan kebutuhan |
| Finance | `finance` | Lihat nilai, penyusutan, ekspor |
| Auditor | `auditor` | Read-only + audit trail |
| Staff | `staff` | Lihat aset yang ditugaskan, ajukan perbaikan |

Permission: `erp.asset.assets`, `erp.asset.categories`, `erp.asset.locations`,
`erp.asset.assignments`, `erp.asset.maintenance`, `erp.asset.depreciation`,
`erp.asset.opname`, `erp.asset.disposal`, `erp.asset.licenses`.

---

## 5. Alur Bisnis Utama

```text
[Procurement/Pembelian] → Penerimaan Barang
        ↓
Registrasi Aset (kode unik + QR)
        ↓
Penempatan (Gudang / Karyawan / Proyek / Lokasi Klien)
        ↓
Pemakaian ──► Mutasi (pindah lokasi/PIC) ──► Berita Acara
        ↓
Maintenance / Garansi / Kalibrasi (terjadwal)
        ↓
Penyusutan (bulanan) ──► Nilai Buku
        ↓
Stock Opname (periodik) ──► Koreksi
        ↓
Disposal / Penghapusan (approval) ──► Arsip
```

### Alur penempatan aset di daerah

1. PM mengajukan kebutuhan aset untuk proyek daerah.
2. Asset Officer menyiapkan aset dari gudang.
3. Logistik membuat **surat jalan** (modul Logistics).
4. Aset diterima klien/teknisi di lokasi, **BAST** ditandatangani.
5. Sistem otomatis mengubah lokasi aset menjadi lokasi klien dan status
   `deployed`.
6. Aset tetap tercatat sebagai milik RST sampai ada serah terima kepemilikan
   (jika kontrak mengatur hibah/pengalihan).

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| AST-01 | Master kategori | Sebagai admin, saya bisa mengelola kategori aset (hardware, software, jaringan, furniture). | Must |
| AST-02 | Master lokasi | Saya bisa mengelola lokasi: kantor pusat, gudang, cabang, lokasi klien. | Must |
| AST-03 | Registrasi aset | Saya bisa mendaftarkan aset dengan kode unik, serial, merk, model, tanggal beli, harga, garansi. | Must |
| AST-04 | QR/Barcode | Saya bisa mencetak label QR dan memindai untuk membuka detail aset. | Must |
| AST-05 | Penugasan | Saya bisa menugaskan aset ke karyawan/proyek/lokasi dengan berita acara. | Must |
| AST-06 | Mutasi | Saya bisa memindahkan aset antar lokasi/PIC dengan riwayat lengkap. | Must |
| AST-07 | Maintenance | Saya bisa menjadwalkan dan mencatat maintenance preventif/korektif + biaya. | Must |
| AST-08 | Garansi | Sistem mengingatkan garansi/maintenance yang akan habis. | Should |
| AST-09 | Penyusutan | Sistem menghitung penyusutan (garis lurus/saldo menurun) dan nilai buku. | Should |
| AST-10 | Stock opname | Saya bisa membuat sesi opname, scan aset, dan mencatat selisih. | Must |
| AST-11 | Disposal | Saya bisa mengajukan penghapusan aset dengan approval dan berita acara. | Must |
| AST-12 | Lisensi software | Saya bisa mengelola lisensi (seat, kunci, masa berlaku, penanggung jawab). | Should |
| AST-13 | Aset di klien | Saya bisa melihat aset yang ditempatkan di lokasi klien beserta kontrak/BAST. | Must |
| AST-14 | Import/Export | Saya bisa impor aset massal dan ekspor inventaris. | Should |
| AST-15 | Dashboard aset | Saya bisa melihat ringkasan jumlah, nilai, dan aset jatuh tempo maintenance. | Should |

---

## 7. Struktur Menu (Sidebar Modul)

```text
Aset
├── Dashboard Aset
├── Data Aset
│   ├── Semua Aset
│   ├── Aset di Klien
│   ├── Aset di Karyawan
│   └── Aset di Gudang
├── Registrasi & Penerimaan
├── Mutasi & Serah Terima
├── Maintenance & Garansi
├── Lisensi Software
├── Stock Opname
├── Penghapusan
├── Master
│   ├── Kategori
│   ├── Lokasi
│   ├── Vendor
│   └── Model/Merk
└── Laporan
```

---

## 8. Model Data

### `asset_categories`
`id, code, name, type (hardware|software|network|furniture|other), parent_id,
depreciation_method, useful_life_months, is_active, timestamps`

### `asset_locations`
`id, code, name, type (office|warehouse|branch|client_site|employee), client_id
(nullable), address, city, province, latitude, longitude, is_active, timestamps`

### `assets`
`id, asset_code (unik), name, category_id, brand, model, serial_number,
purchase_date, purchase_price, currency, vendor_id, warranty_start,
warranty_end, status (draft|available|assigned|deployed|maintenance|retired|
disposed|lost), condition (good|minor_damage|major_damage), current_location_id,
assigned_user_id, project_id, client_id, license_id, notes, photo_path,
qr_token (unik), timestamps, deleted_at`

### `asset_assignments`
`id, asset_id, assignable_type (user|project|client|location), assignable_id,
assigned_by, assigned_at, expected_return_at, returned_at, condition_out,
condition_in, document_path, notes, timestamps`

### `asset_mutations`
`id, asset_id, from_location_id, to_location_id, from_user_id, to_user_id,
mutation_date, reason, document_number, document_path, created_by, timestamps`

### `asset_maintenances`
`id, asset_id, type (preventive|corrective|calibration), scheduled_at,
performed_at, vendor_id, cost, description, result, next_schedule_at,
status (scheduled|in_progress|done|cancelled), attachment_path, timestamps`

### `asset_depreciations`
`id, asset_id, period (YYYY-MM), method, opening_value, depreciation_amount,
accumulated_depreciation, closing_value, posted_at, timestamps`
(unique: `asset_id, period`)

### `asset_opnames`
`id, code, period, location_id, status (draft|in_progress|closed), started_at,
closed_at, notes, created_by, timestamps`

### `asset_opname_items`
`id, opname_id, asset_id, expected_location_id, found_location_id,
condition, result (match|missing|extra|location_mismatch), notes, scanned_at`

### `asset_disposals`
`id, asset_id, reason, disposal_date, method (sold|donated|destroyed|write_off),
sale_value, approval_request_id, document_path, status, timestamps`

### `software_licenses`
`id, name, vendor_id, license_key_encrypted, type (perpetual|subscription|
seat), seats_total, seats_used, valid_from, valid_until, assigned_to,
cost, notes, is_active, timestamps`

---

## 9. Status & Lifecycle Aset

| Status | Arti | Transisi |
| --- | --- | --- |
| `draft` | Baru dicatat, belum diverifikasi | → `available` |
| `available` | Tersedia di gudang | → `assigned`, `deployed`, `maintenance`, `disposed` |
| `assigned` | Ditugaskan ke karyawan/proyek | → `available`, `maintenance`, `lost`, `disposed` |
| `deployed` | Ditempatkan di lokasi klien | → `available` (retur), `maintenance`, `disposed` |
| `maintenance` | Sedang diperbaiki | → `available`, `assigned`, `disposed` |
| `lost` | Hilang | → `available` (ditemukan), `disposed` |
| `disposed` | Dihapus/dilepas | terminal |
| `retired` | Tidak dipakai, menunggu disposal | → `disposed` |

---

## 10. Aturan Bisnis & Validasi

1. `asset_code` unik dan tidak boleh diubah setelah aset dipakai.
2. Serial number unik per kategori hardware (jika diisi).
3. Aset tidak bisa ditugaskan ganda ke dua PIC aktif.
4. Mutasi wajib memiliki berita acara/lampiran jika berpindah lokasi klien.
5. Aset berstatus `lost` tidak bisa dipinjamkan sebelum ditemukan/dihapus.
6. Penyusutan berhenti saat aset `disposed`.
7. Disposal untuk aset bernilai di atas ambang tertentu wajib approval Direksi.
8. Penghapusan lisensi software yang masih menyala harus dikonfirmasi.
9. Opname tidak boleh menutup lokasi yang masih punya sesi berjalan.
10. Perubahan harga perolehan hanya oleh Finance/Admin dan tercatat di audit.

---

## 11. Route/Endpoint Utama

```text
GET    /asset                     dashboard aset
GET    /asset/assets              daftar aset
POST   /asset/assets              tambah aset
GET    /asset/assets/{id}         detail aset
POST   /asset/assets/{id}/update  ubah aset
POST   /asset/assets/{id}/assign  tugaskan
POST   /asset/assets/{id}/mutate  mutasi
POST   /asset/assets/{id}/dispose ajukan disposal
GET    /asset/assets/{id}/qr      label QR
GET    /asset/export              ekspor inventaris
GET    /asset/maintenance         jadwal & riwayat
GET    /asset/opname              sesi opname
POST   /asset/opname/{id}/scan    scan item
GET    /asset/licenses            lisensi software
```

---

## 12. Notifikasi & Integrasi

- Notifikasi garansi/maintenance H-30, H-7, H-1.
- Notifikasi lisensi software akan kedaluwarsa.
- Notifikasi selisih opname.
- Integrasi Procurement: penerimaan barang membuat draft aset.
- Integrasi Logistics: surat jalan/BAST memperbarui lokasi aset.
- Integrasi Project: aset dialokasikan ke proyek.
- Integrasi Finance: nilai aset & penyusutan untuk laporan.
- QR code mengarah ke halaman publik terbatas (info aset + kontak PIC).

---

## 13. Laporan

1. Daftar inventaris per kategori/lokasi/status.
2. Aset per proyek dan per klien.
3. Aset jatuh tempo maintenance/garansi.
4. Riwayat mutasi aset.
5. Laporan penyusutan & nilai buku.
6. Hasil stock opname & selisih.
7. Aset hilang/rusak.
8. Utilisasi lisensi software.

---

## 14. Acceptance Criteria

- [ ] Asset Officer dapat membuat aset, mencetak QR, dan menugaskan ke karyawan.
- [ ] Mutasi aset ke lokasi klien mengubah status menjadi `deployed` dan
      tercatat di riwayat.
- [ ] Opname menghasilkan laporan selisih dan dapat dikoreksi.
- [ ] Penyusutan bulanan dihitung otomatis dan dapat diekspor.
- [ ] Disposal memerlukan approval dan menghasilkan berita acara.
- [ ] Semua mutasi tercatat di audit log.
- [ ] Hak akses: staff tidak bisa menghapus/menugaskan aset.
- [ ] Export Excel/PDF berjalan untuk semua daftar utama.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Master kategori/lokasi, registrasi aset, QR, daftar & filter |
| 2 | Penugasan, mutasi, berita acara, integrasi surat jalan |
| 3 | Maintenance, garansi, penyusutan, lisensi |
| 4 | Stock opname, disposal, dashboard & laporan lanjutan |

---

## 16. Risiko & Pertanyaan Terbuka

1. Apakah aset yang diserahkan ke klien berubah kepemilikannya (hibah) atau
   tetap milik RST? Perlu aturan per kontrak.
2. Metode penyusutan resmi yang dipakai Finance (garis lurus vs saldo menurun)?
3. Apakah perlu nilai aset dalam multi-currency (pembelian impor)?
4. Siapa yang berwenang melakukan disposal untuk tiap nilai aset?
