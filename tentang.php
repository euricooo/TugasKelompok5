<?php require_once __DIR__ . '/config/app.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tentang Sistem - SIKBD</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f1f5fa;font-family:Arial,sans-serif;color:#1c2b3f}
.hero{background:linear-gradient(145deg,#153d70,#2675c9);color:#fff;padding:55px 0}
.hero p{color:#dceaff}.cardx{background:#fff;border-radius:14px;padding:26px;margin-bottom:22px;box-shadow:0 8px 28px rgba(20,45,80,.08)}
.step{border-left:4px solid #2675c9;padding:6px 0 6px 14px;margin-bottom:14px}.step b{color:#153d70}
.badge-x{background:#e4eefb;color:#153d70;padding:5px 10px;border-radius:20px;font-size:13px;margin:2px;display:inline-block}
</style>
</head>
<body>
<div class="hero"><div class="container">
  <h1 class="fw-bold">SIKBD</h1>
  <p class="fs-5 mb-1">Sistem Informasi Keamanan Basis Data</p>
  <p class="mb-3">Kelompok 5 &middot; <?= htmlspecialchars(COMPANY_NAME) ?></p>
  <a href="auth/login.php" class="btn btn-light">Coba Sistem (Login)</a>
</div></div>

<div class="container py-4">

<div class="cardx" id="konsep">
  <h3>Konsep &amp; Bidang</h3>
  <p>SIKBD bergerak di bidang <b>keamanan informasi dan tata kelola data (IT security governance)</b>. Sistem ini menjadi pusat pengelolaan keamanan basis data perusahaan: mengatur siapa boleh mengakses apa, mencatat insiden keamanan, mendokumentasikan temuan audit, merekam seluruh aktivitas pengguna, serta menyediakan laporan dan backup database.</p>
  <span class="badge-x">Manajemen Pengguna &amp; Role</span><span class="badge-x">Data Karyawan</span><span class="badge-x">Data Pelanggan</span><span class="badge-x">Insiden Keamanan</span><span class="badge-x">Temuan Audit</span><span class="badge-x">Audit Log</span><span class="badge-x">Backup Database</span><span class="badge-x">Laporan CSV / Excel / PDF</span>
</div>

<div class="cardx" id="studi-kasus">
  <h3>Studi Kasus</h3>
  <p><b><?= htmlspecialchars(COMPANY_NAME) ?></b> (perusahaan fiktif) adalah penyedia layanan digital yang mengelola data karyawan dan data pelanggan dalam jumlah besar.</p>
  <h6 class="mt-3">Masalah yang dihadapi</h6>
  <ul>
    <li>Hak akses ke data tidak dibedakan, sehingga siapa pun berpotensi melihat atau mengubah data sensitif.</li>
    <li>Insiden keamanan (misalnya percobaan login mencurigakan atau kebocoran data) tidak tercatat dan sulit dilacak penanganannya.</li>
    <li>Temuan hasil pemeriksaan keamanan tidak terdokumentasi, sehingga tidak jelas mana yang sudah diperbaiki.</li>
    <li>Tidak ada jejak aktivitas pengguna dan backup database dilakukan manual tanpa catatan.</li>
    <li>Penyusunan laporan untuk manajemen memakan waktu karena data tersebar.</li>
  </ul>
  <h6 class="mt-3">Solusi</h6>
  <p>SIKBD memusatkan semuanya dalam satu sistem berbasis web dengan tiga peran pengguna:</p>
  <div class="table-responsive"><table class="table table-bordered align-middle bg-white">
    <tr><th>Role</th><th>Peran dalam kasus</th></tr>
    <tr><td><b>Admin</b></td><td>Administrator sistem: mengelola pengguna, data, insiden, temuan audit, backup, dan laporan.</td></tr>
    <tr><td><b>Auditor</b></td><td>Pemeriksa keamanan database: memantau dan memeriksa kondisi keamanan serta temuan audit.</td></tr>
    <tr><td><b>User</b></td><td>Pengguna umum: mengakses dashboard sesuai hak yang diberikan.</td></tr>
  </table></div>
  <h6 class="mt-3">Mekanisme keamanan yang diterapkan</h6>
  <span class="badge-x">Password di-hash (bcrypt)</span><span class="badge-x">Proteksi CSRF</span><span class="badge-x">Session aman (HttpOnly, SameSite)</span><span class="badge-x">Prepared statement (anti SQL Injection)</span><span class="badge-x">Kontrol akses berbasis role &amp; permission</span><span class="badge-x">Pencatatan percobaan login</span><span class="badge-x">Audit log aktivitas</span><span class="badge-x">Folder backup terkunci (.htaccess)</span>
</div>

<div class="cardx" id="sdlc">
  <h3>Metode SDLC: Waterfall</h3>
  <p>Pengembangan mengikuti model <b>Waterfall</b> karena kebutuhan sistem sudah jelas sejak awal dan tahapannya berurutan.</p>
  <div class="step"><b>1. Perencanaan (Planning).</b> Menentukan topik (keamanan basis data), tujuan sistem, studi kasus, pembagian tugas kelompok, dan platform (PHP, MySQL, InfinityFree, GitHub).</div>
  <div class="step"><b>2. Analisis Kebutuhan.</b> Mengidentifikasi pengguna (admin, auditor, user) dan kebutuhan fungsional: login, CRUD data, pencatatan insiden dan temuan audit, audit log, backup, serta laporan CSV/Excel/PDF. Kebutuhan non-fungsional: aman, mudah dipakai, dapat diakses online.</div>
  <div class="step"><b>3. Desain.</b> Merancang struktur database MySQL (users, roles, permissions, employees, customers, security_incidents, audit_findings, audit_logs, login_attempts, backups), alur login berbasis role, dan tampilan antarmuka dashboard.</div>
  <div class="step"><b>4. Implementasi.</b> Penulisan kode PHP (PDO), antarmuka Bootstrap, modul CRUD, proteksi keamanan, dan fitur ekspor memakai pustaka Dompdf (PDF) serta PhpSpreadsheet (Excel).</div>
  <div class="step"><b>5. Pengujian.</b> Uji fungsional (black-box) tiap modul CRUD, uji hak akses per role, uji login gagal/berhasil, dan uji unduh laporan di tiga format.</div>
  <div class="step"><b>6. Deployment &amp; Pemeliharaan.</b> Hosting di InfinityFree, database dikelola lewat phpMyAdmin, kode disimpan di GitHub, dan backup database berkala dari menu Backup.</div>
</div>

<div class="cardx" id="php">
  <h3>Tentang PHP</h3>
  <p><b>PHP (PHP: Hypertext Preprocessor)</b> adalah bahasa pemrograman <i>server-side</i>: kode dijalankan di server, lalu hasilnya (HTML) dikirim ke browser. PHP dipilih karena gratis, didukung hampir semua hosting (termasuk InfinityFree), dan terhubung mudah dengan MySQL.</p>
  <h6>Peran PHP di SIKBD</h6>
  <ul>
    <li><b>Koneksi database:</b> memakai PDO dengan prepared statement agar aman dari SQL Injection.</li>
    <li><b>Autentikasi:</b> <code>password_hash()</code> / <code>password_verify()</code> dan <code>$_SESSION</code> untuk login serta pembatasan akses per role.</li>
    <li><b>CRUD:</b> Create (tambah), Read (tampil), Update (ubah), Delete (hapus) data di setiap modul.</li>
    <li><b>Laporan:</b> menghasilkan file CSV, Excel (.xlsx), dan PDF dari data database.</li>
    <li><b>Composer:</b> mengelola pustaka pihak ketiga (Dompdf dan PhpSpreadsheet) di folder <code>vendor</code>.</li>
  </ul>
  <h6 class="mt-3">Teknologi yang dipakai</h6>
  <span class="badge-x">PHP</span><span class="badge-x">MySQL</span><span class="badge-x">phpMyAdmin</span><span class="badge-x">Bootstrap 5</span><span class="badge-x">Chart.js</span><span class="badge-x">Dompdf</span><span class="badge-x">PhpSpreadsheet</span><span class="badge-x">InfinityFree</span><span class="badge-x">GitHub</span>
</div>

<div class="text-center text-muted small pb-4">&copy; <?= date('Y') ?> <?= htmlspecialchars(COMPANY_NAME) ?> &middot; <a href="auth/login.php">Kembali ke Login</a></div>
</div></body></html>
