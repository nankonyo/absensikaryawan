# PRD — Approval Workflow Engine (Lintas Modul)

| Field | Nilai |
| --- | --- |
| Kode modul | `approval` |
| Prefix URL | `/approval` |
| Versi | 1.0.0 |
| Status | Draft |
| Prioritas | P0 (fondasi) |
| Pemilik | PMO / System Administrator |
| Dependensi | General Setting (role, user, permission), Notification, Email |

---

## 1. Latar Belakang

Banyak transaksi di ERP memerlukan persetujuan berjenjang: pengadaan, pengeluaran,
invoice, surat keluar, surat jalan bernilai tinggi, klaim, lembur, kontrak,
addendum, disposal aset, dan perubahan data sensitif.

Jika setiap modul membuat alur approval sendiri:

- Aturan tidak konsisten dan sulit diubah.
- Tidak ada inbox approval terpusat.
- Delegasi saat cuti tidak tertangani.
- Audit persetujuan tidak lengkap.
- Sulit menambah level/jabatan baru.

Approval Workflow Engine menyediakan satu mesin generik yang dipakai semua modul.

---

## 2. Tujuan & Metrik

| Tujuan | Metrik |
| --- | --- |
| Konsistensi | 100% modul transaksional memakai engine yang sama |
| Kecepatan | Rata-rata waktu approval turun 40% |
| Keterlacakan | 100% aksi approval tercatat (siapa, kapan, catatan) |
| Fleksibilitas | Perubahan alur tanpa deploy ulang |
| Ketersediaan | Delegasi otomatis saat approver tidak tersedia |

---

## 3. Ruang Lingkup

### In-scope

- Definisi workflow per entitas/modul.
- Langkah approval berbasis role/user/atribut (nominal, departemen, proyek).
- Kondisi (conditional routing), mis. nilai > X naik ke Direksi.
- Inbox approval terpusat & per modul.
- Aksi: approve, reject, return/revisi, cancel, delegate, escalate.
- Delegasi sementara & out-of-office.
- SLA & eskalasi otomatis.
- Audit trail lengkap.
- Notifikasi in-app & email.

### Out-of-scope

- Visual workflow designer drag-and-drop (fase lanjutan).
- Integrasi BPMN eksternal.

---

## 4. Aktor & Hak Akses

| Aktor | Peran | Hak |
| --- | --- | --- |
| Admin/SysAdmin | `admin`, `system-administrator` | Konfigurasi workflow |
| Approver | role terkait | Approve/reject/return |
| Requester | semua peran | Ajukan & pantau status |
| Delegasi | user penerima | Bertindak atas nama approver |
| Auditor | `auditor` | Read-only |

Permission: `erp.approval.workflows`, `erp.approval.requests`,
`erp.approval.delegations`, `erp.approval.settings`.

---

## 5. Alur Bisnis

```text
Modul membuat Approval Request (entitas + payload ringkas)
        ↓
Engine memilih Workflow Definition (berdasarkan tipe & kondisi)
        ↓
Buat langkah-langkah (steps) + approver
        ↓
Approver menerima notifikasi & melihat di inbox
        ↓
Aksi: approve / reject / return / delegate
        ↓
Jika approve & masih ada step → lanjut step berikutnya
        ↓
Semua step approve → entitas "approved" → callback ke modul
        ↓
Jika reject/return → entitas "rejected/returned" → callback ke modul
        ↓
Audit & arsip
```

### Contoh aturan

| Entitas | Kondisi | Alur |
| --- | --- | --- |
| Purchase Requisition | ≤ 10 juta | Manager |
| Purchase Requisition | > 10 juta | Manager → Direksi |
| Expense | ≤ 2 juta | Manager |
| Expense | > 2 juta | Manager → Finance → Direksi |
| Kontrak | semua | Legal → Direksi |
| Surat keluar | semua | Sekretaris → Direksi |

---

## 6. Fitur & User Stories

| ID | Fitur | User Story | Prioritas |
| --- | --- | --- | --- |
| APR-01 | Workflow definition | Admin bisa membuat workflow per tipe entitas. | Must |
| APR-02 | Multi-step | Workflow bisa memiliki banyak langkah berurutan. | Must |
| APR-03 | Approver role/user | Langkah bisa ditugaskan ke role atau user tertentu. | Must |
| APR-04 | Conditional routing | Alur bisa berbeda berdasarkan nominal/atribut. | Must |
| APR-05 | Inbox terpusat | Approver melihat semua permintaan dalam satu inbox. | Must |
| APR-06 | Aksi approve/reject | Approver bisa approve/reject dengan catatan. | Must |
| APR-07 | Return/revisi | Approver bisa mengembalikan untuk revisi. | Must |
| APR-08 | Delegasi | Approver bisa mendelegasikan saat tidak tersedia. | Should |
| APR-09 | Eskalasi SLA | Permintaan melewati SLA otomatis dieskalasi. | Should |
| APR-10 | Callback modul | Status entitas sumber otomatis diperbarui. | Must |
| APR-11 | Audit trail | Semua aksi & perubahan alur tercatat. | Must |
| APR-12 | Notifikasi | Notifikasi in-app & email pada setiap perubahan. | Must |
| APR-13 | Parallel approval | Beberapa approver bisa menyetujui paralel. | Could |
| APR-14 | Riwayat | Requester bisa melihat progres approval. | Must |

