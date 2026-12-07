# PRD — Helpdesk & Ticketing Support Daerah

| Field | Nilai |
| --- | --- |
| Kode modul | `helpdesk` |
| Prefix URL | `/helpdesk` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P1 |
| Pemilik | Support Manager / PMO |
| Dependensi | CRM, Contract, Project Management, Asset, HRM |

---

## 1. Latar Belakang

Setelah aplikasi daerah diimplementasikan, RST memberikan dukungan (support) dan
pendampingan. Permasalahan masuk melalui telepon, WhatsApp, email, atau kunjungan
langsung. Tanpa sistem tiket:

- Laporan pengguna hilang atau tidak terfollow-up.
- SLA kontrak tidak terukur.
- Tidak jelas siapa yang menangani.
- Riwayat masalah & solusi tidak terdokumentasi.
- Kunjungan lapangan (site visit) tidak terencana.

Modul Helpdesk mengelola tiket dari masuk hingga selesai, terhubung ke klien,
kontrak SLA, proyek, dan aset.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Respons cepat | First response < 1 jam (jam kerja) |
| Penyelesaian | ≥ 90% tiket selesai sesuai SLA |
| Ketertelusuran | 100% tiket punya PIC, kategori, dan riwayat |
| Kepuasan pengguna | CSAT ≥ 4.5/5 |
| Pencegahan berulang | Knowledge base menurunkan tiket berulang 20% |

---

## 3. Ruang Lingkup

### In-scope

- Tiket dari berbagai kanal (web, email, telepon, mobile).
- Kategorisasi & prioritas.
- Assignment & eskalasi.
- SLA per kontrak/klien (respons & resolusi).
- Komunikasi/timeline tiket, lampiran.
- Kunjungan lapangan (site visit) & jadwal teknisi.
- Knowledge base / artikel solusi.
- CSAT & laporan helpdesk.
- Integrasi ke kontrak, klien, proyek, dan aset.

### Out-of-scope

- Remote desktop / akses langsung ke server klien.
- Monitoring infrastruktur 24/7 (fase lanjutan).

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Pelapor | staff/klien | Buat tiket, lihat tiket sendiri |
| Support Engineer | `support` | Tangani tiket, update status, kunjungan |
| Support Manager | `manager` | Assignment, eskalasi, SLA |
| PM | `project_manager` | Lihat tiket proyek |
| Direksi | `direksi` | Lihat semua |
| Klien (opsional) | portal | Buat & pantau tiket |

Permission: `erp.helpdesk.tickets`, `erp.helpdesk.assignments`,
`erp.helpdesk.sla`, `erp.helpdesk.visits`, `erp.helpdesk.kb`.

---

## 5. Alur Bisnis

```text
Tiket Masuk (web/email/telepon)
        ↓
Kategorisasi & Prioritas (otomatis/manual)
        ↓
Penentuan SLA (berdasarkan kontrak/klien)
        ↓
Assignment ke Support Engineer
        ↓
Respon & Penanganan (remote / site visit)
        ↓
Eskalasi (jika SLA terancam)
        ↓
Resolusi ──► Konfirmasi pelapor ──► Tutup tiket
        ↓
CSAT & Knowledge Base
```

### Status tiket

`new → open → in_progress → waiting_customer → escalated → resolved → closed`
(dengan cabang `reopened`, `cancelled`).

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| HLP-01 | Buat tiket | Sebagai pelapor, saya bisa membuat tiket dengan deskripsi & lampiran. | Must |
| HLP-02 | Kategori | Saya bisa mengelompokkan tiket (bug, permintaan data, gangguan, training). | Must |
| HLP-03 | Prioritas | Saya bisa menetapkan prioritas (low/medium/high/critical). | Must |
| HLP-04 | SLA | Sistem menghitung due date berdasarkan SLA kontrak/klien. | Must |
| HLP-05 | Assignment | Manager dapat menugaskan tiket ke engineer. | Must |
| HLP-06 | Timeline | Semua komunikasi & perubahan status tercatat. | Must |
| HLP-07 | Eskalasi | Tiket mendekati/melewati SLA otomatis dieskalasi. | Must |
| HLP-08 | Site visit | Saya bisa menjadwalkan kunjungan lapangan dari tiket. | Should |
| HLP-09 | Resolusi | Engineer mencatat solusi & melampirkan bukti. | Must |
| HLP-10 | CSAT | Pelapor dapat memberi rating setelah tiket ditutup. | Should |
| HLP-11 | Knowledge base | Artikel solusi dapat dibuat dari tiket yang selesai. | Should |
| HLP-12 | Notifikasi | Pelapor & PIC mendapat notifikasi perubahan status. | Must |
| HLP-13 | Dashboard SLA | Manager melihat tiket berdasarkan SLA & beban tim. | Must |
| HLP-14 | Integrasi aset | Tiket dapat dikaitkan ke aset/perangkat bermasalah. | Could |
| HLP-15 | Email-to-ticket | Email ke alamat support otomatis menjadi tiket. | Could |

---

## 7. Struktur Menu

```text
Helpdesk
├── Dashboard Helpdesk
├── Tiket
│   ├── Semua Tiket
│   ├── Tiket Saya
│   ├── Belum Ditugaskan
│   ├── Mendekati SLA
│   └── Selesai
├── Kunjungan Lapangan
├── Knowledge Base
├── SLA & Kategori
├── Tim Support
└── Laporan
```

---

## 8. Model Data

### `ticket_categories`
`id, name, description, default_priority, default_sla_hours, is_active, timestamps`

