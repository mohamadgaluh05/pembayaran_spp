<?php
/**
 * INSTALLATION SCRIPT - SISTEM SPP
 * File ini akan otomatis membuat semua tabel yang diperlukan
 * Akses: http://localhost/sistem_spp/install.php
 * 
 * Setelah berhasil, HAPUS file ini untuk keamanan!
 */

// ===== KONFIGURASI DATABASE =====
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_spp';

// Koneksi ke MySQL
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($mysqli->connect_error) {
    die("❌ Koneksi database gagal: " . $mysqli->connect_error);
}

// Set charset
$mysqli->set_charset("utf8mb4");

echo "<h1>🔧 Installation Sistem SPP</h1>";
echo "<hr>";

// ===== QUERY CREATE TABLES =====
$queries = [
    // Tabel Admin
    "CREATE TABLE IF NOT EXISTS `admin` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `username` varchar(100) NOT NULL UNIQUE,
      `password` varchar(255) NOT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Tabel Kelas
    "CREATE TABLE IF NOT EXISTS `kelas` (
      `id_kelas` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
      `nama_kelas` varchar(50) NOT NULL,
      `tingkat` int(2) NOT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Tabel Siswa (jika belum ada)
    "CREATE TABLE IF NOT EXISTS `siswa` (
      `nisn` varchar(20) NOT NULL PRIMARY KEY,
      `nama` varchar(100) NOT NULL,
      `kelas` varchar(50),
      `password` varchar(255) NOT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // Tabel Pembayaran (jika belum ada)
    "CREATE TABLE IF NOT EXISTS `pembayaran` (
      `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
      `nisn` varchar(20) NOT NULL,
      `order_id` varchar(100) DEFAULT NULL,
      `bulan_dibayar` varchar(20) DEFAULT NULL,
      `tahun_dibayar` year DEFAULT NULL,
      `jumlah_bayar` int(11) DEFAULT NULL,
      `metode_pembayaran` varchar(50) DEFAULT NULL,
      `bukti` varchar(255) DEFAULT NULL,
      `transaction_status` varchar(50) DEFAULT NULL,
      `qr_string` text DEFAULT NULL,
      `status` varchar(50),
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (`nisn`) REFERENCES `siswa` (`nisn`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
];

// ===== INSERT DATA =====
$insert_queries = [
    // Insert Admin (jika belum ada)
    "INSERT IGNORE INTO `admin` (`username`, `password`) VALUES ('admin', '21232f297a57a5a743894a0e4a801fc3')",
    
    // Insert Kelas (jika belum ada)
    "INSERT IGNORE INTO `kelas` (`nama_kelas`, `tingkat`) VALUES 
    ('X-A', 10),
    ('X-B', 10),
    ('X-C', 10),
    ('XI-IPA', 11),
    ('XI-IPS', 11),
    ('XII-IPA', 12),
    ('XII-IPS', 12)"
];

// ===== JALANKAN CREATE TABLES =====
echo "<h2>📊 Membuat Tabel...</h2>";
$table_count = 0;
foreach ($queries as $query) {
    if ($mysqli->query($query)) {
        $table_count++;
        echo "✅ Tabel berhasil dibuat<br>";
    } else {
        echo "⚠️ " . $mysqli->error . "<br>";
    }
}

// ===== JALANKAN INSERT DATA =====
echo "<h2>📝 Menampilkan Data...</h2>";
foreach ($insert_queries as $query) {
    if ($mysqli->query($query)) {
        echo "✅ Data berhasil ditambahkan<br>";
    } else {
        echo "⚠️ " . $mysqli->error . "<br>";
    }
}

// ===== INFO HASIL =====
echo "<hr>";
echo "<h2>✅ SETUP BERHASIL!</h2>";
echo "<p><strong>Total tabel dibuat: " . $table_count . "</strong></p>";

echo "<h3>🔑 Kredensial Login</h3>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Field</th><th>Value</th></tr>";
echo "<tr><td>Username</td><td><strong>admin</strong></td></tr>";
echo "<tr><td>Password</td><td><strong>admin</strong></td></tr>";
echo "</table>";

echo "<h3>📚 Data Kelas yang Sudah Dibuat</h3>";
echo "<ul>";
$result = $mysqli->query("SELECT * FROM kelas");
while ($row = $result->fetch_assoc()) {
    echo "<li>" . $row['nama_kelas'] . " - Tingkat " . $row['tingkat'] . "</li>";
}
echo "</ul>";

echo "<hr>";
echo "<h3>⚠️ IMPORTANT!</h3>";
echo "<p style='color: red; font-weight: bold;'>Untuk keamanan, HAPUS file ini setelah setup selesai!</p>";
echo "<p>File: <code>install.php</code></p>";

echo "<h3>🚀 LANGKAH SELANJUTNYA</h3>";
echo "<ol>";
echo "<li>Buka: <a href='http://localhost/sistem_spp/' target='_blank'>http://localhost/sistem_spp/</a></li>";
echo "<li>Login dengan Username: <strong>admin</strong>, Password: <strong>admin</strong></li>";
echo "<li>Setelah setup berhasil, <strong>HAPUS file install.php</strong> untuk keamanan</li>";
echo "</ol>";

// Tutup koneksi
$mysqli->close();
?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background: #f5f5f5;
}
h1, h2, h3 {
    color: #333;
}
table {
    background: white;
    border-collapse: collapse;
}
table, th, td {
    border: 1px solid #ddd;
}
th {
    background: #667eea;
    color: white;
}
a {
    color: #667eea;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
