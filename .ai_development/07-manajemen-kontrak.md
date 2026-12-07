# PRD — Manajemen Kontrak & Addendum

| Field | Nilai |
| --- | --- |
| Kode modul | `contract` |
| Prefix URL | `/contract` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P1 |
| Pemilik | Legal Officer / PMO |
| Dependensi | CRM, Project Management, Finance, Approval Workflow, Document Storage |

---

## 1. Latar Belakang

Setiap proyek daerah RST berlandaskan kontrak dengan pemerintah daerah. Kontrak
mengatur ruang lingkup, nilai, termin pembayaran, jangka waktu, retensi, jaminan
pelaksanaan, SLA, dan sanksi. Dokumen kontrak, addendum, dan jaminan sering
tersimpan terpisah tanpa pemantauan masa berlaku.

Risiko yang timbul:

- Kontrak/addendum hilang atau tidak terarsip.
- Jatuh tempo jaminan/retensi terlewat.
- Milestone pembayaran tidak terpantau.
- Perubahan ruang lingkup tidak terdokumentasi.
- Sulit menelusuri kewajiban legal per proyek.

Modul Manajemen Kontrak menjadi arsip resmi dan mesin pemantau kewajiban kontrak.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Arsip lengkap | 100% kontrak aktif punya dokumen digital |
| Kepatuhan waktu | 0 jaminan/retensi terlewat |
| Ketertelusuran | 100% addendum terhubung ke kontrak induk |
| Pengendalian milestone | 100% termin punya status & tanggal |
| Mitigasi risiko | Peringatan H-90/H-30 untuk kontrak berakhir |

---

## 3. Ruang Lingkup

### In-scope

- Registrasi kontrak & dokumen.
- Addendum/amandemen dengan nomor & versi.
- Milestone/termin pembayaran.
- Jaminan pelaksanaan/pemeliharaan (bank garansi) & retensi.
- SLA & sanksi (denda keterlambatan).
- Kalender kewajiban & reminder.
- Tautan ke klien, proyek, invoice, surat.
- Approval perubahan kontrak.
- Arsip & versi dokumen.

### Out-of-scope

- Penyusunan draft kontrak otomatis berbasis AI.
- e-Signature tersertifikasi (fase lanjutan).

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Legal Officer | `legal` | CRUD kontrak, addendum, jaminan |
| PM/Manager | `manager`, `project_manager` | Lihat, ajukan addendum |
| Finance | `finance` | Lihat milestone, termin, retensi |
| Direksi | `direksi` | Approval kontrak/addendum |
| Auditor | `auditor` | Read-only |
| Staff | `staff` | Lihat kontrak terkait proyeknya |

Permission: `erp.contract.contracts`, `erp.contract.addendums`,
`erp.contract.milestones`, `erp.contract.guarantees`, `erp.contract.reminders`.

---

## 5. Alur Bisnis

```text
Opportunity Won / Penunjukan Langsung
        ↓
Draft & Review Kontrak (Legal)
        ↓
Approval (Direksi)
        ↓
Kontrak Aktif ──► Buat Project ──► Milestone & Termin
        ↓
Pelaksanaan ──► Addendum (jika ada perubahan)
        ↓
Jaminan & Retensi dipantau ──► Reminder
        ↓
Kontrak Selesai / Berakhir ──► Arsip
```

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| CTR-01 | Registrasi kontrak | Saya bisa mencatat kontrak dengan nomor, klien, nilai, tanggal, dan dokumen. | Must |
| CTR-02 | Versi dokumen | Saya bisa mengunggah dan menyimpan versi dokumen kontrak. | Must |
| CTR-03 | Addendum | Saya bisa membuat addendum yang terhubung ke kontrak induk. | Must |
| CTR-04 | Approval | Kontrak/addendum melewati approval sebelum aktif. | Must |
| CTR-05 | Milestone | Saya bisa menetapkan milestone/termin beserta nilainya. | Must |
| CTR-06 | Jaminan | Saya bisa mencatat bank garansi/jaminan beserta masa berlaku. | Must |
| CTR-07 | Retensi | Saya bisa mencatat retensi dan jadwal pelepasannya. | Must |
| CTR-08 | Reminder | Sistem mengingatkan kontrak/jaminan yang akan berakhir. | Must |
| CTR-09 | SLA & sanksi | Saya bisa mencatat SLA dan ketentuan denda. | Should |
| CTR-10 | Tautan | Kontrak terhubung ke klien, proyek, invoice, dan surat. | Must |
| CTR-11 | Pencarian | Saya bisa mencari kontrak berdasarkan nomor, klien, status, tanggal. | Must |
| CTR-12 | Cetak ringkasan | Saya bisa mencetak ringkasan kontrak & daftar kewajiban. | Should |
| CTR-13 | Perpanjangan | Saya bisa mencatat perpanjangan kontrak. | Should |
| CTR-14 | Arsip | Kontrak berakhir diarsipkan dengan retensi. | Must |

---

## 7. Struktur Menu

```text
Kontrak
├── Dashboard Kontrak
├── Daftar Kontrak
│   ├── Aktif
│   ├── Akan Berakhir
│   ├── Selesai
│   └── Dibatalkan
├── Addendum
├── Milestone & Termin
├── Jaminan & Retensi
├── SLA & Sanksi
├── Kalender Kewajiban
├── Template & Klausul
└── Laporan
```