### `tickets`
`id, ticket_number, subject, description, client_id, project_id, contract_id,
asset_id, category_id, priority (low|medium|high|critical), status, channel
(web|email|phone|mobile|visit), reporter_id, reporter_name, reporter_contact,
assignee_id, team_id, sla_response_hours, sla_resolution_hours, first_response_at,
resolved_at, closed_at, reopened_at, csat_score, csat_comment, satisfaction_at,
timestamps, deleted_at`

### `ticket_comments`
`id, ticket_id, user_id, body, is_internal, attachment_path, created_at`

### `ticket_attachments`
`id, ticket_id, ticket_comment_id, file_name, file_path, mime_type, size,
uploaded_by, created_at`

### `ticket_histories`
`id, ticket_id, field, old_value, new_value, changed_by, created_at`

### `ticket_escalations`
`id, ticket_id, level, reason, escalated_to, escalated_at, resolved_at, notes`

### `site_visits`
`id, ticket_id, client_id, project_id, scheduled_date, scheduled_time,
technician_id, address, purpose, status (scheduled|on_the_way|in_progress|done|
cancelled), check_in_at, check_out_at, result, attachment_path, timestamps`

### `kb_articles`
`id, title, slug, category_id, problem, solution, tags, is_published, views,
created_by, updated_by, timestamps`

### `sla_policies`
`id, name, contract_id, client_id, priority, response_hours, resolution_hours,
business_hours_only, is_active, timestamps`

---

## 9. Status & Lifecycle

| Status | Arti | Transisi |
| --- | --- | --- |
| `new` | Baru masuk | → `open`, `cancelled` |
| `open` | Sudah diklasifikasi, belum ditangani | → `in_progress`, `escalated` |
| `in_progress` | Sedang ditangani | → `waiting_customer`, `resolved`, `escalated` |
| `waiting_customer` | Menunggu info pelapor | → `in_progress`, `resolved` |
| `escalated` | Dieskalasi | → `in_progress`, `resolved` |
| `resolved` | Selesai, menunggu konfirmasi | → `closed`, `reopened` |
| `closed` | Ditutup | → `reopened` |
| `reopened` | Dibuka kembali | → `in_progress` |

---

## 10. Aturan Bisnis & Validasi

1. Setiap tiket mendapat nomor unik otomatis.
2. Prioritas `critical` wajib notifikasi Manager segera.
3. SLA diambil dari kebijakan kontrak klien; jika tidak ada, dari kategori.
4. First response dihitung saat komentar publik pertama oleh support.
5. Tiket tidak dapat ditutup tanpa catatan resolusi.
6. CSAT hanya bisa diisi setelah tiket `resolved/closed`, satu kali.
7. Reopen hanya dalam X hari setelah closed (konfigurabel).
8. Site visit harus terhubung ke tiket dan teknisi.
9. Artikel KB dapat dibuat dari tiket dengan persetujuan.
10. Semua perubahan status & assignment tercatat di riwayat.

---

## 11. Route/Endpoint Utama

```text
GET/POST /helpdesk/tickets
GET      /helpdesk/tickets/{id}
POST     /helpdesk/tickets/{id}/assign
POST     /helpdesk/tickets/{id}/comment
POST     /helpdesk/tickets/{id}/status
POST     /helpdesk/tickets/{id}/escalate
POST     /helpdesk/tickets/{id}/csat
GET/POST /helpdesk/visits
GET/POST /helpdesk/kb
GET      /helpdesk/sla
GET      /helpdesk/reports
```

---

## 12. Notifikasi & Integrasi

- Notifikasi tiket baru ke tim support.
- Notifikasi assignment ke engineer.
- Notifikasi mendekati/melewati SLA ke PIC & Manager.
- Notifikasi balasan tiket ke pelapor.
- Reminder site visit.
- Integrasi CRM/klien & kontrak untuk SLA.
- Integrasi Project untuk tiket terkait proyek.
- Integrasi Asset untuk perangkat bermasalah.
- Integrasi email (inbound/outbound).

---

## 13. Laporan

1. Tiket per status/prioritas/kategori/klien.
2. Kepatuhan SLA (response & resolution).
3. Beban kerja engineer.
4. Waktu penyelesaian rata-rata.
5. CSAT & komentar.
6. Kunjungan lapangan per bulan.
7. Artikel KB paling sering dilihat.
8. Tiket berulang (reopen).

---

## 14. Acceptance Criteria

- [ ] Pelapor dapat membuat tiket dengan lampiran.
- [ ] Tiket mendapat nomor, SLA, dan assignment.
- [ ] Engineer dapat berkomunikasi dan mengubah status.
- [ ] Eskalasi otomatis saat SLA terancam.
- [ ] Site visit dapat dijadwalkan dari tiket.
- [ ] CSAT dapat diisi setelah tiket ditutup.
- [ ] Dashboard SLA akurat.
- [ ] Hak akses pelapor vs support diterapkan.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Tiket, kategori, prioritas, komentar, assignment |
| 2 | SLA, eskalasi, notifikasi, dashboard |
| 3 | Site visit, CSAT, knowledge base |
| 4 | Email-to-ticket, portal klien, laporan lanjutan |

---

## 16. Risiko & Pertanyaan Terbuka

1. Apakah klien daerah mendapat portal untuk membuat tiket sendiri?
2. Jam kerja & hari libur untuk perhitungan SLA?
3. Bagaimana definisi SLA per kontrak (response vs resolution)?
4. Apakah perlu integrasi WhatsApp/telepon menjadi tiket?
5. Siapa yang berwenang menutup tiket jika pelapor tidak merespons?
