# PRD — CRM & Klien Daerah

| Field | Nilai |
| --- | --- |
| Kode modul | `crm` |
| Prefix URL | `/crm` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P2 |
| Pemilik | Sales / Account Manager |
| Dependensi | General Setting, Contract, Project Management, Correspondence, Finance |

---

## 1. Latar Belakang

Klien utama RST adalah pemerintah daerah (Pemda, OPD/Dinas, Badan, Kecamatan,
Desa). Siklus penjualan bersifat relationship-driven dan panjang: dimulai dari
lead/tender, presentasi, penawaran, negosiasi, hingga kontrak. Informasi klien
dan peluang saat ini tersebar di email, kontak pribadi, dan dokumen.

Akibatnya:

- Peluang/tender terlewat atau tidak terfollow-up.
- Riwayat komunikasi dengan OPD tidak terdokumentasi.
- Sulit mengetahui status setiap daerah/OPD.
- Relasi antara kontrak, proyek, dan penagihan tidak terlihat.

Modul CRM menjadi pusat data klien daerah dan pipeline penjualan.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Konversi peluang | Win rate tender meningkat 15% |
| Follow-up | 100% peluang punya aktivitas follow-up terjadwal |
| Visibilitas pipeline | Nilai pipeline & probabilitas real-time |
| Retensi klien | 100% klien punya kontak & riwayat interaksi |
| Sinergi | 100% kontrak/proyek terhubung ke klien CRM |

---

## 3. Ruang Lingkup

### In-scope

- Master klien (daerah, OPD, instansi) & kontak.
- Lead & sumber lead.
- Tender/opportunity dengan tahapan pipeline.
- Aktivitas sales (call, meeting, kunjungan, presentasi).
- Penawaran (quotation) & versi.
- Konversi opportunity → contract/project.
- Riwayat interaksi & dokumen.
- Target & laporan sales.

### Out-of-scope

- Integrasi langsung LPSE/SIRUP (fase lanjutan).
- Marketing automation kompleks.
- Portal klien self-service.

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Sales/AM | `sales` | CRUD lead, opportunity, aktivitas, quotation |
| Manager | `manager` | Lihat semua, approval diskon |
| Direksi | `direksi` | Lihat semua |
| Legal | `legal` | Lihat kontrak/klien |
| Finance | `finance` | Lihat klien & nilai |
| PM | `project_manager` | Lihat klien proyek |

Permission: `erp.crm.leads`, `erp.crm.opportunities`, `erp.crm.clients`,
`erp.crm.contacts`, `erp.crm.activities`, `erp.crm.quotations`.

---

## 5. Alur Bisnis

```text
Lead (dari tender/referensi/kunjungan)
        ↓
Kualifikasi (valid/tidak) ──► Opportunity
        ↓
Pipeline: Prospecting → Qualification → Proposal → Negotiation → Won/Lost
        ↓
Quotation & presentasi ──► Follow-up
        ↓
Won ──► Buat Kontrak ──► Buat Project ──► Finance
```

### Tahapan pipeline (default)

| Tahap | Probabilitas | Kriteria keluar |
| --- | --- | --- |
| Prospecting | 10% | Kontak awal terjalin |
| Qualification | 25% | Kebutuhan & anggaran teridentifikasi |
| Proposal | 50% | Penawaran dikirim |
| Negotiation | 75% | Negosiasi harga/ruang lingkup |
| Won | 100% | Kontrak disetujui |
| Lost | 0% | Alasan kekalahan dicatat |

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| CRM-01 | Master klien | Saya bisa mengelola data daerah/OPD/instansi beserta alamat & kontak. | Must |
| CRM-02 | Kontak | Saya bisa menyimpan banyak kontak per klien dengan jabatan. | Must |
| CRM-03 | Lead | Saya bisa mencatat lead dari tender/referensi/kunjungan. | Must |
| CRM-04 | Kualifikasi | Saya bisa mengubah lead menjadi opportunity atau menandainya lost. | Must |
| CRM-05 | Pipeline | Saya bisa memindahkan opportunity antar tahap (kanban). | Must |
| CRM-06 | Aktivitas | Saya bisa mencatat call, meeting, kunjungan, dan follow-up. | Must |
| CRM-07 | Reminder | Saya mendapat pengingat aktivitas & follow-up. | Should |
| CRM-08 | Quotation | Saya bisa membuat penawaran bernomor dan versi. | Must |
| CRM-09 | Approval diskon | Penawaran dengan diskon tertentu perlu approval. | Should |
| CRM-10 | Konversi | Opportunity won dapat dikonversi menjadi kontrak/proyek. | Must |
| CRM-11 | Riwayat | Saya bisa melihat timeline interaksi & dokumen klien. | Must |
| CRM-12 | Target sales | Saya bisa menetapkan target dan melihat pencapaian. | Should |
| CRM-13 | Peta wilayah | Saya bisa melihat sebaran klien per provinsi/kabupaten. | Could |
| CRM-14 | Import/export | Data klien/lead dapat diimpor/diekspor. | Should |

---

## 7. Struktur Menu

```text
CRM
├── Dashboard CRM
├── Klien
│   ├── Daerah/Instansi
│   ├── Kontak
│   └── Riwayat
├── Lead
├── Opportunity (Pipeline)
├── Aktivitas
├── Penawaran (Quotation)
├── Target & Pencapaian
├── Master
│   ├── Sumber Lead
│   ├── Kategori Instansi
│   └── Tahap Pipeline
└── Laporan
```

