# PRD — Payroll, Lembur & Klaim

| Field | Nilai |
| --- | --- |
| Kode modul | `payroll` |
| Prefix URL | `/payroll` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P2 |
| Pemilik | HR / Finance |
| Dependensi | HRM, Approval Workflow, Finance, Timesheet |

---

## 1. Latar Belakang

Penggajian RST mencakup gaji pokok, tunjangan, potongan, lembur, klaim
perjalanan dinas ke daerah, reimbursement, dan potongan kehadiran. Sebagian
proses masih manual sehingga rawan kesalahan dan lambat.

Masalah yang ingin diselesaikan:

- Perhitungan lembur & potongan tidak konsisten.
- Klaim perjalanan dinas daerah menumpuk.
- Data kehadiran (HRM) tidak otomatis masuk payroll.
- Slip gaji tidak terdistribusi aman.
- Tidak ada jejak approval & audit perubahan gaji.

Modul Payroll mengotomatiskan perhitungan dan distribusi, terintegrasi ke HRM,
Timesheet, dan Finance.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Ketepatan waktu gaji | 100% payroll diproses tepat jadwal |
| Akurasi | 0 selisih perhitungan yang tidak tercatat |
| Otomasi | Komponen dari absensi/lembur/klaim otomatis |
| Keamanan | Data gaji hanya diakses HR/Finance terkait |
| Transparansi | 100% slip gaji terdistribusi & dapat diunduh |

---

## 3. Ruang Lingkup

### In-scope

- Periode payroll bulanan.
- Komponen gaji: pokok, tunjangan tetap/variabel, potongan.
- Lembur (dari timesheet/absensi) & potongan kehadiran.
- Klaim perjalanan dinas & reimbursement.
- PPh 21 sederhana & potongan lain.
- Slip gaji (PDF, akses aman).
- Approval payroll sebelum pembayaran.
- Ekspor transfer bank.
- Riwayat & audit perubahan gaji.

### Out-of-scope

- Integrasi BPJS / DJP Online otomatis (fase lanjutan).
- Payroll multi-negara.
- Perhitungan pajak kompleks.

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| HR | `hr` | Data gaji, komponen, periode |
| Finance | `finance` | Verifikasi & pembayaran |
| Direksi | `direksi` | Approval payroll |
| Manager | `manager` | Approval lembur/klaim tim |
| Staff | `staff` | Lihat slip & ajukan klaim |
| Auditor | `auditor` | Read-only |

Permission: `erp.payroll.periods`, `erp.payroll.salaries`,
`erp.payroll.overtime`, `erp.payroll.claims`, `erp.payroll.payslips`.

---

## 5. Alur Bisnis

```text
Tutup periode absensi & timesheet
        ↓
Sistem kumpulkan komponen (gaji, lembur, potongan, klaim)
        ↓
HR review & hitung payroll
        ↓
Approval (Manager → HR → Direksi)
        ↓
Generate slip gaji
        ↓
Pembayaran (transfer bank) ──► Ekspor file bank
        ↓
Distribusi slip gaji & arsip
```

### Alur klaim

```text
Staff ajukan klaim (biaya perjalanan/operasional) + bukti
        ↓
Approval atasan (Manager)
        ↓
Verifikasi Finance/HR
        ↓
Masuk komponen payroll / reimbursement ──► Dibayar
```

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| PAY-01 | Periode payroll | Saya bisa membuat periode payroll dan mengunci periode. | Must |
| PAY-02 | Komponen gaji | Saya bisa mengatur komponen gaji per karyawan. | Must |
| PAY-03 | Gaji pokok | Saya bisa mengelola gaji pokok & tunjangan. | Must |
| PAY-04 | Lembur | Sistem menghitung lembur dari data absensi/timesheet. | Must |
| PAY-05 | Potongan | Sistem menghitung potongan keterlambatan/absen. | Must |
| PAY-06 | PPh 21 | Saya bisa menghitung potongan pajak sederhana. | Should |
| PAY-07 | Klaim | Staff dapat mengajukan klaim dengan bukti. | Must |
| PAY-08 | Approval klaim | Klaim melalui approval atasan & verifikasi. | Must |
| PAY-09 | Slip gaji | Saya bisa generate slip gaji PDF per karyawan. | Must |
| PAY-10 | Distribusi | Slip gaji dapat diunduh aman oleh karyawan. | Must |
| PAY-11 | Ekspor transfer | Saya bisa mengekspor daftar transfer bank. | Should |
| PAY-12 | Rekap payroll | Saya bisa melihat rekap gaji per periode/departemen. | Must |
| PAY-13 | Audit | Perubahan gaji tercatat dengan alasan. | Must |
| PAY-14 | Multi-komponen | Tunjangan/potongan fleksibel per karyawan. | Should |

---

## 7. Struktur Menu

```text
Payroll
├── Dashboard Payroll
├── Periode Payroll
│   ├── Periode Aktif
│   ├── Proses
│   └── Riwayat
├── Data Gaji
│   ├── Komponen Gaji
│   └── Gaji Karyawan
├── Lembur & Potongan
├── Klaim & Reimbursement
├── Slip Gaji
├── Transfer Bank
├── Master Komponen
└── Laporan
```

