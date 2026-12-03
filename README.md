# SIKBD — Sistem Informasi Keamanan Basis Data

**Kelompok 5** — Topik: Sistem Informasi Keamanan Basis Data
Studi kasus: **PT Arunika Digital Nusantara**

Live demo: https://sikbd-project.infinityfreeapp.com/

---

## Daftar Isi

- [Tentang Sistem](#tentang-sistem)
- [Studi Kasus](#studi-kasus)
- [Metode Pengembangan (SDLC)](#metode-pengembangan-sdlc)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Struktur Role Pengguna](#struktur-role-pengguna)
- [Struktur Database](#struktur-database)
- [Alur Penggunaan Website](#alur-penggunaan-website)
- [Fitur Keamanan](#fitur-keamanan)
- [Fitur Laporan](#fitur-laporan)
- [Struktur Folder Proyek](#struktur-folder-proyek)
- [Instalasi & Deployment](#instalasi--deployment)
- [Akun Demo](#akun-demo)

---

## Tentang Sistem

**SIKBD (Sistem Informasi Keamanan Basis Data)** adalah aplikasi web yang bergerak di bidang **keamanan informasi dan tata kelola data (IT security governance)**.

Sistem ini membantu organisasi mengelola keamanan basis datanya secara terpusat: mengatur hak akses pengguna berbasis role, mencatat dan menindaklanjuti insiden keamanan, mendokumentasikan temuan hasil audit, merekam seluruh aktivitas pengguna ke dalam audit log, melakukan backup database, serta menghasilkan laporan dalam format CSV, Excel, dan PDF.

## Studi Kasus

**PT Arunika Digital Nusantara** adalah perusahaan fiktif penyedia layanan digital yang mengelola data karyawan dan data pelanggan dalam jumlah besar.

**Permasalahan yang dihadapi perusahaan sebelum menggunakan SIKBD:**

- Hak akses terhadap data tidak dibedakan antar pengguna, sehingga siapa pun berpotensi melihat atau mengubah data sensitif.
- Insiden keamanan (contoh: email phishing, percobaan login mencurigakan) tidak tercatat dan sulit dilacak penanganannya.
- Temuan hasil pemeriksaan keamanan tidak terdokumentasi, sehingga tidak jelas status perbaikannya.
- Tidak ada jejak aktivitas pengguna (audit trail), dan backup database dilakukan secara manual tanpa catatan.
- Penyusunan laporan untuk manajemen memakan waktu karena data tersebar di berbagai tempat.

**Solusi yang diberikan SIKBD:**

Memusatkan seluruh proses di atas dalam satu sistem berbasis web dengan tiga peran pengguna (Admin, Auditor, User), dilengkapi pencatatan otomatis, mekanisme keamanan berlapis, dan fitur pelaporan multi-format.

## Metode Pengembangan (SDLC)

Pengembangan SIKBD menggunakan model **Waterfall**, karena kebutuhan sistem sudah terdefinisi sejak awal dan tahapannya berjalan berurutan.

| Tahap | Kegiatan |
|---|---|
| **1. Perencanaan** | Menentukan topik (keamanan basis data), tujuan sistem, studi kasus, pembagian tugas kelompok, serta platform yang digunakan (PHP, MySQL, InfinityFree, GitHub). |
| **2. Analisis Kebutuhan** | Mengidentifikasi kebutuhan fungsional: login multi-role, CRUD data master, pencatatan insiden dan temuan audit, audit log, backup, serta laporan CSV/Excel/PDF. Kebutuhan non-fungsional: aman, mudah digunakan, dapat diakses secara online. |
| **3. Desain** | Merancang struktur database (ERD), alur autentikasi berbasis role, serta desain antarmuka dashboard untuk tiap role. |
| **4. Implementasi** | Penulisan kode PHP (PDO) dengan prepared statement, antarmuka berbasis dashboard, modul CRUD untuk setiap entitas, mekanisme keamanan (CSRF, hashing password), serta integrasi pustaka Dompdf (PDF) dan PhpSpreadsheet (Excel). |
| **5. Pengujian** | Pengujian fungsional (black-box) pada setiap modul CRUD, pengujian kontrol akses per role, pengujian keamanan (percobaan SQL Injection dan CSRF), serta pengujian unduh laporan di tiga format. |
| **6. Deployment & Pemeliharaan** | Hosting di InfinityFree, database dikelola melalui phpMyAdmin, kode sumber disimpan di GitHub, serta backup database berkala melalui menu Backup. |

## Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Bahasa server | PHP (native, PDO) |
| Basis data | MySQL / MariaDB |
| Administrasi basis data | phpMyAdmin |
| Hosting | InfinityFree |
| Versi kontrol | GitHub |
| Export PDF | Dompdf |
| Export Excel | PhpOffice/PhpSpreadsheet |
| Visualisasi dashboard | Chart.js |
| Keamanan | Password hashing (bcrypt), CSRF token, prepared statement (PDO) |

## Struktur Role Pengguna

| Role | Deskripsi |
|---|---|
| **Admin** | Mengelola seluruh data sistem: pengguna, karyawan, pelanggan, insiden keamanan, temuan audit, backup database, dan laporan. |
| **Auditor** | Memantau kondisi keamanan sistem: melihat ringkasan insiden, aktivitas audit, dan temuan audit tanpa mengubah data operasional. |
| **User** | Pengguna umum yang dapat melaporkan insiden keamanan yang ditemukan serta melihat riwayat laporannya sendiri. |

## Struktur Database

Tabel utama yang digunakan SIKBD:

- `users` — akun pengguna beserta role dan status aktif/nonaktif
- `roles` — daftar role (admin, auditor, user)
- `employees` — data karyawan perusahaan
- `customers` — data pelanggan perusahaan
- `security_incidents` — insiden keamanan beserta tingkat keparahan dan status penanganan
- `audit_findings` — temuan hasil audit beserta tingkat risiko dan rekomendasi
- `audit_logs` — jejak seluruh aktivitas pengguna di sistem
- `login_attempts` — riwayat percobaan login (berhasil/gagal)
- `backups` — riwayat backup database yang telah dibuat

## Alur Penggunaan Website

### 1. Autentikasi
Pengguna masuk melalui halaman **Login**. Sistem memeriksa kredensial, mencatat percobaan login (berhasil maupun gagal) ke tabel `login_attempts`, lalu mengarahkan pengguna ke dashboard sesuai role masing-masing.

### 2. Dashboard
- **Admin**: ringkasan jumlah pengguna, karyawan, pelanggan, insiden, serta grafik aktivitas login dan aktivitas sistem terbaru.
- **Auditor**: ringkasan aktivitas audit 7 hari terakhir, akses cepat ke data audit, serta daftar insiden keamanan terbaru.
- **User**: informasi akun pribadi, form untuk melaporkan insiden keamanan baru, dan riwayat laporan yang pernah diajukan.

### 3. Pengelolaan Data (CRUD) — khusus Admin
Admin dapat melakukan **Create, Read, Update, Delete** pada:
- **Users** — menambah/mengubah akun, mengatur role dan status aktif
- **Employees** — data karyawan (kode karyawan, nama, departemen, jabatan, kontak)
- **Customers** — data pelanggan (kode pelanggan, nama, kontak, status)
- **Security Incidents** — judul, deskripsi, tingkat keparahan (`low`/`medium`/`high`/`critical`), status (`open` → `investigating` → `resolved` → `closed`)
- **Audit Findings** — judul, deskripsi, tingkat risiko, rekomendasi, status (`open` → `in_progress` → `resolved`)
- **Backups** — membuat, mengunduh, dan menghapus backup database

### 4. Pelaporan Insiden oleh User
User dapat melaporkan insiden keamanan yang ditemukan melalui dashboard-nya. Laporan tersebut langsung muncul di modul Insiden milik Admin untuk ditindaklanjuti.

### 5. Audit Log
Setiap aksi penting (login, tambah, ubah, hapus data) otomatis tercatat di **Audit Log** beserta pelaku, waktu, dan alamat IP, sehingga seluruh aktivitas sistem dapat ditelusuri.

### 6. Laporan
Admin dapat mengunduh laporan dari setiap modul (users, employees, customers, incidents, audit findings, audit logs, backups) dalam format **CSV**, **Excel (.xlsx)**, dan **PDF**.

## Fitur Keamanan

| Mekanisme | Implementasi |
|---|---|
| Hashing password | `password_hash()` / `password_verify()` (bcrypt) |
| Proteksi SQL Injection | PDO prepared statement (`PDO::ATTR_EMULATE_PREPARES => false`) |
| Proteksi CSRF | Token unik per sesi (`csrf_token`), divalidasi dengan `hash_equals()` pada setiap form POST |
| Keamanan sesi | Cookie sesi `HttpOnly`, `SameSite=Lax`, mode sesi ketat (`use_strict_mode`) |
| Kontrol akses | Role-based access control (RBAC) melalui `require_role()` pada setiap halaman |
| Jejak aktivitas | Pencatatan otomatis ke `audit_logs` dan `login_attempts` |
| Proteksi folder backup | Folder backup dilindungi `.htaccess` agar tidak dapat diakses langsung dari browser |

## Fitur Laporan

Setiap modul data memiliki tombol unduh laporan di tiga format:

| Format | Pustaka | Keterangan |
|---|---|---|
| CSV | native PHP | Ringan, mudah dibuka di spreadsheet apa pun |
| Excel (.xlsx) | PhpOffice/PhpSpreadsheet | Format Excel asli, bukan sekadar HTML |
| PDF | Dompdf | Siap cetak untuk kebutuhan dokumentasi/audit |

## Struktur Folder Proyek

```
htdocs/
├── account/              # Ganti password pengguna
├── admin/                # Modul khusus Admin
│   ├── audit-findings/   # CRUD temuan audit
│   ├── audit-logs/       # Lihat audit log
│   ├── backups/          # Backup database
│   ├── customers/        # CRUD data pelanggan
│   ├── employees/        # CRUD data karyawan
│   ├── incidents/        # CRUD insiden keamanan
│   ├── reports/          # Export CSV / Excel / PDF
│   ├── users/            # CRUD pengguna & role
│   └── dashboard.php
├── auditor/
│   └── dashboard.php     # Dashboard khusus Auditor
├── user/
│   └── dashboard.php     # Dashboard khusus User
├── auth/
│   ├── login.php
│   ├── logout.php
│   └── setup.php         # Setup akun awal (nonaktifkan setelah pemakaian)
├── config/
│   ├── app.php           # Konfigurasi nama aplikasi & session
│   └── database.php      # Koneksi database (JANGAN di-commit ke publik)
├── includes/
│   ├── auth.php          # Fungsi autentikasi & RBAC
│   ├── csrf.php          # Fungsi proteksi CSRF
│   ├── backup.php        # Fungsi backup database
│   ├── report_helper.php # Helper data untuk laporan
│   ├── header.php / footer.php / sidebar.php
├── vendor/               # Dependency Composer (Dompdf, PhpSpreadsheet)
├── tentang.php           # Halaman publik: konsep, studi kasus, SDLC
└── index.php             # Entry point, redirect sesuai status login
```

## Instalasi & Deployment

### Deployment ke InfinityFree

1. Buat akun hosting di [InfinityFree](https://infinityfree.com) dan buat database MySQL baru.
2. Buka **phpMyAdmin**, lalu import skema database (file `.sql`) melalui tab **Import**.
3. Sesuaikan kredensial koneksi di `config/database.php` dengan data dari panel InfinityFree (host, nama database, username, password).
4. Upload seluruh isi folder `htdocs/` ke folder `htdocs` pada hosting melalui File Manager atau FTP.
5. Akses website melalui domain yang telah disediakan InfinityFree.

### Menjalankan secara lokal

1. Pastikan PHP dan MySQL (XAMPP/Laragon) sudah terpasang.
2. Clone repository ini ke folder `htdocs` lokal.
3. Import skema database ke MySQL lokal melalui phpMyAdmin.
4. Sesuaikan `config/database.php` dengan kredensial database lokal.
5. Akses melalui `http://localhost/sikbd`.

> **Catatan keamanan:** jangan menyertakan kredensial database asli saat mengunggah proyek ke repository publik. Gunakan file contoh (`database.example.php`) dan tambahkan file konfigurasi asli ke `.gitignore`.

## Akun Demo

| Role | Username | Password |
|---|---|---|
| Admin | `demo_admin` | `Demo@Sikbd2026` |
| Auditor | `demo_auditor` | `Demo@Sikbd2026` |
| User | `demo_user` | `Demo@Sikbd2026` |

---

**Kelompok 5 — Sistem Informasi Keamanan Basis Data**
