<?php

return [
    'roles' => [
        'Admin / Direksi' => 'Akses penuh, konfigurasi, dan approval tertinggi.',
        'General Manager / Sekretaris' => 'Approval/verifikasi cuti, presensi tim, dan verifikasi presensi.',
        'Manager / Supervisor' => 'Approval tim, presensi tim, dan verifikasi presensi unit/departemen.',
        'Staff' => 'Presensi pribadi, cuti, aktivitas, project, dan pengajuan.',
        'Finance' => 'Invoice, piutang, pembayaran, kas/bank, pajak, dan laporan keuangan.',
        'Procurement' => 'Permintaan pembelian, RFQ, PO, penerimaan, vendor, dan evaluasi.',
        'Legal' => 'Kontrak, addendum, jaminan, dan kewajiban kontrak.',
        'Sales / Account Manager' => 'Klien, lead, opportunity, aktivitas, penawaran, dan target.',
        'Support Engineer' => 'Tiket, kunjungan lapangan, knowledge base, dan SLA.',
        'Asset Officer / Warehouse' => 'Aset, mutasi, maintenance, lisensi, opname, dan pengiriman.',
    ],

    'flow' => [
        [
            'title' => 'Login & Dashboard',
            'actor' => 'Semua role',
            'action' => 'Login, lalu buka dashboard sesuai role.',
            'result' => 'Dashboard menampilkan ringkasan data dan notifikasi.',
        ],
        [
            'title' => 'Pilih Modul',
            'actor' => 'Semua role',
            'action' => 'Klik tombol Modul di sidebar, pilih modul (HRM, Project, General Setting, dsb.).',
            'result' => 'URL dan sidebar berubah mengikuti modul yang dipilih.',
        ],
        [
            'title' => 'Buat / Ajukan Data',
            'actor' => 'Staff, PM, Finance, Procurement, Legal, Sales, Support',
            'action' => 'Buka submenu, klik Tambah, isi form, lalu Simpan.',
            'result' => 'Data tersimpan sebagai draft/submitted dan mendapat nomor otomatis.',
        ],
        [
            'title' => 'Notifikasi Approval',
            'actor' => 'Sistem (Pusher)',
            'action' => 'Sistem mengirim notifikasi realtime ke Admin/Direksi saat status submitted/pending.',
            'result' => 'Lonceng notifikasi berbunyi dan daftar notifikasi bertambah.',
        ],
        [
            'title' => 'Approval / Verifikasi',
            'actor' => 'Manager, Supervisor, Sekretaris, Admin, Direksi',
            'action' => 'Buka Approval → Inbox Approval → klik data → Ubah status menjadi approved/rejected.',
            'result' => 'Status data berubah, riwayat dan audit tercatat, pembuat mendapat notifikasi.',
        ],
        [
            'title' => 'Tindak Lanjut Modul Berikutnya',
            'actor' => 'Role terkait',
            'action' => 'Data approved dipakai untuk proses lanjutan: PO → penerimaan → aset; kontrak → milestone → invoice; surat jalan → BAST → aset klien.',
            'result' => 'Alur bisnis berlanjut sampai selesai dan masuk laporan.',
        ],
    ],

    'modules' => [
        'hrm' => [
            'label' => 'HRM — Absensi & Cuti',
            'description' => 'Presensi, cuti, presensi tim, verifikasi, dan laporan HR.',
            'steps' => [
                ['menu' => 'HRM → Presensi Saya', 'role' => 'Staff / Atasan', 'click' => 'Check In / Check Out', 'action' => 'Ambil foto, izinkan GPS, pilih alasan jika di luar zona.', 'result' => 'Presensi tercatat dengan foto, koordinat, dan status.'],
                ['menu' => 'HRM → Cuti Saya', 'role' => 'Staff / Atasan', 'click' => 'Ajukan Cuti', 'action' => 'Pilih jenis cuti, tanggal, alasan, dan lampiran.', 'result' => 'Pengajuan berstatus submitted dan masuk ke atasan.'],
                ['menu' => 'HRM → Persetujuan Cuti', 'role' => 'Manager / Supervisor', 'click' => 'Detail → Setujui / Tolak', 'action' => 'Isi catatan persetujuan.', 'result' => 'Status cuti berubah dan notifikasi dikirim ke pemohon.'],
                ['menu' => 'HRM → Verifikasi Cuti', 'role' => 'Sekretaris / Verifikator', 'click' => 'Detail → Verifikasi', 'action' => 'Periksa dokumen dan kuota cuti.', 'result' => 'Cuti terverifikasi dan siap diproses.'],
                ['menu' => 'HRM → Rekap Presensi', 'role' => 'Admin / Direksi', 'click' => 'Filter bulan / karyawan', 'action' => 'Lihat rekap, koreksi alasan bila perlu.', 'result' => 'Rekap presensi akurat dan dapat diekspor.'],
                ['menu' => 'HRM → Laporan HR', 'role' => 'Admin / Direksi', 'click' => 'Pilih periode → Export', 'action' => 'Unduh PDF/Excel.', 'result' => 'Laporan absensi dan cuti tersedia.'],
            ],
        ],

        'project-management' => [
            'label' => 'Project Management',
            'description' => 'Project, Kanban, Gantt, aktivitas, dan laporan activity.',
            'steps' => [
                ['menu' => 'Project Management → Project', 'role' => 'Admin / PM', 'click' => 'Tambah Project', 'action' => 'Isi nama, kode, tanggal, manajer, dan anggota.', 'result' => 'Project dibuat dan muncul di daftar.'],
                ['menu' => 'Project Management → Kanban', 'role' => 'PM / Staff', 'click' => 'Tambah Task / Geser kartu', 'action' => 'Isi task dan ubah status dengan drag-and-drop.', 'result' => 'Status task dan progres project diperbarui.'],
                ['menu' => 'Project Management → Gantt', 'role' => 'PM / Manager', 'click' => 'Pilih project', 'action' => 'Lihat timeline dan milestone.', 'result' => 'Jadwal project terlihat dan dapat dievaluasi.'],
                ['menu' => 'Project Management → Aktivitas Karyawan', 'role' => 'Staff / PM', 'click' => 'Tambah Aktivitas', 'action' => 'Isi aktivitas, project, status, dan tanggal.', 'result' => 'Aktivitas tercatat untuk laporan dan penilaian.'],
                ['menu' => 'Project Management → Laporan Activity', 'role' => 'Admin / PM', 'click' => 'Filter user / periode → Export', 'action' => 'Unduh rekap aktivitas.', 'result' => 'Laporan aktivitas tim tersedia.'],
            ],
        ],

        'asset' => [
            'label' => 'Manajemen Aset',
            'description' => 'Aset, registrasi, mutasi, maintenance, lisensi, opname, disposal, master, dan laporan.',
            'steps' => [
                ['menu' => 'Asset → Data Aset', 'role' => 'Asset Officer', 'click' => 'Tambah Aset', 'action' => 'Isi nama, kategori, serial, lokasi, harga, dan garansi.', 'result' => 'Aset terdaftar dengan kode unik.'],
                ['menu' => 'Asset → Registrasi & Penerimaan', 'role' => 'Asset Officer / Gudang', 'click' => 'Tambah Registrasi', 'action' => 'Catat aset baru yang diterima.', 'result' => 'Aset masuk daftar draft registrasi.'],
                ['menu' => 'Asset → Mutasi & Serah Terima', 'role' => 'Asset Officer', 'click' => 'Tambah Mutasi', 'action' => 'Pilih aset, lokasi/PIC asal dan tujuan, unggah berita acara.', 'result' => 'Lokasi dan penanggung jawab aset berubah.'],
                ['menu' => 'Asset → Maintenance & Garansi', 'role' => 'Asset Officer', 'click' => 'Tambah Maintenance', 'action' => 'Isi jadwal, vendor, biaya, dan hasil.', 'result' => 'Riwayat dan jadwal maintenance tercatat.'],
                ['menu' => 'Asset → Lisensi Software', 'role' => 'Asset Officer / IT', 'click' => 'Tambah Lisensi', 'action' => 'Isi seat, masa berlaku, dan penanggung jawab.', 'result' => 'Lisensi terpantau dan reminder tersedia.'],
                ['menu' => 'Asset → Stock Opname', 'role' => 'Asset Officer / Auditor', 'click' => 'Tambah Opname', 'action' => 'Tentukan periode dan lokasi opname.', 'result' => 'Sesi opname tercatat untuk pengecekan fisik.'],
                ['menu' => 'Asset → Penghapusan', 'role' => 'Asset Officer', 'click' => 'Tambah Penghapusan', 'action' => 'Pilih aset, metode, nilai jual, dan alasan.', 'result' => 'Usulan penghapusan tercatat untuk approval.'],
                ['menu' => 'Asset → Master Aset', 'role' => 'Admin / Asset Officer', 'click' => 'Tambah Kategori / Lokasi', 'action' => 'Isi nama kategori/lokasi.', 'result' => 'Master aset tersedia untuk form aset.'],
                ['menu' => 'Asset → Laporan Aset', 'role' => 'Admin / Finance', 'click' => 'Buka laporan', 'action' => 'Lihat rekap status dan nilai aset.', 'result' => 'Laporan aset dan KPI tersedia.'],
            ],
        ],

        'logistics' => [
            'label' => 'Logistik & Surat Jalan',
            'description' => 'Permintaan, surat jalan, BAST, retur, tracking, dan master kurir.',
            'steps' => [
                ['menu' => 'Logistik → Permintaan Pengiriman', 'role' => 'PM / Staff', 'click' => 'Tambah Permintaan', 'action' => 'Isi tujuan, proyek, kebutuhan, dan alasan.', 'result' => 'Permintaan pengiriman tercatat.'],
                ['menu' => 'Logistik → Surat Jalan', 'role' => 'Gudang / Logistik', 'click' => 'Tambah Surat Jalan', 'action' => 'Isi barang, penerima, kurir, dan tanggal kirim.', 'result' => 'Surat jalan bernomor dibuat.'],
                ['menu' => 'Logistik → Tracking', 'role' => 'Gudang / Logistik', 'click' => 'Tambah Tracking', 'action' => 'Update lokasi dan status pengiriman.', 'result' => 'Posisi terakhir pengiriman tercatat.'],
                ['menu' => 'Logistik → BAST', 'role' => 'Logistik / PM', 'click' => 'Tambah BAST', 'action' => 'Isi penerima, jabatan, tanggal, dan kondisi barang.', 'result' => 'Serah terima tercatat dan siap diarsipkan.'],
                ['menu' => 'Logistik → Retur', 'role' => 'Gudang / Logistik', 'click' => 'Tambah Retur', 'action' => 'Isi alasan retur dan tanggal diterima kembali.', 'result' => 'Barang retur tercatat.'],
                ['menu' => 'Logistik → Master Kurir', 'role' => 'Admin / Logistik', 'click' => 'Tambah Kurir', 'action' => 'Isi nama, tipe, telepon, dan URL tracking.', 'result' => 'Master kurir tersedia di form surat jalan.'],
                ['menu' => 'Logistik → Laporan Logistik', 'role' => 'Admin / Manager', 'click' => 'Buka laporan', 'action' => 'Lihat rekap pengiriman dan BAST.', 'result' => 'Laporan logistik tersedia.'],
            ],
        ],

        'correspondence' => [
            'label' => 'Persuratan',
            'description' => 'Surat keluar, masuk, surat daerah, disposisi, template, arsip, dan laporan.',
            'steps' => [
                ['menu' => 'Persuratan → Surat Keluar', 'role' => 'Sekretaris / Staff', 'click' => 'Tambah Surat Keluar', 'action' => 'Isi perihal, nomor, tujuan, tanggal, dan isi surat.', 'result' => 'Surat keluar tercatat dan siap dikirim.'],
                ['menu' => 'Persuratan → Surat Masuk', 'role' => 'Sekretaris', 'click' => 'Tambah Surat Masuk', 'action' => 'Isi pengirim, nomor, tanggal terima, dan ringkasan.', 'result' => 'Surat masuk terdaftar.'],
                ['menu' => 'Persuratan → Surat ke Daerah', 'role' => 'Sekretaris / Sales', 'click' => 'Tambah Surat Daerah', 'action' => 'Pilih daerah/OPD, nomor, dan maksud surat.', 'result' => 'Surat ke daerah tercatat dan terlacak.'],
                ['menu' => 'Persuratan → Disposisi', 'role' => 'Manager / Sekretaris', 'click' => 'Tambah Disposisi', 'action' => 'Isi dari, kepada, instruksi, dan batas waktu.', 'result' => 'Disposisi masuk ke daftar tindak lanjut.'],
                ['menu' => 'Persuratan → Template Surat', 'role' => 'Sekretaris / Legal', 'click' => 'Tambah Template', 'action' => 'Isi nama, klasifikasi, dan isi template.', 'result' => 'Template siap dipakai pada surat baru.'],
                ['menu' => 'Persuratan → Arsip', 'role' => 'Sekretaris', 'click' => 'Tambah Arsip', 'action' => 'Isi referensi, tanggal arsip, dan retensi.', 'result' => 'Arsip surat terdokumentasi.'],
                ['menu' => 'Persuratan → Laporan Persuratan', 'role' => 'Admin / Sekretaris', 'click' => 'Buka laporan', 'action' => 'Lihat rekap surat dan disposisi.', 'result' => 'Laporan persuratan tersedia.'],
            ],
        ],

        'procurement' => [
            'label' => 'Pengadaan',
            'description' => 'Permintaan pembelian, RFQ, PO, penerimaan, tagihan vendor, vendor, dan evaluasi.',
            'steps' => [
                ['menu' => 'Pengadaan → Permintaan Pembelian', 'role' => 'PM / Staff', 'click' => 'Tambah Permintaan', 'action' => 'Isi kebutuhan, proyek, estimasi, dan alasan.', 'result' => 'PR tercatat dan menunggu approval.'],
                ['menu' => 'Pengadaan → RFQ & Perbandingan', 'role' => 'Procurement', 'click' => 'Tambah RFQ', 'action' => 'Isi referensi PR, jumlah vendor, dan batas penawaran.', 'result' => 'RFQ siap dikirim ke vendor.'],
                ['menu' => 'Pengadaan → Purchase Order', 'role' => 'Procurement', 'click' => 'Tambah PO', 'action' => 'Pilih vendor, barang, harga, dan tanggal.', 'result' => 'PO bernomor dibuat dan menunggu approval.'],
                ['menu' => 'Pengadaan → Penerimaan Barang', 'role' => 'Gudang / Procurement', 'click' => 'Tambah Penerimaan', 'action' => 'Isi referensi PO, tanggal terima, kondisi, dan lokasi.', 'result' => 'Barang diterima dan stok/aset dapat dibuat.'],
                ['menu' => 'Pengadaan → Tagihan Vendor', 'role' => 'Finance', 'click' => 'Tambah Tagihan', 'action' => 'Isi invoice vendor, tanggal, jatuh tempo, dan total.', 'result' => 'Tagihan vendor tercatat untuk pembayaran.'],
                ['menu' => 'Pengadaan → Master Vendor', 'role' => 'Procurement', 'click' => 'Tambah Vendor', 'action' => 'Isi kontak, email, NPWP, dan alamat.', 'result' => 'Vendor tersedia di form PO/RFQ.'],
                ['menu' => 'Pengadaan → Evaluasi Vendor', 'role' => 'Procurement / Manager', 'click' => 'Tambah Evaluasi', 'action' => 'Isi skor kualitas, pengiriman, dan harga.', 'result' => 'Kinerja vendor terdokumentasi.'],
                ['menu' => 'Pengadaan → Laporan Pengadaan', 'role' => 'Admin / Finance', 'click' => 'Buka laporan', 'action' => 'Lihat nilai PO dan status pengadaan.', 'result' => 'Laporan pengadaan tersedia.'],
            ],
        ],

        'finance' => [
            'label' => 'Keuangan & Tagihan',
            'description' => 'Invoice, piutang, pembayaran, kas/bank, pengeluaran, reimbursement, pajak, dan laporan.',
            'steps' => [
                ['menu' => 'Keuangan → Invoice', 'role' => 'Finance', 'click' => 'Tambah Invoice', 'action' => 'Isi klien, proyek, tanggal, pajak, retensi, dan total.', 'result' => 'Invoice bernomor dibuat.'],
                ['menu' => 'Keuangan → Piutang (AR)', 'role' => 'Finance', 'click' => 'Buka daftar piutang', 'action' => 'Filter jatuh tempo dan status.', 'result' => 'Piutang dan aging terpantau.'],
                ['menu' => 'Keuangan → Pembayaran Masuk', 'role' => 'Finance', 'click' => 'Tambah Pembayaran', 'action' => 'Isi referensi invoice, tanggal, jumlah, dan metode.', 'result' => 'Pembayaran tercatat dan mengurangi piutang.'],
                ['menu' => 'Keuangan → Kas & Bank', 'role' => 'Finance', 'click' => 'Tambah Transaksi', 'action' => 'Pilih jenis masuk/keluar/transfer, rekening, dan nominal.', 'result' => 'Mutasi kas/bank tercatat.'],
                ['menu' => 'Keuangan → Pengeluaran', 'role' => 'Finance / Staff', 'click' => 'Tambah Pengeluaran', 'action' => 'Isi proyek, kategori, tanggal, jumlah, dan penerima.', 'result' => 'Pengeluaran tercatat dan dapat di-approve.'],
                ['menu' => 'Keuangan → Reimbursement', 'role' => 'Staff', 'click' => 'Tambah Klaim', 'action' => 'Isi tanggal, kategori, dan jumlah klaim.', 'result' => 'Klaim masuk daftar reimbursement.'],
                ['menu' => 'Keuangan → Pajak & Retensi', 'role' => 'Finance', 'click' => 'Tambah Pajak', 'action' => 'Isi jenis pajak, dasar pajak, dan periode.', 'result' => 'Kewajiban pajak tercatat.'],
                ['menu' => 'Keuangan → Laporan Keuangan', 'role' => 'Admin / Finance', 'click' => 'Buka laporan', 'action' => 'Lihat total invoice, piutang, dan pengeluaran.', 'result' => 'Laporan keuangan dan KPI tersedia.'],
            ],
        ],

        'crm' => [
            'label' => 'CRM & Klien Daerah',
            'description' => 'Klien, lead, opportunity, aktivitas, penawaran, target, dan laporan.',
            'steps' => [
                ['menu' => 'CRM → Klien & Daerah', 'role' => 'Sales', 'click' => 'Tambah Klien', 'action' => 'Isi nama instansi, tipe, kontak, provinsi, dan kota.', 'result' => 'Data klien/daerah tersimpan.'],
                ['menu' => 'CRM → Lead', 'role' => 'Sales', 'click' => 'Tambah Lead', 'action' => 'Isi sumber, kontak, dan estimasi nilai.', 'result' => 'Lead masuk pipeline.'],
                ['menu' => 'CRM → Opportunity', 'role' => 'Sales', 'click' => 'Tambah Opportunity', 'action' => 'Isi tahap, nilai, probabilitas, dan perkiraan closing.', 'result' => 'Peluang terpantau di pipeline.'],
                ['menu' => 'CRM → Aktivitas Sales', 'role' => 'Sales', 'click' => 'Tambah Aktivitas', 'action' => 'Isi jenis aktivitas, jadwal, PIC, dan hasil.', 'result' => 'Riwayat follow-up tercatat.'],
                ['menu' => 'CRM → Penawaran', 'role' => 'Sales', 'click' => 'Tambah Penawaran', 'action' => 'Isi nomor, klien, tanggal, masa berlaku, dan nilai.', 'result' => 'Penawaran siap dikirim ke klien.'],
                ['menu' => 'CRM → Target Sales', 'role' => 'Sales / Manager', 'click' => 'Tambah Target', 'action' => 'Isi sales, periode, target, dan capaian.', 'result' => 'Target dan pencapaian terpantau.'],
                ['menu' => 'CRM → Laporan CRM', 'role' => 'Admin / Sales', 'click' => 'Buka laporan', 'action' => 'Lihat pipeline dan win rate.', 'result' => 'Laporan CRM tersedia.'],
            ],
        ],

        'contract' => [
            'label' => 'Manajemen Kontrak',
            'description' => 'Kontrak, addendum, milestone, jaminan, kewajiban, dan laporan.',
            'steps' => [
                ['menu' => 'Kontrak → Daftar Kontrak', 'role' => 'Legal / PM', 'click' => 'Tambah Kontrak', 'action' => 'Isi klien, nomor, tanggal, nilai, dan retensi.', 'result' => 'Kontrak terdaftar dan dapat di-approve.'],
                ['menu' => 'Kontrak → Addendum', 'role' => 'Legal', 'click' => 'Tambah Addendum', 'action' => 'Isi referensi kontrak, nomor, tanggal, dan perubahan nilai.', 'result' => 'Addendum tercatat pada kontrak induk.'],
                ['menu' => 'Kontrak → Milestone & Termin', 'role' => 'PM / Finance', 'click' => 'Tambah Milestone', 'action' => 'Isi nama, jatuh tempo, dan nilai.', 'result' => 'Termin pembayaran terencana.'],
                ['menu' => 'Kontrak → Jaminan & Retensi', 'role' => 'Legal / Finance', 'click' => 'Tambah Jaminan', 'action' => 'Isi bank, nomor, nilai, dan masa berlaku.', 'result' => 'Jaminan/retensi terpantau.'],
                ['menu' => 'Kontrak → Kalender Kewajiban', 'role' => 'Legal / PM', 'click' => 'Tambah Kewajiban', 'action' => 'Isi kewajiban, jatuh tempo, dan penanggung jawab.', 'result' => 'Kewajiban kontrak masuk kalender.'],
                ['menu' => 'Kontrak → Laporan Kontrak', 'role' => 'Admin / Legal', 'click' => 'Buka laporan', 'action' => 'Lihat kontrak aktif dan jaminan akan habis.', 'result' => 'Laporan kontrak tersedia.'],
            ],
        ],

        'helpdesk' => [
            'label' => 'Helpdesk & Ticketing',
            'description' => 'Tiket, kunjungan, knowledge base, SLA, tim support, dan laporan.',
            'steps' => [
                ['menu' => 'Helpdesk → Tiket Support', 'role' => 'Staff / Support', 'click' => 'Tambah Tiket', 'action' => 'Isi subjek, klien, kategori, prioritas, dan deskripsi.', 'result' => 'Tiket bernomor dibuat dengan batas SLA.'],
                ['menu' => 'Helpdesk → Tiket Support', 'role' => 'Support Engineer', 'click' => 'Detail → Ubah status', 'action' => 'Isi resolusi, assign engineer, dan ubah status.', 'result' => 'Tiket diproses sampai resolved/closed.'],
                ['menu' => 'Helpdesk → Kunjungan Lapangan', 'role' => 'Support / Manager', 'click' => 'Tambah Kunjungan', 'action' => 'Isi referensi tiket, tanggal, lokasi, dan teknisi.', 'result' => 'Jadwal kunjungan tercatat.'],
                ['menu' => 'Helpdesk → Knowledge Base', 'role' => 'Support Engineer', 'click' => 'Tambah Artikel', 'action' => 'Isi masalah, solusi, tags, dan publish.', 'result' => 'Artikel solusi tersedia untuk tim.'],
                ['menu' => 'Helpdesk → SLA', 'role' => 'Support Manager', 'click' => 'Tambah SLA', 'action' => 'Isi prioritas, response, dan resolution hours.', 'result' => 'Kebijakan SLA tersimpan.'],
                ['menu' => 'Helpdesk → Tim Support', 'role' => 'Admin / Support Manager', 'click' => 'Tambah Anggota', 'action' => 'Isi nama, role, email, dan telepon.', 'result' => 'Daftar tim support diperbarui.'],
                ['menu' => 'Helpdesk → Laporan Helpdesk', 'role' => 'Admin / Support Manager', 'click' => 'Buka laporan', 'action' => 'Lihat tiket terbuka dan prioritas critical.', 'result' => 'Laporan helpdesk tersedia.'],
            ],
        ],

        'payroll' => [
            'label' => 'Payroll & Klaim',
            'description' => 'Periode, gaji, lembur, klaim, slip gaji, transfer, dan laporan.',
            'steps' => [
                ['menu' => 'Payroll → Periode Payroll', 'role' => 'HR / Finance', 'click' => 'Tambah Periode', 'action' => 'Isi judul dan periode payroll.', 'result' => 'Periode payroll dibuat.'],
                ['menu' => 'Payroll → Data Gaji', 'role' => 'HR', 'click' => 'Tambah Data Gaji', 'action' => 'Isi karyawan, gaji pokok, tunjangan, dan potongan.', 'result' => 'Komponen gaji tersimpan.'],
                ['menu' => 'Payroll → Lembur & Potongan', 'role' => 'Karyawan / HR', 'click' => 'Tambah Lembur', 'action' => 'Isi tanggal, jam, dan alasan.', 'result' => 'Lembur tercatat untuk payroll.'],
                ['menu' => 'Payroll → Klaim & Reimbursement', 'role' => 'Karyawan', 'click' => 'Tambah Klaim', 'action' => 'Isi tanggal, jenis, dan jumlah klaim.', 'result' => 'Klaim masuk daftar persetujuan.'],
                ['menu' => 'Payroll → Slip Gaji', 'role' => 'HR / Finance', 'click' => 'Tambah Slip', 'action' => 'Isi periode, karyawan, dan gaji bersih.', 'result' => 'Slip gaji tercatat dan siap dibagikan.'],
                ['menu' => 'Payroll → Transfer Bank', 'role' => 'Finance', 'click' => 'Tambah Transfer', 'action' => 'Isi rekening, total transfer, dan tanggal.', 'result' => 'Rencana transfer payroll tercatat.'],
                ['menu' => 'Payroll → Laporan Payroll', 'role' => 'Admin / HR', 'click' => 'Buka laporan', 'action' => 'Lihat total gaji, klaim, dan lembur.', 'result' => 'Laporan payroll tersedia.'],
            ],
        ],

        'resource' => [
            'label' => 'Timesheet & Resource Planning',
            'description' => 'Timesheet, approval, alokasi, kapasitas, utilisasi, dan laporan.',
            'steps' => [
                ['menu' => 'Resource → Timesheet Saya', 'role' => 'Konsultan / Staff', 'click' => 'Tambah Timesheet', 'action' => 'Isi proyek, tanggal, jam, dan billable.', 'result' => 'Jam kerja tercatat.'],
                ['menu' => 'Resource → Approval Timesheet', 'role' => 'PM / Manager', 'click' => 'Tambah / Ubah status', 'action' => 'Setujui atau tolak timesheet tim.', 'result' => 'Timesheet tervalidasi.'],
                ['menu' => 'Resource → Alokasi Resource', 'role' => 'PM', 'click' => 'Tambah Alokasi', 'action' => 'Isi karyawan, proyek, role, persentase, dan periode.', 'result' => 'Alokasi tim terencana.'],
                ['menu' => 'Resource → Kapasitas Tim', 'role' => 'PM / PMO', 'click' => 'Tambah Kapasitas', 'action' => 'Isi jam tersedia dan terpakai.', 'result' => 'Kapasitas tim terpantau.'],
                ['menu' => 'Resource → Utilisasi', 'role' => 'PMO / Manager', 'click' => 'Tambah Utilisasi', 'action' => 'Isi jam billable/non-billable dan persentase.', 'result' => 'Utilisasi konsultan terukur.'],
                ['menu' => 'Resource → Laporan Resource', 'role' => 'Admin / PMO', 'click' => 'Buka laporan', 'action' => 'Lihat total jam dan utilisasi.', 'result' => 'Laporan resource tersedia.'],
            ],
        ],

        'approval' => [
            'label' => 'Approval Workflow',
            'description' => 'Inbox, permintaan, riwayat, delegasi, workflow, dan laporan approval.',
            'steps' => [
                ['menu' => 'Approval → Inbox Approval', 'role' => 'Manager / Direksi', 'click' => 'Buka inbox', 'action' => 'Lihat semua permintaan pending.', 'result' => 'Daftar approval yang menunggu tampil.'],
                ['menu' => 'Approval → Detail Permintaan', 'role' => 'Approver', 'click' => 'Ubah status / decision', 'action' => 'Isi catatan lalu set approved/rejected.', 'result' => 'Status permintaan berubah dan notifikasi terkirim.'],
                ['menu' => 'Approval → Permintaan Saya', 'role' => 'Pemohon', 'click' => 'Buka daftar', 'action' => 'Pantau status permintaan sendiri.', 'result' => 'Progres approval terlihat.'],
                ['menu' => 'Approval → Riwayat Approval', 'role' => 'Semua role', 'click' => 'Buka riwayat', 'action' => 'Lihat permintaan yang sudah diputuskan.', 'result' => 'Riwayat keputusan terdokumentasi.'],
                ['menu' => 'Approval → Delegasi', 'role' => 'Approver', 'click' => 'Tambah Delegasi', 'action' => 'Isi dari, kepada, dan periode delegasi.', 'result' => 'Approval dapat didelegasikan saat tidak tersedia.'],
                ['menu' => 'Approval → Workflow', 'role' => 'Admin', 'click' => 'Tambah Workflow', 'action' => 'Isi entitas, modul, role approver, dan batas nominal.', 'result' => 'Aturan approval tersimpan.'],
                ['menu' => 'Approval → Laporan Approval', 'role' => 'Admin', 'click' => 'Buka laporan', 'action' => 'Lihat jumlah pending, approved, dan rejected.', 'result' => 'Laporan approval tersedia.'],
            ],
        ],

        'analytics' => [
            'label' => 'Analitik & Laporan',
            'description' => 'Dashboard eksekutif dan ringkasan lintas modul.',
            'steps' => [
                ['menu' => 'Analitik → Dashboard Eksekutif', 'role' => 'Direksi / Admin', 'click' => 'Buka dashboard', 'action' => 'Lihat total data lintas modul.', 'result' => 'Ringkasan eksekutif tampil.'],
                ['menu' => 'Analitik → Proyek & Profitabilitas', 'role' => 'Direksi / PM', 'click' => 'Pilih domain', 'action' => 'Lihat status dan nilai kontrak.', 'result' => 'Kesehatan proyek terpantau.'],
                ['menu' => 'Analitik → Keuangan', 'role' => 'Finance / Direksi', 'click' => 'Pilih domain', 'action' => 'Lihat invoice dan piutang.', 'result' => 'Kesehatan keuangan terlihat.'],
                ['menu' => 'Analitik → CRM', 'role' => 'Sales / Direksi', 'click' => 'Pilih domain', 'action' => 'Lihat pipeline dan peluang.', 'result' => 'Pipeline penjualan terpantau.'],
                ['menu' => 'Analitik → Aset', 'role' => 'Asset Officer / Direksi', 'click' => 'Pilih domain', 'action' => 'Lihat status aset.', 'result' => 'Kondisi aset terpantau.'],
                ['menu' => 'Analitik → Helpdesk', 'role' => 'Support Manager / Direksi', 'click' => 'Pilih domain', 'action' => 'Lihat tiket dan SLA.', 'result' => 'Kinerja support terlihat.'],
                ['menu' => 'Analitik → SDM', 'role' => 'HR / Direksi', 'click' => 'Pilih domain', 'action' => 'Lihat payroll dan utilisasi.', 'result' => 'Kondisi SDM terpantau.'],
                ['menu' => 'Analitik → Laporan Terjadwal', 'role' => 'Admin', 'click' => 'Buka laporan', 'action' => 'Lihat ringkasan seluruh data ERP.', 'result' => 'Kesiapan laporan terjadwal terlihat.'],
            ],
        ],
    ],

    'mobile' => [
        ['screen' => 'Login', 'role' => 'Semua', 'action' => 'Isi email & password, klik Masuk.', 'result' => 'Token tersimpan, masuk ke Beranda.'],
        ['screen' => 'Beranda', 'role' => 'Semua', 'action' => 'Lihat statistik presensi, cuti, tim, project, dan pengumuman.', 'result' => 'Ringkasan harian tampil.'],
        ['screen' => 'Presensi', 'role' => 'Staff / Atasan', 'action' => 'Klik Check In/Check Out, izinkan GPS & kamera, ambil foto.', 'result' => 'Presensi tercatat dengan wajah dan koordinat.'],
        ['screen' => 'Presensi → Riwayat', 'role' => 'Staff / Atasan', 'action' => 'Pilih bulan/status.', 'result' => 'Riwayat presensi tampil.'],
        ['screen' => 'Tim', 'role' => 'Atasan / Admin', 'action' => 'Buka tab Tim lalu pilih anggota.', 'result' => 'Presensi tim dan detail anggota tampil.'],
        ['screen' => 'Approval', 'role' => 'Atasan / Admin', 'action' => 'Buka pengajuan lalu Setujui/Tolak.', 'result' => 'Status cuti berubah.'],
        ['screen' => 'Cuti', 'role' => 'Staff', 'action' => 'Klik Ajukan Cuti, isi form & lampiran.', 'result' => 'Pengajuan cuti terkirim.'],
        ['screen' => 'Internal', 'role' => 'Semua sesuai akses', 'action' => 'Pilih Project, Kanban, Gantt, Aktivitas, atau Konten.', 'result' => 'Data project/aktivitas/konten tampil.'],
        ['screen' => 'Lainnya → Modul ERP', 'role' => 'Semua', 'action' => 'Pilih Modul ERP, lalu pilih modul (Asset, Logistik, Keuangan, dsb.) atau Penjelasan Aplikasi.', 'result' => 'Daftar modul ERP native tampil.'],
        ['screen' => 'Modul ERP → Detail Modul', 'role' => 'Semua', 'action' => 'Pilih halaman modul untuk melihat ringkasan dan daftar data.', 'result' => 'Ringkasan modul dan daftar data tampil native.'],
        ['screen' => 'Modul ERP → Data & Detail', 'role' => 'Semua', 'action' => 'Cari data, buka detail record, dan lihat status.', 'result' => 'Detail data ERP tampil tanpa WebView.'],
        ['screen' => 'Lainnya / Admin', 'role' => 'Admin / Verifikator', 'action' => 'Pilih resource admin, hari libur, atau laporan.', 'result' => 'Halaman admin mobile terbuka.'],
        ['screen' => 'Profil', 'role' => 'Semua', 'action' => 'Ubah profil, foto, atau password.', 'result' => 'Data profil diperbarui.'],
    ],
];
