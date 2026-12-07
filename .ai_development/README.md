# PRD Suite ERP Internal — PT Raja Sakti Telematika

> Dokumen induk (blueprint) untuk perluasan aplikasi internal menjadi ERP penuh
> bagi perusahaan konsultan IT yang membangun dan mendampingi perangkat lunak
> pemerintah daerah.

| Field | Nilai |
| --- | --- |
| Versi | 1.0.0 |
| Status | Draft untuk direview |
| Pemilik Produk | Direksi / PMO |
| Tech Lead | Tim Internal App |
| Bahasa | Indonesia |
| Stack acuan | Laravel 12, PHP 8.2+, MySQL/MariaDB, Blade, TailwindCSS, Alpine.js, Expo (mobile) |
| Modul existing | HRM (absensi & cuti), Project Management (project/kanban/gantt/activity), General Setting (role, akses, master data, email) |

---

## 1. Konteks Perusahaan

PT Raja Sakti Telematika (RST) adalah perusahaan **konsultan IT** yang bergerak di
bidang:

- Pengembangan / pembuatan **perangkat lunak daerah** (Pemda, OPD/Dinas, Badan,
  Kecamatan, Desa).
- Implementasi, integrasi, migrasi data, dan pendampingan pengguna di daerah.
- Pengadaan perangkat (server, jaringan, perangkat pendukung) untuk proyek daerah.
- Pemeliharaan (maintenance), helpdesk, dan kunjungan lapangan (site visit).

Karakter bisnis yang harus dicerminkan ERP:

1. **Berbasis proyek & kontrak** — pendapatan, biaya, aset, dan pengiriman
   melekat pada kontrak/proyek daerah.
2. **Multi-lokasi** — kantor pusat, gudang, dan titik penempatan di daerah.
3. **Dokumen formal** — surat resmi ke daerah, surat jalan, BAST, kontrak,
   addendum, invoice, kuitansi.
4. **Alur persetujuan berjenjang** — pengadaan, pengeluaran, surat, cuti, klaim.
5. **Kepatuhan & audit** — jejak audit lengkap, penomoran dokumen resmi,
   pemisahan tugas (segregation of duties).

---

## 2. Visi ERP

Satu sistem terpadu yang menghubungkan **People → Project → Asset → Logistics →
Finance → Support → Analytics**, sehingga:

- Setiap rupiah dapat dilacak ke proyek/kontrak/klien.
- Setiap aset dapat dilacak lokasi, penanggung jawab, dan nilainya.
- Setiap dokumen resmi memiliki nomor, status, dan arsip digital.
- Setiap persetujuan transparan, cepat, dan dapat diaudit.
- Manajemen mendapat gambaran profitabilitas proyek dan kesehatan operasional
  secara real-time.

### Prinsip desain

- **Modular monolith**: satu aplikasi Laravel, dipisah per modul (route prefix,
  permission, sidebar, menu drawer modul).
- **Konsisten**: pola CRUD, tabel, filter, export, approval, dan audit seragam.
- **Mobile-aware**: halaman penting responsif; aplikasi Expo untuk lapangan.
- **Auditable by default**: semua aksi mutasi tercatat.
- **Least privilege**: hak akses per fitur dan per aksi.

---

## 3. Peta Modul

Modul existing tetap dipertahankan. Modul baru ditambahkan dengan prefix URL dan
kode fitur sendiri.

| Kode | Modul | Prefix URL | Status | Prioritas | Dependensi utama |
| --- | --- | --- | --- | --- | --- |
| `hrm` | HRM (Absensi, Cuti, Presensi Tim, Laporan HR) | `/hrm` | Existing | — | Master data, Approval |
| `project-management` | Project, Kanban, Gantt, Activity | `/project-management` | Existing | — | HRM, CRM, Timesheet |
| `general-setting` | Role, Akses, Data Master, Email, Konten | `/general-setting` | Existing | — | — |
| `crm` | CRM & Klien Daerah (lead, tender, opportunity) | `/crm` | Baru | P1 | General Setting |
| `contract` | Manajemen Kontrak & Addendum | `/contract` | Baru | P1 | CRM, Finance, Approval |
| `asset` | Manajemen Aset & Inventaris | `/asset` | Baru | P1 | General Setting, Procurement |
| `logistics` | Logistik, Surat Jalan, BAST | `/logistics` | Baru | P1 | Asset, Procurement, Project |
| `correspondence` | Persuratan & Surat ke Daerah | `/correspondence` | Baru | P1 | General Setting, Approval |
| `procurement` | Pengadaan & Vendor | `/procurement` | Baru | P2 | Finance, Approval, Asset |
| `finance` | Keuangan, Invoice, Piutang, Kas/Bank | `/finance` | Baru | P1 | Contract, Project, Procurement |
| `helpdesk` | Helpdesk & Ticketing Support Daerah | `/helpdesk` | Baru | P1 | CRM, Contract, Project |
| `payroll` | Payroll, Lembur, Klaim & Reimbursement | `/payroll` | Baru | P2 | HRM, Approval |
| `resource` | Timesheet & Resource Planning | `/resource` | Baru | P2 | Project, HRM, Payroll |
| `approval` | Approval Workflow Engine (lintas modul) | `/approval` | Baru | P0 | General Setting |
| `analytics` | Dashboard Eksekutif & Pelaporan | `/analytics` | Baru | P2 | Semua modul |

