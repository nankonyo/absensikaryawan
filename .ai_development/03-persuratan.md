# PRD — Persuratan & Surat ke Daerah

| Field | Nilai |
| --- | --- |
| Kode modul | `correspondence` |
| Prefix URL | `/correspondence` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P1 |
| Pemilik | Sekretariat / Legal |
| Dependensi | General Setting, Approval Workflow, Document Storage, CRM |

---

## 1. Latar Belakang

Sebagai konsultan yang bekerja dengan pemerintah daerah, RST sangat bergantung
pada komunikasi resmi: surat penawaran, surat permohonan, surat pemberitahuan,
surat undangan, surat tugas, surat keterangan, hingga surat ke OPD/Dinas di
daerah. Saat ini nomor surat, draft, tanda tangan, pengiriman, dan arsip sering
tersebar.

Dampak yang muncul:

- Nomor surat ganda atau tidak berurutan.
- Draft surat hilang / sulit dicari.
- Tidak jelas siapa yang harus menindaklanjuti surat masuk.
- Sulit membuktikan surat sudah dikirim/diterima.
- Arsip tidak rapi saat audit atau tender.

Modul Persuratan menyediakan tata kelola surat keluar, surat masuk, disposisi,
dan arsip digital.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Penomoran rapi | 0 duplikasi nomor surat |
| Kecepatan proses | Waktu dari draft ke terkirim turun 40% |
| Ketertelusuran | 100% surat keluar punya status & arsip |
| Disposisi jelas | 100% surat masuk punya PIC & tindak lanjut |
| Kepatuhan arsip | 100% surat resmi tersimpan digital |

---

## 3. Ruang Lingkup

### In-scope

- Surat keluar (outbox) dengan nomor otomatis dan template.
- Surat masuk (inbox) dengan registrasi dan lampiran.
- Surat ke daerah (kategori khusus: pemda/OPD/dinas).
- Disposisi & tindak lanjut.
- Approval & tanda tangan (basah/scan atau TTD elektronik).
- Pengiriman (email, kurir, ekspedisi) dan bukti kirim.
- Arsip digital, pencarian, retensi.
- QR verifikasi keaslian surat.

### Out-of-scope

- Integrasi e-Office pemerintah daerah.
- Tanda tangan digital tersertifikasi (BSrE) pada fase awal.

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Sekretaris | `sekretaris` | Registrasi, draft, nomor, disposisi, arsip |
| Staff | `staff` | Ajukan draft surat, lihat disposisi |
| Manager/PM | `manager`, `project_manager` | Review/approve surat, disposisi |
| Legal | `legal` | Review kontrak/legal, template hukum |
| Direksi | `direksi` | Tanda tangan/approval final |
| Auditor | `auditor` | Read-only |

Permission: `erp.correspondence.outbox`, `erp.correspondence.inbox`,
`erp.correspondence.templates`, `erp.correspondence.dispositions`,
`erp.correspondence.archives`.

---

## 5. Alur Bisnis

### Surat keluar

```text
Buat Draft (pilih template, tujuan, lampiran)
        ↓
Review & Lengkapi (verifikasi isi, lampiran)
        ↓
Nomor Otomatis (setelah disetujui untuk diberi nomor)
        ↓
Approval / Tanda Tangan
        ↓
Kirim (email / kurir / ekspedisi) → bukti kirim
        ↓
Arsip & Registrasi
```

### Surat masuk

```text
Registrasi Surat Masuk (scan/upload, asal, perihal)
        ↓
Disposisi ke PIC/Bidang
        ↓
Tindak Lanjut (jawab / teruskan / selesai)
        ↓
Unggah Bukti Tindak Lanjut
        ↓
Arsip
```

### Surat ke daerah

1. Pilih klien daerah/OPD.
2. Pilih jenis surat (permohonan, pemberitahuan, undangan, penawaran,
   penagihan, serah terima).
