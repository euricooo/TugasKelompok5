# SIKBD – Sistem Informasi Keamanan Basis Data

**SIKBD (Sistem Informasi Keamanan Basis Data)** adalah aplikasi berbasis web yang dirancang untuk membantu perusahaan dalam mengelola, memantau, dan mendokumentasikan aspek keamanan basis data serta aktivitas pengguna dalam sistem.

Proyek ini menggunakan studi kasus perusahaan simulasi **PT Arunika Digital Nusantara** sebagai gambaran penerapan sistem informasi keamanan basis data di lingkungan perusahaan.

## 📌 Tentang Proyek

SIKBD dikembangkan sebagai proyek pembelajaran untuk menerapkan konsep Sistem Informasi, keamanan basis data, pengelolaan hak akses, pencatatan aktivitas, serta penanganan insiden keamanan.

Melalui aplikasi ini, administrator dan tim terkait dapat mengelola data pengguna, memantau aktivitas sistem, mencatat insiden keamanan, serta mendokumentasikan hasil audit keamanan.

## 🎯 Tujuan

- Membantu pengelolaan keamanan basis data secara terstruktur.
- Mengelola akun pengguna dan hak akses berdasarkan peran.
- Mendokumentasikan aktivitas pengguna melalui audit log.
- Mencatat dan memantau insiden keamanan.
- Membantu pengelolaan dokumentasi backup basis data.
- Mendukung proses audit dan evaluasi keamanan sistem.
- Menyediakan informasi keamanan dalam bentuk laporan.

## ⚙️ Fitur Sistem

Fitur yang dirancang dalam SIKBD meliputi:

| Fitur | Deskripsi |
|---|---|
| Dashboard | Menampilkan ringkasan informasi dan aktivitas sistem. |
| Manajemen Pengguna | Mengelola akun pengguna yang terdaftar. |
| Manajemen Role | Mengatur peran pengguna dalam sistem. |
| Manajemen Permission | Mengatur hak akses berdasarkan peran. |
| Data Karyawan | Mengelola informasi karyawan. |
| Data Pelanggan | Mengelola informasi pelanggan. |
| Audit Log | Mendokumentasikan aktivitas pengguna yang dicatat sistem. |
| Security Incident | Mencatat dan memantau insiden keamanan. |
| Backup Management | Mengelola dokumentasi informasi backup basis data. |
| Login Attempts | Memantau catatan percobaan login. |
| Audit Findings | Mendokumentasikan temuan hasil audit keamanan. |
| Export Laporan | Menyediakan fitur ekspor laporan PDF, Excel, dan CSV apabila tersedia dan berfungsi pada versi aplikasi. |

## 🛠️ Teknologi yang Digunakan

- **PHP** – Bahasa pemrograman sisi server.
- **MySQL** – Sistem manajemen basis data.
- **PDO** – Penghubung aplikasi PHP dengan database.
- **HTML5** – Struktur halaman web.
- **CSS3** – Pengaturan tampilan aplikasi.
- **JavaScript** – Interaksi pada halaman web.
- **Bootstrap** – Membantu pembuatan antarmuka responsif.
- **Chart.js** – Visualisasi data dalam bentuk grafik.
- **Dompdf** – Library untuk menghasilkan dokumen PDF.
- **PhpSpreadsheet** – Library untuk membuat dan mengolah file Excel.

## 🗄️ Struktur Database

Database yang digunakan bernama `sikbd_db`.

Database dirancang dengan beberapa tabel utama:

| No. | Nama Tabel | Fungsi |
|---:|---|---|
| 1 | `roles` | Menyimpan data peran pengguna. |
| 2 | `permissions` | Menyimpan daftar hak akses. |
| 3 | `role_permissions` | Menghubungkan peran dengan hak akses. |
| 4 | `users` | Menyimpan data akun pengguna. |
| 5 | `employees` | Menyimpan data karyawan. |
| 6 | `customers` | Menyimpan data pelanggan. |
| 7 | `audit_logs` | Menyimpan catatan aktivitas sistem. |
| 8 | `security_incidents` | Menyimpan data insiden keamanan. |
| 9 | `backups` | Menyimpan informasi dokumentasi backup. |
| 10 | `login_attempts` | Menyimpan catatan percobaan login. |
| 11 | `system_settings` | Menyimpan pengaturan sistem. |
| 12 | `audit_findings` | Menyimpan temuan audit keamanan. |

## 💻 Persyaratan Sistem

Untuk menjalankan aplikasi secara lokal, diperlukan:

- Windows, Linux, atau macOS.
- Web server Apache.
- PHP dengan versi yang kompatibel dengan source code.
- MySQL atau MariaDB.
- XAMPP atau lingkungan server lokal sejenis.
- Web browser seperti Google Chrome, Microsoft Edge, atau Mozilla Firefox.
- Composer dan library proyek untuk kebutuhan ekspor laporan.