> **Catatan**: `P0` = fondasi yang harus ada lebih dulu; `P1` = gelombang inti;
> `P2` = gelombang lanjutan.

---

## 4. Arsitektur Informasi

```text
                        ┌─────────────────────────────┐
                        │        General Setting      │
                        │ role, permission, master,    │
                        │ approval engine, email,      │
                        │ numbering, document storage  │
                        └──────────────┬──────────────┘
                                       │ dipakai semua modul
      ┌────────────────────────────────┼────────────────────────────────┐
      │                                │                                │
┌─────▼─────┐                   ┌──────▼──────┐                  ┌──────▼──────┐
│    CRM    │──kontrak/tender──▶│   Contract  │──milestone──▶    │   Finance   │
│  (klien)  │                   │  & Addendum │                  │ invoice/AR  │
└─────┬─────┘                   └──────┬──────┘                  └──────▲──────┘
      │                                │                                │
      │                        ┌───────▼────────┐              ┌────────┴────────┐
      │                        │ Project Mgmt   │─────────────▶│   Timesheet     │
      │                        │ (eksekusi)     │              │  & Resource     │
      │                        └───┬────────┬───┘              └────────┬────────┘
      │                            │        │                           │
┌─────▼─────┐              ┌───────▼──┐ ┌───▼─────────┐        ┌────────▼────────┐
│  Helpdesk │◀──SLA───────│   Asset  │ │ Procurement │───────▶│     Payroll     │
│ (support) │              │ Gudang/  │ │  & Vendor   │        │  & Klaim        │
└───────────┘              │ Lapangan │ └─────────────┘        └─────────────────┘
                           └────┬─────┘
                                │
                        ┌───────▼────────┐
                        │   Logistics    │
                        │ Surat Jalan,   │
                        │ BAST, Kiriman  │
                        └───────┬────────┘
                                │
                        ┌───────▼────────┐
                        │ Correspondence │
                        │ Surat ke Daerah│
                        └────────────────┘

              ┌──────────────────────────────────────────────┐
              │ Analytics & Reporting (lintas modul, read-only)│
              └──────────────────────────────────────────────┘
```

---

## 5. Konvensi Teknis

### 5.1 Struktur modul (mengikuti pola existing)

- **Route**: `routes/web.php` atau file per modul (`routes/modules/<modul>.php`),
  outer middleware `auth`, prefix `/nama-modul`, name prefix `internal.<modul>.`
  atau group yang sesuai.
- **Menu**: drawer modul menampilkan daftar modul; sidebar berubah sesuai modul
  aktif (halaman `/hrm`, `/project-management`, `/general-setting`, dst).
- **Controller**: `App\Http\Controllers\InternalApp\<Modul>\...` atau pakai
  namespace khusus modul.
- **View**: `resources/views/internal-app/<modul>/...`, memakai layout existing.
- **Model**: `App\Models\<Modul>\...`.
- **Permission**: kode fitur `erp.<modul>.<fitur>` dengan aksi
  `read|create|update|delete|export|approve`.
- **Nomor dokumen**: service terpusat `DocumentNumberService`.

### 5.2 Pola halaman wajib per modul

1. Index: filter, pencarian, pagination, export, bulk action.
2. Detail: ringkasan, timeline/status, dokumen, komentar/aktivitas.
3. Form create/edit: validasi server-side + client-side.
4. Approval panel: jika transaksi melalui workflow.
5. Audit trail: siapa, kapan, perubahan apa.

### 5.3 Storage & file

- Dokumen & lampiran di disk `public`/S3-compatible, path per modul.
- Metadata file di tabel `documents`/`attachments` dengan checksum.
- Preview PDF, gambar; download terotorisasi.
- Retensi & arsip sesuai kebijakan.

---

