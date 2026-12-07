# PRD — Analitik & Pelaporan

| Field | Nilai |
| --- | --- |
| Kode modul | `analytics` |
| Prefix URL | `/analytics` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P2 |
| Pemilik | Direksi / PMO |
| Dependensi | Semua modul (read-only) |

---

## 1. Latar Belakang

Setelah modul ERP berjalan, data tersebar di banyak transaksi: proyek, kontrak,
invoice, aset, tiket, timesheet, pengadaan. Manajemen membutuhkan satu tempat
untuk melihat kondisi bisnis secara ringkas dan berbasis data.

Tanpa lapisan analitik:

- Direksi harus membuka banyak modul untuk mengambil keputusan.
- Laporan dibuat manual dan tidak konsisten.
- Tren profitabilitas, piutang, dan SLA tidak terlihat.
- Sulit membandingkan kinerja antar proyek/daerah/tim.

Modul Analitik menyediakan dashboard, KPI, dan laporan lintas modul yang
konsisten dan dapat diekspor.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Keputusan berbasis data | 100% KPI utama tersedia real-time/harian |
| Efisiensi pelaporan | Waktu penyusunan laporan turun 70% |
| Konsistensi angka | Satu definisi KPI dipakai semua laporan |
| Aksesibilitas | Dashboard sesuai peran (eksekutif, PM, finance) |
| Performa | Dashboard utama < 3 detik (data agregat) |

---

## 3. Ruang Lingkup

### In-scope

- Dashboard eksekutif (ringkasan lintas modul).
- Dashboard per domain: proyek, keuangan/AR, penjualan, aset, helpdesk, SDM.
- Definisi KPI & rumus.
- Filter periode, klien/daerah, proyek, departemen.
- Drill-down dari angka ke daftar transaksi.
- Ekspor Excel/PDF.
- Laporan terjadwal (scheduled report) via email.
- Snapshot harian/bulanan untuk performa.

### Out-of-scope

- Data warehouse eksternal / BI tool pihak ketiga.
- Prediksi AI/ML (fase lanjutan).
- Analitik real-time streaming.

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Direksi | `direksi` | Semua dashboard |
| Manager/PM | `manager`, `project_manager` | Dashboard proyek/tim |
| Finance | `finance` | Dashboard keuangan |
| Sales | `sales` | Dashboard CRM |
| Support | `support` | Dashboard helpdesk |
| Auditor | `auditor` | Read-only |
| Staff | `staff` | Dashboard personal (opsional) |

Permission: `erp.analytics.dashboards`, `erp.analytics.reports`,
`erp.analytics.exports`, `erp.analytics.scheduled`.

---

## 5. Alur Bisnis

```text
Transaksi modul (project, finance, asset, dll.)
        ↓
Agregasi harian/malam (job) → tabel snapshot
        ↓
Dashboard membaca snapshot/agregat
        ↓
Filter & drill-down ke data detail
        ↓
Export / laporan terjadwal ke email
```

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| ANL-01 | Dashboard eksekutif | Direksi melihat ringkasan pendapatan, proyek, piutang, tiket. | Must |
| ANL-02 | Dashboard proyek | PM melihat progres, biaya, dan profitabilitas proyek. | Must |
| ANL-03 | Dashboard keuangan | Finance melihat AR aging, arus kas, invoice. | Must |
| ANL-04 | Dashboard CRM | Sales melihat pipeline & win rate. | Should |
| ANL-05 | Dashboard aset | Asset officer melihat nilai & aset jatuh tempo maintenance. | Should |
| ANL-06 | Dashboard helpdesk | Support melihat SLA & beban tiket. | Should |
| ANL-07 | Dashboard SDM | HR melihat kehadiran, utilisasi, lembur. | Should |
| ANL-08 | Filter global | Saya bisa memfilter dashboard per periode/klien/proyek. | Must |
| ANL-09 | Drill-down | Saya bisa klik angka untuk melihat daftar transaksi. | Should |
| ANL-10 | Export | Saya bisa mengekspor dashboard/laporan ke Excel/PDF. | Must |
| ANL-11 | Scheduled report | Saya bisa menjadwalkan laporan dikirim via email. | Should |
| ANL-12 | Perbandingan periode | Saya bisa membandingkan periode (MoM/YoY). | Should |
| ANL-13 | Definisi KPI | Admin bisa melihat/mengatur definisi & rumus KPI. | Could |
| ANL-14 | Snapshot | Sistem menyimpan snapshot untuk performa & audit angka. | Should |

---

## 7. Struktur Menu

```text
Analitik
├── Dashboard Eksekutif
├── Proyek & Profitabilitas
├── Keuangan & Piutang
├── Penjualan (CRM)
├── Aset
├── Helpdesk & SLA
├── SDM & Utilisasi
├── Laporan Terjadwal
└── Pengaturan KPI
```

---