3. Sistem menyarankan template dan penandatangan.
4. Nomor otomatis dengan kode unit & klasifikasi.
5. Kirim + catat penerima (nama, jabatan, tanggal).

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| COR-01 | Draft surat | Saya bisa membuat draft surat dengan template dan lampiran. | Must |
| COR-02 | Nomor otomatis | Sistem memberi nomor surat unik sesuai klasifikasi. | Must |
| COR-03 | Template | Saya bisa mengelola template surat (kop, isi, penandatangan). | Must |
| COR-04 | Approval | Surat dapat melalui approval berjenjang sebelum ditandatangani. | Must |
| COR-05 | Tanda tangan | Saya bisa unggah scan tanda tangan atau menandai TTD elektronik. | Should |
| COR-06 | Kirim & bukti | Saya bisa mengirim via email/kurir dan menyimpan bukti. | Must |
| COR-07 | Surat masuk | Saya bisa registrasi surat masuk beserta lampiran. | Must |
| COR-08 | Disposisi | Saya bisa mendisposisikan surat masuk ke PIC dengan batas waktu. | Must |
| COR-09 | Tindak lanjut | PIC dapat mencatat tindak lanjut dan melampirkan bukti. | Must |
| COR-10 | Surat ke daerah | Saya bisa menandai surat sebagai surat daerah dan menghubungkan ke klien/kontrak. | Must |
| COR-11 | Arsip & pencarian | Saya bisa mencari surat berdasarkan nomor, perihal, klien, tanggal, status. | Must |
| COR-12 | QR verifikasi | Surat memiliki QR untuk memverifikasi keaslian. | Should |
| COR-13 | Cetak PDF | Surat dapat dicetak dengan kop, nomor, dan tanda tangan. | Must |
| COR-14 | Reminder | Sistem mengingatkan disposisi/tindak lanjut yang belum selesai. | Should |
| COR-15 | Import/export register | Register surat dapat diekspor/diimpor. | Could |

---

## 7. Struktur Menu

```text
Persuratan
├── Dashboard Persuratan
├── Surat Keluar
│   ├── Draft
│   ├── Menunggu Approval
│   ├── Ditandatangani
│   └── Terkirim
├── Surat Masuk
│   ├── Register
│   ├── Perlu Disposisi
│   └── Tindak Lanjut
├── Surat ke Daerah
├── Disposisi Saya
├── Template Surat
├── Klasifikasi & Kode
├── Arsip
└── Laporan
```

---

## 8. Model Data

### `letter_classifications`
`id, code, name, description, default_number_format, is_active, timestamps`

### `letter_templates`
`id, name, classification_id, subject_template, body_template, letterhead_path,
signer_role, is_active, timestamps`

### `outgoing_letters`
`id, document_number, classification_id, template_id, subject, recipient_type
(individual|company|government), client_id, recipient_name, recipient_position,
recipient_organization, recipient_address, recipient_email, letter_date,
body, status (draft|review|approved|signed|sent|archived|cancelled),
signer_user_id, signed_at, sent_at, sent_via (email|courier|expedition|hand),
courier_name, tracking_number, project_id, contract_id, qr_token, created_by,
timestamps, deleted_at`

### `outgoing_letter_attachments`
`id, outgoing_letter_id, file_name, file_path, mime_type, size, uploaded_by,
timestamps`

### `incoming_letters`
`id, register_number, received_date, letter_number, letter_date, sender_name,
sender_organization, subject, classification_id, summary, file_path, status
(registered|disposed|in_progress|completed|archived), created_by, timestamps`

### `letter_dispositions`
`id, incoming_letter_id, from_user_id, to_user_id, instruction, due_date,
status (pending|accepted|in_progress|completed|rejected), notes, completed_at,
timestamps`

### `letter_followups`
`id, disposition_id, user_id, description, attachment_path, created_at,
timestamps`

### `letter_archives`
`id, archivable_type, archivable_id, archive_number, archived_at, retention_until,
location, notes, timestamps`

---

## 9. Status & Lifecycle

### Surat keluar

`draft → review → approved → signed → sent → archived`
(dapat `cancelled` dengan alasan + audit).

### Surat masuk

`registered → disposed → in_progress → completed → archived`