## 6. RBAC & Matriks Peran

### 6.1 Peran existing

| Peran | Slug | Deskripsi |
| --- | --- | --- |
| Administrator Sistem | `admin` | Akses penuh |
| Direksi | `direksi` | Akses penuh, approval tertinggi |
| General Manager | `general_manager` | Approval lintas departemen |
| Sekretaris | `sekretaris` | Verifikasi cuti, administrasi |
| Manager | `manager` | Approval tim/departemen |
| Supervisor | `supervisor` | Approval unit |
| Staff | `staff` | Operasional personal |

### 6.2 Peran baru yang diusulkan

| Peran | Slug | Deskripsi |
| --- | --- | --- |
| HR / Personalia | `hr` | Data karyawan, payroll, klaim, cuti |
| Finance Officer | `finance` | Invoice, AR, kas/bank, pajak |
| Procurement Officer | `procurement` | PR, RFQ, PO, vendor |
| Legal Officer | `legal` | Kontrak, addendum, bank garansi |
| Sales / Account Manager | `sales` | Lead, tender, opportunity, klien |
| Support Engineer | `support` | Tiket, SLA, kunjungan |
| Asset Officer | `asset_officer` | Inventaris, mutasi, opname |
| Warehouse / Logistik | `warehouse` | Gudang, surat jalan, BAST |
| Auditor Internal | `auditor` | Read-only + audit |
| System Administrator | `system-administrator` | Konfigurasi teknis & workflow |
| Project Manager | `project_manager` | Eksekusi proyek & timesheet |

### 6.3 Matriks akses ringkas

| Modul | Admin/Direksi | Manager/PM | Finance | Procurement | Legal | Sales | Support | Asset/Warehouse | Staff |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| CRM | CRUD | R | R | — | R | CRUD | R | — | — |
| Contract | CRUD | R | R | R | CRUD | R | R | — | R |
| Project | CRUD | CRUD | R | R | R | R | R | R | R+timesheet |
| Asset | CRUD | R | R | R | — | — | R | CRUD | R |
| Logistics | CRUD | R | R | R | — | — | R | CRUD | R |
| Correspondence | CRUD | CRUD | R | R | R | R | R | R | CRUD |
| Procurement | CRUD | R | R | CRUD | R | — | — | R | — |
| Finance | CRUD | R | CRUD | R | R | — | — | — | — |
| Helpdesk | CRUD | R | — | — | — | — | CRUD | — | R |
| Payroll | CRUD | R | R | — | — | — | — | — | R (self) |
| Resource | CRUD | CRUD | R | R | — | — | R | — | R (self) |
| Approval | CRUD | Approve | Approve | Approve | Approve | Approve | — | Approve | Approve (self) |
| Analytics | R | R | R | R | R | R | R | R | — |

`R = read`, `CRUD = full`, `— = tidak ada akses default`.

---

## 7. Layanan Lintas Modul (Cross-cutting)

### 7.1 Approval Workflow Engine (`/approval`)

Semua transaksi yang butuh persetujuan memakai satu mesin:

- Definisi workflow: entitas, langkah, approver (role/user), kondisi nominal,
  SLA.
- Instance: `approval_requests` (entitas + status) dan `approval_steps`.
- Aksi: approve, reject, return/revisi, delegate, escalate.
- Sumber: pengadaan, pengeluaran, surat keluar, surat jalan, klaim, kontrak,
  perubahan aset.
- Notifikasi in-app + email, tampil di panel inbox approval.

### 7.2 Penomoran Dokumen

Format: `<KODE>/<UNIT>/<ROMAWI BULAN>/<TAHUN>/<URUT>`, contoh
`SJ/RST/XI/2026/0042`. Nomor dihasilkan atomik per jenis dokumen, per tahun,
dengan prefix yang bisa dikonfigurasi di General Setting.

### 7.3 Notifikasi

- In-app (bell) + email + opsional WhatsApp gateway.
- Event: approval, SLA breach, jatuh tempo invoice, kontrak hampir habis,
  stok minimum, tiket baru, reminder maintenance.

### 7.4 Audit & Keamanan

- Audit log untuk semua mutasi (model, ID, before/after, user, IP, waktu).
- Authorization per aksi, bukan hanya per menu.
- Soft delete + restore untuk data kritikal.
- Enkripsi untuk data sensitif (rekening, kredensial).
- Pemisahan tugas: pembuat PO tidak boleh menjadi approver pembayaran.

### 7.5 Import / Export

- Import Excel untuk master & transaksi massal (template + validasi baris).
- Export Excel/PDF untuk semua daftar dan dokumen cetak (kop surat, tanda
  tangan, QR verifikasi).