## 8. Model Data (agregat & snapshot)

### `analytics_snapshots`
`id, metric_key, period_date, dimension_type, dimension_id, value_numeric,
value_json, created_at`
(unique: `metric_key, period_date, dimension_type, dimension_id`)

### `kpi_definitions`
`id, key, name, description, formula, unit, module, direction (higher|lower|
target), target_value, is_active, timestamps`

### `scheduled_reports`
`id, name, report_key, filters (json), frequency (daily|weekly|monthly),
recipients (json), format (excel|pdf), last_run_at, next_run_at, is_active,
created_by, timestamps`

### `report_runs`
`id, scheduled_report_id, status (queued|running|sent|failed), file_path,
error_message, started_at, finished_at, timestamps`

### `dashboard_layouts`
`id, user_id, role_id, dashboard_key, layout_json, timestamps`

---

## 9. Definisi KPI Utama

| KPI | Rumus | Modul |
| --- | --- | --- |
| Total pendapatan | Σ invoice terbayar pada periode | Finance |
| Piutang outstanding | Σ saldo invoice belum lunas | Finance |
| AR > 90 hari | Σ saldo invoice umur > 90 hari | Finance |
| Pipeline value | Σ nilai opportunity open | CRM |
| Win rate | opportunity won / (won+lost) | CRM |
| Proyek aktif | count project status active | Project |
| Profitabilitas proyek | pendapatan proyek − biaya proyek | Finance/Project |
| Utilisasi billable | jam billable / jam tersedia | Resource |
| SLA compliance | tiket selesai ≤ SLA / total tiket | Helpdesk |
| Nilai aset | Σ nilai buku aset aktif | Asset |
| Aset jatuh maintenance | count aset maintenance due ≤ 30 hari | Asset |
| Biaya pengadaan | Σ PO approved periode | Procurement |

---

## 10. Aturan Bisnis & Validasi

1. Angka dashboard harus konsisten dengan detail transaksi (dapat diaudit).
2. Snapshot dihitung oleh job terjadwal (mis. 00:30 harian).
3. Filter yang dipakai untuk export sama dengan filter dashboard.
4. Data sensitif (gaji) hanya tampil untuk role berwenang.
5. Scheduled report menyimpan filter saat dibuat; perubahan filter membuat
   jadwal baru.
6. Drill-down menghormati hak akses modul sumber.
7. KPI yang mengubah definisi harus diberi versi & tanggal berlaku.
8. Dashboard tidak melakukan query berat langsung ke tabel transaksi besar;
   gunakan snapshot/agregat.

---

## 11. Route/Endpoint Utama

```text
GET /analytics                         dashboard eksekutif
GET /analytics/projects                dashboard proyek
GET /analytics/finance                 dashboard keuangan
GET /analytics/crm                     dashboard CRM
GET /analytics/assets                  dashboard aset
GET /analytics/helpdesk                dashboard helpdesk
GET /analytics/hr                      dashboard SDM
GET /analytics/export                  ekspor dashboard
GET/POST /analytics/scheduled-reports
GET /analytics/kpi                     definisi KPI
```

---

## 12. Notifikasi & Integrasi

- Email laporan terjadwal.
- Peringatan KPI di bawah target (opsional).
- Integrasi semua modul (read-only, agregasi).
- Integrasi job scheduler Laravel (queue).
- Integrasi hak akses General Setting.

---

## 13. Laporan

1. Laporan eksekutif bulanan.
2. Profitabilitas per proyek/klien/daerah.
3. AR aging & collection.
4. Pipeline & win rate.
5. Utilisasi & biaya tenaga kerja.
6. Nilai & pergerakan aset.
7. SLA & kepuasan helpdesk.
8. Pengadaan & biaya vendor.

---

## 14. Acceptance Criteria

- [ ] Dashboard eksekutif menampilkan KPI utama dengan filter periode.
- [ ] Dashboard proyek & keuangan akurat dan dapat drill-down.
- [ ] Snapshot harian berjalan otomatis.
- [ ] Export Excel/PDF sesuai filter.
- [ ] Laporan terjadwal terkirim via email.
- [ ] Hak akses per dashboard & data sensitif diterapkan.
- [ ] Performa dashboard < 3 detik pada data agregat.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Dashboard eksekutif & keuangan dasar, snapshot harian |
| 2 | Dashboard proyek, CRM, helpdesk |
| 3 | Drill-down, export, scheduled report |
| 4 | Perbandingan periode, KPI lanjutan, personalisasi layout |

---

## 16. Risiko & Pertanyaan Terbuka

1. Siapa pemilik resmi definisi & target KPI?
2. Seberapa sering snapshot diperbarui (real-time vs harian)?
3. Apakah perlu akses dashboard untuk klien/pemda?
4. Format laporan eksekutif resmi seperti apa?
5. Berapa lama retensi snapshot & report runs?