---

## 8. Model Data

### `contracts`
`id, document_number, title, client_id, project_id, type (project|maintenance|
service|other), start_date, end_date, signed_date, contract_value, currency,
payment_term, retention_rate, status (draft|review|approved|active|expired|
terminated|completed|cancelled), signer_company, signer_client, notes,
approval_request_id, created_by, timestamps, deleted_at`

### `contract_versions`
`id, contract_id, version, file_path, file_name, checksum, uploaded_by,
notes, created_at`

### `contract_addendums`
`id, contract_id, addendum_number, title, date, description, value_change,
new_end_date, status (draft|review|approved|active|rejected), file_path,
approval_request_id, created_by, timestamps`

### `contract_milestones`
`id, contract_id, name, sequence, due_date, percentage, amount, deliverable,
status (pending|in_progress|submitted|verified|invoiced|paid|overdue),
verified_at, verified_by, invoice_id, notes, timestamps`

### `contract_guarantees`
`id, contract_id, type (performance|advance|maintenance|other), number,
issuer_bank, amount, start_date, end_date, file_path, status
(active|expired|released|claimed), notes, timestamps`

### `contract_retentions`
`id, contract_id, rate, amount, withheld_amount, released_amount,
release_date, status (withheld|partially_released|released), notes, timestamps`

### `contract_slas`
`id, contract_id, metric, target, penalty_clause, penalty_amount, notes`

### `contract_obligations`
`id, contract_id, title, description, due_date, responsible_user_id, status
(pending|done|overdue), reminder_days, completed_at, timestamps`

---

## 9. Status & Lifecycle

| Entitas | Alur |
| --- | --- |
| Kontrak | draft → review → approved → active → (expired/completed/terminated) |
| Addendum | draft → review → approved → active |
| Milestone | pending → in_progress → submitted → verified → invoiced → paid |
| Jaminan | active → expired/released/claimed |
| Retensi | withheld → partially_released → released |

---

## 10. Aturan Bisnis & Validasi

1. Nomor kontrak harus unik dan tidak diubah setelah aktif.
2. Kontrak aktif wajib memiliki minimal satu milestone atau skema pembayaran.
3. Addendum tidak dapat aktif tanpa approval.
4. Nilai addendum menambah/mengurangi nilai kontrak induk secara terkontrol.
5. Tanggal akhir kontrak tidak boleh lebih awal dari tanggal mulai.
6. Jaminan harus memiliki masa berlaku; sistem memberi peringatan sebelum habis.
7. Retensi hanya dapat dilepas setelah syarat kontrak terpenuhi.
8. Invoice hanya dapat dibuat untuk milestone yang sudah `verified`.
9. Kontrak `completed` tidak dapat diubah kecuali oleh Legal/Admin dengan audit.
10. Semua versi dokumen disimpan; versi lama tidak dihapus.

---

## 11. Route/Endpoint Utama

```text
GET/POST /contract/contracts
GET      /contract/contracts/{id}
POST     /contract/contracts/{id}/approve
POST     /contract/contracts/{id}/versions
GET/POST /contract/contracts/{id}/addendums
GET/POST /contract/contracts/{id}/milestones
GET/POST /contract/contracts/{id}/guarantees
GET/POST /contract/contracts/{id}/retentions
GET      /contract/reminders
GET      /contract/reports/expiring
```

---

## 12. Notifikasi & Integrasi

- Reminder kontrak berakhir (H-90, H-30, H-7).
- Reminder jaminan berakhir & retensi siap dilepas.
- Reminder milestone jatuh tempo / belum ditagih.
- Notifikasi addendum menunggu approval.
- Integrasi CRM: kontrak dari opportunity.
- Integrasi Project: kontrak menjadi dasar proyek.
- Integrasi Finance: milestone → invoice, retensi.
- Integrasi Correspondence: surat terkait kontrak.
- Integrasi Document Storage.

---

## 13. Laporan

1. Daftar kontrak aktif & nilai.
2. Kontrak akan berakhir.
3. Realisasi milestone vs termin.
4. Jaminan & retensi outstanding.
5. Nilai addendum per kontrak.
6. Kontrak per klien/daerah.
7. Kepatuhan kewajiban kontrak.

---

## 14. Acceptance Criteria

- [ ] Kontrak dapat didaftarkan dengan dokumen & versi.
- [ ] Addendum dapat dibuat dan di-approve.
- [ ] Milestone dapat diverifikasi dan memicu invoice.
- [ ] Jaminan/retensi terpantau dengan reminder.
- [ ] Kontrak terhubung ke proyek/klien/finance.
- [ ] Pencarian & filter berjalan.
- [ ] Hak akses legal/manager diterapkan.
- [ ] Audit log lengkap.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Registrasi kontrak, dokumen, versi, pencarian |
| 2 | Milestone, approval, tautan proyek |
| 3 | Addendum, jaminan, retensi, reminder |
| 4 | SLA, kewajiban, laporan & arsip lanjutan |

---

## 16. Risiko & Pertanyaan Terbuka

1. Apakah semua kontrak harus melalui approval Direksi?
2. Format nomor kontrak/addendum resmi?
3. Apakah perlu pengelolaan bank garansi dengan reminder otomatis ke bank?
4. Bagaimana aturan retensi & pelepasannya per kontrak?
5. Apakah perlu e-signature tersertifikasi?