### 7.6 Mobile (Expo)

Prioritas mobile: absensi (existing), tiket helpdesk, kunjungan lapangan,
serah terima/BAST sederhana, upload bukti pengiriman, approval ringan,
timesheet.

---

## 8. Non-Functional Requirements

| Aspek | Target |
| --- | --- |
| Performa | Halaman index < 1.5s (data normal), query terindeks, pagination wajib |
| Keamanan | RBAC, CSRF, validasi server, enkripsi data sensitif, rate limit login |
| Ketersediaan | Backup harian DB + file, retensi 30 hari, restore teruji |
| Skalabilitas | Siap multi-cabang, jutaan baris audit log (arsip berkala) |
| Auditability | 100% transaksi mutasi tercatat |
| Aksesibilitas | Label form, kontras, navigasi keyboard |
| Lokalisasi | Bahasa Indonesia utama, siap multi-bahasa |
| Observability | Log terstruktur, error tracking, job queue untuk email/export |

---

## 9. Roadmap Implementasi

| Fase | Fokus | Modul | Estimasi |
| --- | --- | --- | --- |
| F0 — Fondasi | Approval engine, numbering, document storage, RBAC baru, module drawer | `approval`, `general-setting` | 3–4 pekan |
| F1 — Inti Operasional | Aset, surat jalan/BAST, persuratan, keuangan/tagihan, kontrak | `asset`, `logistics`, `correspondence`, `finance`, `contract` | 8–10 pekan |
| F2 — Komersial & Support | CRM, procurement, helpdesk | `crm`, `procurement`, `helpdesk` | 6–8 pekan |
| F3 — SDM & Insight | Payroll/klaim, timesheet/resource, analytics | `payroll`, `resource`, `analytics` | 6–8 pekan |

> Estimasi bersifat indikatif untuk 2–3 developer full-stack + 1 QA, tanpa
> memperhitungkan integrasi pihak ketiga (e-Faktur, bank, WhatsApp gateway).

---

## 10. Definition of Done (per modul)

Sebuah modul dianggap selesai jika:

1. Route, controller, model, migrasi, seeder, dan permission terdaftar.
2. Sidebar modul muncul sesuai role dan modul aktif.
3. CRUD utama + filter + pagination + export berjalan.
4. Alur approval (jika ada) terhubung ke engine dan teruji.
5. Audit log tercatat untuk semua mutasi.
6. Validasi server-side dan otorisasi per aksi diterapkan.
7. Unit/feature test lulus, termasuk otorisasi dan alur status.
8. Dokumentasi singkat (panduan pengguna) tersedia.
9. Tidak ada data sensitif terekspos di log/UI.

---

## 11. Daftar PRD

| No | File | Modul |
| --- | --- | --- |
| 00 | `README.md` | Blueprint & peta modul |
| 01 | `01-manajemen-aset.md` | Manajemen Aset & Inventaris |
| 02 | `02-logistik-surat-jalan.md` | Logistik, Surat Jalan & BAST |
| 03 | `03-persuratan.md` | Persuratan & Surat ke Daerah |
| 04 | `04-pengadaan.md` | Pengadaan & Vendor |
| 05 | `05-keuangan-tagihan.md` | Keuangan, Invoice & Piutang |
| 06 | `06-crm-klien.md` | CRM & Klien Daerah |
| 07 | `07-manajemen-kontrak.md` | Manajemen Kontrak & Addendum |
| 08 | `08-helpdesk-ticketing.md` | Helpdesk & Ticketing |
| 09 | `09-payroll-klaim.md` | Payroll, Lembur & Klaim |
| 10 | `10-timesheet-resource.md` | Timesheet & Resource Planning |
| 11 | `11-approval-workflow.md` | Approval Workflow Engine |
| 12 | `12-analitik-laporan.md` | Analitik & Pelaporan |

---

## 12. Asumsi & Pertanyaan Terbuka

1. Apakah ERP harus mendukung **multi-PT / multi-entitas legal**? (asumsi: ya,
   minimal struktur siap).
2. Integrasi pajak: apakah wajib e-Faktur / e-Bupot, atau ekspor CSV dulu?
3. WhatsApp gateway: penyedia mana yang disetujui?
4. Apakah ada integrasi dengan sistem pengadaan publik (LPSE/SIRUP) atau cukup
   pencatatan manual?
5. Kebijakan retensi dokumen & audit log (berapa tahun)?
6. Apakah payroll harus terhubung ke BPJS/PPh21 otomatis?