### Disposisi

`pending → accepted → in_progress → completed` (atau `rejected`).

---

## 10. Aturan Bisnis & Validasi

1. Nomor surat diberikan tepat saat status menjadi `approved` (bukan saat draft).
2. Nomor unik per klasifikasi, unit, dan tahun.
3. Surat yang sudah bernomor tidak boleh dihapus, hanya dibatalkan.
4. Surat keluar wajib memiliki tujuan & perihal.
5. Surat ke daerah wajib terhubung ke klien (daerah/OPD) bila tersedia.
6. Disposisi wajib memiliki PIC dan instruksi.
7. Tindak lanjut tidak dapat selesai tanpa catatan minimal.
8. Tanda tangan hanya boleh dilakukan oleh penandatangan yang ditunjuk.
9. Arsip surat memiliki masa retensi; setelah lewat hanya bisa dilihat auditor.
10. Semua akses unduh surat tercatat di audit.

---

## 11. Route/Endpoint Utama

```text
GET    /correspondence                       dashboard
GET    /correspondence/outgoing              daftar surat keluar
POST   /correspondence/outgoing              buat draft
GET    /correspondence/outgoing/{id}         detail
POST   /correspondence/outgoing/{id}/approve
POST   /correspondence/outgoing/{id}/sign
POST   /correspondence/outgoing/{id}/send
GET    /correspondence/outgoing/{id}/print   cetak PDF
GET    /correspondence/incoming              daftar surat masuk
POST   /correspondence/incoming              registrasi
POST   /correspondence/incoming/{id}/dispose disposisi
POST   /correspondence/dispositions/{id}/followup
GET    /correspondence/regional              surat ke daerah
GET    /correspondence/templates             template
GET    /correspondence/archive               arsip
```

---

## 12. Notifikasi & Integrasi

- Notifikasi approval surat, disposisi baru, dan due date tindak lanjut.
- Pengingat surat belum ditandatangani / belum dikirim.
- Integrasi email (SMTP existing) untuk kirim surat + lampiran.
- Integrasi CRM/klien untuk tujuan daerah.
- Integrasi Contract/Project untuk surat terkait proyek.
- Integrasi Document Storage & QR verification.
- Integrasi Approval Engine untuk surat bernilai/berdampak strategis.

---

## 13. Laporan

1. Register surat keluar per periode/klasifikasi/unit.
2. Register surat masuk per periode.
3. Rekap disposisi & status tindak lanjut.
4. Surat ke daerah per klien/daerah.
5. Surat belum ditandatangani/dikirim.
6. Arsip berdasarkan retensi.
7. Audit akses & perubahan surat.

---

## 14. Acceptance Criteria

- [ ] Draft surat dapat dibuat dari template dan diberi nomor otomatis.
- [ ] Approval dan tanda tangan tercatat dengan waktu & user.
- [ ] Surat dapat dikirim dan bukti kirim tersimpan.
- [ ] Surat masuk dapat didisposisikan dan ditindaklanjuti.
- [ ] Surat ke daerah terhubung ke klien/daerah.
- [ ] Pencarian dan filter surat berjalan.
- [ ] PDF surat dengan kop & QR dapat dicetak.
- [ ] Nomor tidak pernah duplikat walaupun akses bersamaan.
- [ ] Hak akses & audit log berjalan.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Register surat masuk/keluar, template dasar, nomor otomatis, cetak PDF |
| 2 | Approval, disposisi, tindak lanjut, notifikasi |
| 3 | Surat ke daerah, QR verifikasi, arsip & retensi |
| 4 | Tanda tangan elektronik, import register lama, integrasi lanjutan |

---

## 16. Risiko & Pertanyaan Terbuka

1. Apakah nomor surat mengikuti format resmi tertentu per jenis surat?
2. Apakah TTD elektronik wajib tersertifikasi (BSrE) atau cukup scan?
3. Apakah perlu integrasi e-Office pemda?
4. Berapa lama masa retensi arsip surat?
5. Apakah surat masuk dari pemda perlu OCR/registrasi otomatis?