## 🚀 Instalasi dan Menjalankan Aplikasi

### 1. Clone Repository

Buka terminal atau Command Prompt, kemudian jalankan:

```bash
git clone URL_REPOSITORY_KAMU
```

Ganti `URL_REPOSITORY_KAMU` dengan alamat repository GitHub proyek.

### 2. Pindahkan Folder Proyek

Letakkan folder proyek ke direktori:

```text
C:\xampp\htdocs\sikbd
```

### 3. Jalankan XAMPP

Aktifkan:
- Apache
- MySQL

### 4. Buat Database

1. Buka phpMyAdmin.
2. Buat database dengan nama `sikbd_db`.
3. Import file database `.sql` yang tersedia di repository.

### 5. Konfigurasi Database

Sesuaikan konfigurasi koneksi database pada file konfigurasi proyek dengan pengaturan MySQL lokal.

Contoh konfigurasi lokal:

```php
$host = "localhost";
$dbname = "sikbd_db";
$username = "root";
$password = "";
```

Sesuaikan dengan konfigurasi database yang digunakan.

### 6. Instalasi Library

Jika proyek menggunakan Composer dan tersedia file `composer.json`, jalankan:

```bash
composer install
```

### 7. Jalankan Website

Buka browser dan akses:

```text
http://localhost/sikbd/
```

Pastikan database dan konfigurasi aplikasi sudah benar sebelum melakukan login.

## 🔐 Keamanan Sistem

SIKBD menerapkan beberapa konsep keamanan, antara lain:

- Autentikasi pengguna melalui halaman login.
- Penggunaan password hashing untuk penyimpanan kata sandi.
- Pengaturan hak akses berdasarkan role.
- Penggunaan PDO untuk interaksi dengan database.
- Pencatatan aktivitas pengguna yang didukung sistem.
- Pemantauan percobaan login.
- Dokumentasi insiden dan temuan audit keamanan.

Penerapan fitur keamanan harus disesuaikan dengan implementasi aktual aplikasi.

## 🔄 Metode Pengembangan (SDLC)

Pengembangan SIKBD menggunakan pendekatan **Software Development Life Cycle (SDLC)** dengan tahapan:

1. **Perencanaan (Planning):** Menentukan permasalahan, kebutuhan, dan tujuan sistem.
2. **Analisis (Analysis):** Mengidentifikasi kebutuhan pengguna serta proses keamanan yang diperlukan.
3. **Perancangan (Design):** Merancang database, struktur aplikasi, antarmuka, dan alur sistem.
4. **Implementasi (Implementation):** Mengembangkan aplikasi menggunakan PHP, MySQL, HTML, CSS, dan JavaScript.
5. **Pengujian (Testing):** Memeriksa fungsi sistem, autentikasi, pengelolaan data, dan fitur lainnya.
6. **Penerapan (Deployment):** Memasang aplikasi pada server hosting agar dapat diakses melalui internet.
7. **Pemeliharaan (Maintenance):** Melakukan perbaikan dan pengembangan berdasarkan hasil penggunaan dan pengujian.

## 🌐 Hosting

Aplikasi SIKBD dipublikasikan melalui layanan hosting InfinityFree.

**Alamat Website:**

https://sikbd-project.infinityfreeapp.com/

Ketersediaan website bergantung pada kondisi server dan layanan hosting.

## 🏢 Studi Kasus

SIKBD menggunakan perusahaan simulasi **PT Arunika Digital Nusantara** sebagai objek studi kasus.

Contoh permasalahan yang dapat disimulasikan:

- Percobaan login berulang menggunakan akun yang tidak sah.
- Pengguna memiliki hak akses yang tidak sesuai dengan tugasnya.
- Terjadi insiden keamanan yang perlu dicatat dan ditindaklanjuti.
- Kehilangan atau kerusakan data yang membutuhkan proses pemulihan.
- Ditemukan kelemahan keamanan melalui kegiatan audit.
- Aktivitas pengguna perlu ditelusuri melalui audit log.

Contoh tersebut merupakan skenario pembelajaran, bukan klaim bahwa insiden benar-benar terjadi di perusahaan nyata.

## 👨‍💻 Pengembang

**Nama:** kelompok 5
**Program Studi:** Teknik Informatika  
**Perguruan Tinggi:** Universitas Muhammadiyah Prof. DR. HAMKA (UHAMKA)

Proyek ini dikembangkan untuk memenuhi kebutuhan pembelajaran dan penerapan materi Sistem Informasi Keamanan Basis Data.

## 📄 Lisensi

Proyek ini dikembangkan untuk keperluan pendidikan dan pembelajaran. Penggunaan serta pengembangan lebih lanjut dapat disesuaikan dengan kebutuhan dan ketentuan pengembang.

---

**SIKBD – Sistem Informasi Keamanan Basis Data**  
*Mengelola, Memantau, dan Mendokumentasikan Keamanan Basis Data.*
