<?php
/**
 * migrate_hashes.php
 * Script satu kali untuk migrasi password plaintext → bcrypt.
 *
 * PERINGATAN: Script ini hanya boleh dijalankan sekali saat setup awal.
 * Setelah semua password termigrasi, HAPUS file ini dari server.
 *
 * Akses hanya untuk admin yang sudah login.
 */
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

// Konfirmasi eksplisit via GET parameter untuk mencegah eksekusi tidak sengaja
if (!isset($_GET['confirm']) || $_GET['confirm'] !== 'yes') {
    echo '<div style="font-family:monospace;padding:20px;background:#fff3cd;border:1px solid #ffc107;border-radius:8px;max-width:600px;margin:40px auto">';
    echo '<h3>⚠️ migrate_hashes.php</h3>';
    echo '<p>Script ini akan migrasi password plaintext ke bcrypt.</p>';
    echo '<p><strong>Hanya jalankan sekali.</strong> Setelah selesai, hapus file ini dari server.</p>';
    echo '<p><a href="?confirm=yes" style="color:red;font-weight:bold">Klik di sini untuk menjalankan migrasi</a></p>';
    echo '<p><a href="../pages/dashboard.php">← Kembali ke Dashboard</a></p>';
    echo '</div>';
    exit;
}

// Jalankan migrasi
$result = mysqli_query($conn, "SELECT id, username, password FROM users");
$migrated = 0;
$skipped  = 0;

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Lewati yang sudah bcrypt
        if (password_get_info($row['password'])['algo'] !== null && password_get_info($row['password'])['algo'] !== 0) {
            $skipped++;
            continue;
        }
        // Hash password plaintext
        $hashed = password_hash($row['password'], PASSWORD_BCRYPT);
        $h_esc  = mysqli_real_escape_string($conn, $hashed);
        mysqli_query($conn, "UPDATE users SET password = '$h_esc' WHERE id = {$row['id']}");
        $migrated++;
    }
}

echo '<div style="font-family:monospace;padding:20px;background:#d4edda;border:1px solid #28a745;border-radius:8px;max-width:600px;margin:40px auto">';
echo "<h3>✅ Migrasi Selesai</h3>";
echo "<p>Dimigrasi: <strong>$migrated</strong> akun</p>";
echo "<p>Dilewati (sudah bcrypt): <strong>$skipped</strong> akun</p>";
echo '<p style="color:red;font-weight:bold">⚠️ Segera hapus file ini dari server!</p>';
echo '<p><a href="../pages/dashboard.php">← Kembali ke Dashboard</a></p>';
echo '</div>';