---

## 8. Model Data

### `clients`
`id, code, name, type (pemda|opd|badan|kecamatan|desa|swasta), parent_id,
province, city, district, address, phone, email, website, npwp, status
(prospect|active|inactive), owner_user_id, notes, timestamps, deleted_at`

### `client_contacts`
`id, client_id, name, position, phone, email, is_primary, notes, timestamps`

### `leads`
`id, code, name, source (tender|referral|website|event|cold_call|other),
client_id, contact_name, phone, email, estimated_value, status
(new|qualified|converted|lost), owner_user_id, notes, timestamps`

### `opportunities`
`id, code, title, client_id, lead_id, stage_id, estimated_value, probability,
expected_close_date, owner_user_id, status (open|won|lost), lost_reason,
description, timestamps`

### `pipeline_stages`
`id, name, sort, probability, is_won, is_lost, is_active, timestamps`

### `crm_activities`
`id, type (call|meeting|visit|presentation|email|other), subject,
opportunity_id, client_id, contact_id, scheduled_at, completed_at, outcome,
notes, owner_user_id, created_by, timestamps`

### `quotations`
`id, document_number, version, opportunity_id, client_id, date, valid_until,
currency, subtotal, discount, tax, total, status (draft|sent|approved|
rejected|expired|accepted), approval_request_id, attachment_path, created_by,
timestamps`

### `quotation_items`
`id, quotation_id, description, qty, unit, unit_price, discount, subtotal`

### `sales_targets`
`id, user_id, period (YYYY-MM), target_amount, achieved_amount, timestamps`

---

## 9. Status & Lifecycle

| Entitas | Alur |
| --- | --- |
| Lead | new → qualified → converted (atau lost) |
| Opportunity | open (pindah stage) → won/lost |
| Quotation | draft → sent → accepted/expired/rejected |
| Klien | prospect → active → inactive |

---

## 10. Aturan Bisnis & Validasi

1. Opportunity wajib punya klien dan nilai estimasi.
2. Tahap pipeline tidak boleh melompati tahap `won` tanpa penawaran (kecuali
   diatur admin).
3. Opportunity `won` wajib memiliki alasan/penawaran terkait.
4. Opportunity `lost` wajib memiliki alasan kekalahan.
5. Satu klien dapat memiliki banyak kontak; hanya satu `is_primary`.
6. Penawaran memiliki versi; versi lama tidak boleh dihapus.
7. Diskon di atas ambang wajib approval.
8. Konversi ke kontrak membuat tautan dua arah.
9. Data klien tidak boleh dihapus permanen; gunakan status inactive.
10. Semua perubahan tahap tercatat di riwayat.

---

## 11. Route/Endpoint Utama

```text
GET/POST /crm/clients
GET/POST /crm/contacts
GET/POST /crm/leads
POST     /crm/leads/{id}/qualify
GET/POST /crm/opportunities
POST     /crm/opportunities/{id}/stage
POST     /crm/opportunities/{id}/convert
GET/POST /crm/activities
GET/POST /crm/quotations
GET      /crm/quotations/{id}/print
GET      /crm/targets
GET      /crm/reports/pipeline
```

---

## 12. Notifikasi & Integrasi

- Pengingat aktivitas & follow-up.
- Notifikasi opportunity tidak ada aktivitas > X hari.
- Notifikasi penawaran akan kedaluwarsa.
- Integrasi Contract: konversi opportunity won.
- Integrasi Project: pembuatan proyek dari kontrak.
- Integrasi Correspondence: surat penawaran ke daerah.
- Integrasi Finance: nilai pipeline & penagihan.
- Integrasi email untuk aktivitas & penawaran.

---

## 13. Laporan

1. Pipeline per tahap & nilai.
2. Win/loss ratio & alasan kekalahan.
3. Aktivitas sales per user/periode.
4. Pencapaian target sales.
5. Klien aktif vs prospek.
6. Penawaran terkirim & status.
7. Sebaran klien per wilayah.

---

## 14. Acceptance Criteria

- [ ] Klien & kontak dapat dikelola dengan relasi yang benar.
- [ ] Lead dapat dikualifikasi dan dikonversi menjadi opportunity.
- [ ] Pipeline kanban berfungsi dan menyimpan tahap.
- [ ] Aktivitas & reminder berjalan.
- [ ] Quotation bernomor dapat dicetak PDF.
- [ ] Opportunity won dapat dikonversi ke kontrak/proyek.
- [ ] Laporan pipeline & win rate tersedia.
- [ ] Hak akses sales vs manager diterapkan.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Klien, kontak, lead, opportunity dasar |
| 2 | Pipeline kanban, aktivitas, reminder |
| 3 | Quotation, approval, konversi kontrak/proyek |
| 4 | Target sales, laporan lanjutan, peta wilayah |

---

## 16. Risiko & Pertanyaan Terbuka

1. Apakah perlu integrasi LPSE/SIRUP untuk menangkap tender otomatis?
2. Bagaimana definisi resmi tahap pipeline & probabilitas?
3. Apakah penawaran harus mengikuti format resmi perusahaan?
4. Siapa yang berwenang approve diskon dan pada ambang berapa?
5. Apakah data klien perlu disinkronkan dengan sistem pemda?
