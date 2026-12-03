<?php
// FILE DEMO SEMENTARA — upload untuk rekam video, lalu HAPUS dari hosting setelah selesai.
// Alasan: file ini membuka koneksi database secara langsung dan memakai query tanpa pelindung di bagian 1.

$host = "sql208.infinityfree.com";
$dbname = "if0_43567385_sikbd_db";
$username = "if0_43567385";
$password = "elrico2815"; // ganti setelah kamu reset password di panel InfinityFree

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit("Koneksi database gagal.");
}

// Payload uji coba. Hanya untuk website SENDIRI.
$input = "' OR '1'='1";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Uji SQL Injection - SIKBD</title>
<style>
body{font-family:Arial,sans-serif;background:#f1f5fa;padding:24px;color:#1c2b3f}
.box{background:#fff;border-radius:10px;padding:20px;margin-bottom:18px;box-shadow:0 2px 8px rgba(0,0,0,.06)}
.aman{border-left:5px solid #2e9e5b}.rentan{border-left:5px solid #d9534f}
code,pre{background:#f3f3f3;padding:2px 6px;border-radius:4px}
.hasil{font-weight:bold}
</style>
</head>
<body>
<h2>Uji Coba SQL Injection - SIKBD</h2>
<p>Payload yang dicoba: <code><?= htmlspecialchars($input) ?></code> dimasukkan ke kolom username.</p>

<div class="box rentan">
<h3>1. Simulasi cara RENTAN (string digabung langsung, BUKAN cara SIKBD)</h3>
<?php
try {
    $sql = "SELECT * FROM users WHERE username = '$input'";
    echo "<pre>" . htmlspecialchars($sql) . "</pre>";
    $rows = $pdo->query($sql)->fetchAll();
    $jumlah = count($rows);
    echo "<p class='hasil'>Jumlah baris cocok: $jumlah</p>";
    if ($jumlah > 0) {
        echo "<p style='color:#d9534f'>Rentan — berhasil mengambil data user tanpa username/password yang benar.</p>";
        foreach ($rows as $r) echo "<p>- " . htmlspecialchars($r['username'] ?? '') . "</p>";
    } else {
        echo "<p>Tidak ada data yang cocok.</p>";
    }
} catch (Exception $e) {
    echo "<p>Query gagal/error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
</div>

<div class="box aman">
<h3>2. Cara AMAN — prepared statement (seperti yang dipakai di SIKBD)</h3>
<?php
$sql = "SELECT * FROM users WHERE username = ?";
echo "<pre>" . htmlspecialchars($sql) . "</pre>";
$stmt = $pdo->prepare($sql);
$stmt->execute([$input]);
$rows = $stmt->fetchAll();
$jumlah = count($rows);
echo "<p class='hasil'>Jumlah baris cocok: $jumlah</p>";
if ($jumlah === 0) {
    echo "<p style='color:#2e9e5b'>Aman — input diperlakukan sebagai teks biasa, bukan perintah SQL.</p>";
} else {
    echo "<p style='color:#d9534f'>Perlu diperiksa — seharusnya 0.</p>";
}
?>
</div>

<p><i>Catatan: hapus file ini dari hosting setelah selesai merekam, karena berisi kredensial koneksi database.</i></p>
</body>
</html>