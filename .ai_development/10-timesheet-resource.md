# PRD — Timesheet & Resource Planning

| Field | Nilai |
| --- | --- |
| Kode modul | `resource` |
| Prefix URL | `/resource` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P2 |
| Pemilik | PMO / Project Manager |
| Dependensi | Project Management, HRM, Payroll, Contract |

---

## 1. Latar Belakang

RST mengalokasikan konsultan, developer, analyst, dan teknisi ke banyak proyek
daerah secara paralel. Saat ini worklog ada di level task (Project Management),
namun belum ada rekap timesheet mingguan/bulanan, kapasitas tim, dan utilisasi
per konsultan.

Akibatnya:

- Sulit mengetahui beban kerja tiap orang.
- Utilisasi billable vs non-billable tidak terukur.
- Perencanaan resource proyek berikutnya tidak berbasis data.
- Lembur & biaya tenaga kerja sulit dihitung per proyek.

Modul Timesheet & Resource Planning menjembatani eksekusi proyek dengan HRM,
payroll, dan profitabilitas proyek.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Akurasi waktu | 100% jam proyek tercatat via timesheet |
| Utilisasi | Utilisasi billable ≥ 75% (target manajemen) |
| Perencanaan | 0 bentrok alokasi > 100% kapasitas |
| Ketepatan | Timesheet disetujui sebelum cutoff payroll |
| Profitabilitas | Biaya tenaga kerja per proyek terhitung |

---

## 3. Ruang Lingkup

### In-scope

- Timesheet harian/mingguan per proyek & task.
- Approval timesheet oleh PM/Manager.
- Alokasi resource (siapa di proyek apa, berapa persen).
- Kalender kapasitas tim (termasuk cuti & hari libur).
- Utilisasi & beban kerja.
- Billable vs non-billable.
- Integrasi ke proyek, HRM, payroll.
- Laporan resource & forecast sederhana.

### Out-of-scope

- Optimasi penjadwalan otomatis (AI).
- Integrasi alat eksternal (Jira/Trello).

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Staff/Konsultan | `staff` | Isi & kirim timesheet sendiri |
| Project Manager | `project_manager`, `manager` | Approve timesheet, atur alokasi |
| PMO | `project_manager` | Lihat semua utilisasi |
| HR | `hr` | Lihat jam & cuti |
| Finance | `finance` | Lihat biaya tenaga kerja |
| Direksi | `direksi` | Lihat semua |

Permission: `erp.resource.timesheets`, `erp.resource.allocations`,
`erp.resource.utilization`, `erp.resource.capacity`.

---

## 5. Alur Bisnis

```text
PM membuat alokasi resource ke proyek (persentase/periode)
        ↓
Konsultan mengisi timesheet harian (proyek, task, jam, deskripsi)
        ↓
Submit timesheet mingguan/bulanan
        ↓
Approval PM/Manager
        ↓
Rekap jam ──► Lembur (Payroll) & biaya proyek (Finance)
        ↓
Analisis utilisasi & kapasitas
```

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| RES-01 | Isi timesheet | Saya bisa mencatat jam kerja per proyek/task per hari. | Must |
| RES-02 | Weekly view | Saya bisa melihat & mengisi timesheet dalam tampilan mingguan. | Must |
| RES-03 | Submit & approval | Saya bisa submit dan PM dapat approve/reject. | Must |
| RES-04 | Alokasi resource | PM bisa mengalokasikan anggota ke proyek dengan persentase. | Must |
| RES-05 | Kalender kapasitas | Saya bisa melihat kapasitas tim & bentrok alokasi. | Must |
| RES-06 | Utilisasi | Saya bisa melihat utilisasi billable/non-billable per orang. | Must |
| RES-07 | Integrasi cuti | Cuti & hari libur mengurangi kapasitas otomatis. | Should |
| RES-08 | Lembur | Jam lebih dapat ditandai sebagai lembur untuk payroll. | Should |
| RES-09 | Billable rate | Setiap proyek/role punya tarif untuk biaya tenaga kerja. | Should |
| RES-10 | Recall/revisi | Timesheet yang ditolak dapat direvisi & submit ulang. | Must |
| RES-11 | Laporan | Rekap jam per proyek, orang, periode. | Must |
| RES-12 | Export | Timesheet dapat diekspor Excel/PDF. | Should |