---

## 8. Model Data

### `payroll_periods`
`id, code, period (YYYY-MM), start_date, end_date, status (open|processing|
review|approved|paid|closed), locked_at, processed_by, approved_by, timestamps`

### `salary_components`
`id, code, name, type (earning|deduction), category (fixed|variable|
attendance|overtime|tax|other), calc_method (fixed|percentage|formula|manual),
is_taxable, is_active, timestamps`

### `employee_salaries`
`id, user_id, effective_date, base_salary, currency, is_active, notes,
created_by, timestamps`

### `employee_salary_components`
`id, employee_salary_id, salary_component_id, amount, percentage, is_active`

### `payroll_runs`
`id, payroll_period_id, user_id, base_salary, total_earnings, total_deductions,
gross_salary, tax_amount, net_salary, status (draft|calculated|approved|paid),
calculated_at, approved_at, paid_at, notes, timestamps`

### `payroll_items`
`id, payroll_run_id, salary_component_id, type, description, amount, notes`

### `overtime_requests`
`id, user_id, date, start_time, end_time, hours, reason, project_id,
status (submitted|approved|rejected), approved_by, approval_request_id,
timestamps`

### `expense_claims`
`id, document_number, user_id, type (travel|operational|reimbursement),
project_id, date_from, date_to, destination, description, total_amount,
status (draft|submitted|approved|rejected|paid), approval_request_id,
paid_at, timestamps`

### `expense_claim_items`
`id, expense_claim_id, category, description, date, amount, receipt_path`

### `payslips`
`id, payroll_run_id, user_id, document_number, file_path, generated_at,
downloaded_at, timestamps`

---

## 9. Status & Lifecycle

| Entitas | Alur |
| --- | --- |
| Periode | open → processing → review → approved → paid → closed |
| Payroll run | draft → calculated → approved → paid |
| Klaim | draft → submitted → approved → paid (atau rejected) |
| Lembur | submitted → approved/rejected |

---

## 10. Aturan Bisnis & Validasi

1. Periode payroll yang sudah `closed` tidak dapat diubah.
2. Gaji pokok hanya dapat diubah HR/Admin dengan alasan & audit.
3. Lembur melebihi batas per bulan perlu approval khusus.
4. Potongan kehadiran dihitung dari HRM dengan aturan yang terdokumentasi.
5. Klaim wajib memiliki bukti (nota/kuitansi).
6. Klaim perjalanan harus terhubung ke proyek/tujuan.
7. Payroll tidak dapat dibayar tanpa approval Direksi/Finance.
8. Slip gaji hanya dapat diakses pemilik & HR/Finance.
9. Ekspor transfer harus sesuai rekening terdaftar.
10. Perubahan setelah pembayaran hanya via koreksi periode berikutnya.

---

## 11. Route/Endpoint Utama

```text
GET/POST /payroll/periods
POST     /payroll/periods/{id}/process
POST     /payroll/periods/{id}/approve
GET      /payroll/periods/{id}/runs
GET      /payroll/payslips
GET      /payroll/payslips/{id}/download
GET/POST /payroll/overtime
GET/POST /payroll/claims
POST     /payroll/claims/{id}/approve
GET      /payroll/export/bank-transfer
GET      /payroll/reports/summary
```

---

## 12. Notifikasi & Integrasi

- Notifikasi periode payroll dibuka/ditutup.
- Notifikasi slip gaji tersedia.
- Notifikasi klaim/lembur menunggu approval.
- Integrasi HRM (absensi & cuti) untuk potongan.
- Integrasi Timesheet untuk lembur.
- Integrasi Finance untuk pembayaran & jurnal.
- Integrasi email untuk distribusi slip (link aman).

---

## 13. Laporan

1. Rekap payroll per periode/departemen.
2. Rincian gaji per karyawan.
3. Rekap lembur & potongan.
4. Rekap klaim & reimbursement.
5. PPh 21 per periode.
6. Daftar transfer bank.
7. Audit perubahan gaji.

---

## 14. Acceptance Criteria

- [ ] Periode payroll dapat dibuat dan diproses.
- [ ] Komponen gaji dapat diatur per karyawan.
- [ ] Lembur & potongan terhitung otomatis dari data terkait.
- [ ] Klaim dapat diajukan dan di-approve.
- [ ] Slip gaji dihasilkan dan diunduh aman.
- [ ] Ekspor transfer bank tersedia.
- [ ] Hak akses gaji ketat & audit log berjalan.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Periode, data gaji, komponen, payroll run dasar |
| 2 | Lembur, potongan, klaim & approval |
| 3 | PPh 21, slip gaji, ekspor transfer |
| 4 | Integrasi BPJS/DJP, laporan lanjutan |

---

## 16. Risiko & Pertanyaan Terbuka

1. Apakah payroll harus terintegrasi BPJS & DJP Online?
2. Metode perhitungan PPh 21 yang dipakai (gross/gross-up)?
3. Aturan lembur & potongan keterlambatan resmi?
4. Apakah karyawan kontrak/proyek punya skema payroll berbeda?
5. Kebijakan penyimpanan slip gaji (berapa tahun)?