---

## 7. Struktur Menu

```text
Approval
├── Inbox Approval
├── Permintaan Saya
├── Riwayat Approval
├── Delegasi Saya
├── Workflow (Admin)
│   ├── Daftar Workflow
│   ├── Langkah & Kondisi
│   └── Pengaturan SLA
└── Laporan
```

---

## 8. Model Data

### `approval_workflows`
`id, code, name, entity_type, module, description, is_active, priority,
created_by, timestamps`

### `approval_workflow_steps`
`id, workflow_id, sequence, name, approver_type (role|user|dynamic),
approver_role_id, approver_user_id, condition_type (always|amount|attribute),
condition_field, condition_operator, condition_value, sla_hours, is_parallel,
timestamps`

### `approval_requests`
`id, workflow_id, entity_type, entity_id, module, requested_by, title,
summary, amount, status (pending|in_progress|approved|rejected|returned|
cancelled), current_step, completed_at, timestamps`

### `approval_steps`
`id, approval_request_id, workflow_step_id, sequence, approver_user_id,
approver_role_id, status (pending|approved|rejected|returned|skipped|
escalated), acted_at, notes, timestamps`

### `approval_actions`
`id, approval_step_id, user_id, action (approve|reject|return|delegate|
escalate|comment), notes, acted_at, ip_address, timestamps`

### `approval_delegations`
`id, user_id, delegate_user_id, start_date, end_date, reason, is_active,
timestamps`

### `approval_followers`
`id, approval_request_id, user_id, timestamps`

---

## 9. Status & Lifecycle

| Entitas | Alur |
| --- | --- |
| Request | pending → in_progress → approved (atau rejected/returned/cancelled) |
| Step | pending → approved/rejected/returned/skipped/escalated |

---

## 10. Aturan Bisnis & Validasi

1. Setiap entitas hanya punya satu workflow aktif per kode.
2. Jika tidak ada workflow cocok, transaksi langsung approved (dapat
   dikonfigurasi) atau ditolak.
3. Step diproses berurutan sesuai `sequence`.
4. Approver tidak boleh menyetujui permintaan yang ia buat sendiri (segregation
   of duties), kecuali dikonfigurasi.
5. Delegasi berlaku otomatis pada rentang tanggal.
6. Eskalasi memindahkan step ke atasan/role eskalasi setelah SLA.
7. Return mengembalikan request ke pembuat dengan catatan wajib.
8. Callback ke modul bersifat idempotent (aman jika dipanggil ulang).
9. Semua aksi wajib menyimpan user, waktu, IP.
10. Perubahan workflow tidak memengaruhi request yang sedang berjalan (versi).

---

## 11. Route/Endpoint Utama

```text
GET    /approval/inbox
GET    /approval/requests
GET    /approval/requests/{id}
POST   /approval/requests/{id}/approve
POST   /approval/requests/{id}/reject
POST   /approval/requests/{id}/return
POST   /approval/requests/{id}/delegate
GET/POST /approval/workflows
GET/POST /approval/delegations
GET    /approval/reports/sla
```

---

## 12. Notifikasi & Integrasi

- Notifikasi in-app + email ke approver saat step aktif.
- Notifikasi ke requester saat status berubah.
- Reminder approver sebelum/ketika SLA.
- Notifikasi eskalasi & delegasi.
- Integrasi semua modul transaksional via interface `Approvable`.
- Integrasi General Setting (role, user, permission).
- Integrasi email existing.

---

## 13. Laporan

1. Approval per status/modul/periode.
2. Waktu rata-rata approval per step/approver.
3. SLA compliance & eskalasi.
4. Beban approval per user.
5. Riwayat aksi approval (audit).
6. Delegasi aktif.

---

## 14. Acceptance Criteria

- [ ] Admin dapat membuat workflow multi-step dengan kondisi nominal.
- [ ] Modul dapat membuat approval request dan menerima callback.
- [ ] Approver melihat inbox terpusat dan dapat approve/reject/return.
- [ ] Delegasi & eskalasi berjalan otomatis.
- [ ] Status entitas sumber berubah sesuai hasil approval.
- [ ] Audit trail lengkap.
- [ ] Notifikasi in-app & email terkirim.
- [ ] Segregation of duties diterapkan.

---

## 15. Fase Implementasi

| Fase | Cakupan |
| --- | --- |
| 1 | Workflow definition, multi-step, inbox, approve/reject |
| 2 | Conditional routing, return, notifikasi |
| 3 | Delegasi, eskalasi SLA, callback semua modul |
| 4 | Parallel approval, visual designer, laporan lanjutan |

---

## 16. Risiko & Pertanyaan Terbuka

1. Apakah perlu versi workflow agar perubahan tidak memengaruhi request berjalan?
2. Siapa approver pengganti jika role kosong?
3. Apakah boleh self-approval untuk nominal kecil?
4. Berapa SLA default tiap modul?
5. Apakah perlu parallel approval (semua/any) sejak awal?