---

## 7. Struktur Menu

```text
Resource
├── Dashboard Resource
├── Timesheet Saya
├── Approval Timesheet
├── Alokasi Resource
├── Kapasitas Tim
├── Utilisasi
├── Master
│   ├── Kategori Aktivitas
│   └── Tarif/Billable Rate
└── Laporan
```

---

## 8. Model Data

### `timesheets`
`id, user_id, period_start, period_end, total_hours, billable_hours,
status (draft|submitted|approved|rejected|locked), submitted_at, approved_by,
approved_at, rejection_reason, timestamps`

### `timesheet_entries`
`id, timesheet_id, date, project_id, task_id, activity_category_id,
hours, is_billable, is_overtime, description, timestamps`

### `resource_allocations`
`id, user_id, project_id, role, allocation_percent, start_date, end_date,
status (planned|active|completed|cancelled), notes, created_by, timestamps`

### `activity_categories`
`id, name, is_billable, is_active, timestamps`

### `billing_rates`
`id, project_id, role, hourly_rate, currency, valid_from, valid_to, timestamps`

### `capacity_calendars`
`id, user_id, date, available_hours, source (default|leave|holiday|override),
notes, timestamps`

---

## 9. Status & Lifecycle

| Entitas | Alur |
| --- | --- |
| Timesheet | draft → submitted → approved (atau rejected → draft) → locked |
| Alokasi | planned → active → completed (atau cancelled) |

---

## 10. Aturan Bisnis & Validasi

1. Total jam per hari tidak melebihi batas wajar (mis. 24 jam) dan kapasitas.
2. Timesheet mingguan harus diisi minimal X jam untuk dapat submit.
3. Timesheet `approved/locked` tidak dapat diubah tanpa pembukaan oleh admin.
4. Jam lembur harus ditandai dan memerlukan approval.
5. Alokasi resource > 100% kapasitas memunculkan peringatan/bentrok.
6. Cuti & hari libur otomatis mengurangi kapasitas.
7. Biaya tenaga kerja dihitung dari jam × tarif role/proyek.
8. Cutoff timesheet harus sebelum proses payroll.

---

## 11. Route/Endpoint Utama

```text
GET/POST /resource/timesheets
POST     /resource/timesheets/{id}/submit
POST     /resource/timesheets/{id}/approve
GET/POST /resource/allocations
GET      /resource/capacity
GET      /resource/utilization
GET      /resource/export
```

---

## 12. Notifikasi & Integrasi

- Pengingat isi timesheet mingguan.
- Notifikasi timesheet menunggu approval / ditolak.
- Peringatan overallocation.
- Integrasi Project Management (task/worklog).
- Integrasi HRM (cuti, hari libur).
- Integrasi Payroll (lembur & jam).
- Integrasi Finance (biaya tenaga kerja proyek).
- Integrasi Analytics (utilisasi).

---

## 13. Laporan

1. Timesheet per orang/periode.
2. Jam per proyek & task.
3. Utilisasi per karyawan/tim.
4. Billable vs non-billable.
5. Bentrok alokasi & kapasitas.
6. Biaya tenaga kerja per proyek.
7. Forecast beban tim.

---

## 14. Acceptance Criteria

- [ ] Konsultan dapat mengisi & submit timesheet mingguan.
- [ ] PM dapat approve/reject dengan catatan.
- [ ] Alokasi resource mencegah bentrok kapasitas.
- [ ] Utilisasi tampil per orang & tim.
- [ ] Cuti/libur mengurangi kapasitas.
- [ ] Biaya tenaga kerja proyek terhitung.
- [ ] Export & laporan berjalan.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Timesheet harian/mingguan, submit & approval |
| 2 | Alokasi resource & kapasitas |
| 3 | Utilisasi, billable rate, integrasi payroll/finance |
| 4 | Forecast, laporan lanjutan |

---

## 16. Risiko & Pertanyaan Terbuka

1. Periode timesheet resmi (mingguan/bulanan) & cutoff?
2. Apakah semua jam harus billable ke proyek atau ada non-billable?
3. Bagaimana skema tarif (per role, per proyek, per klien)?
4. Apakah timesheet terhubung langsung ke task Project Management?
5. Siapa yang berwenang membuka timesheet yang sudah locked?
