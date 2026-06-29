<?php
session_start();
header('Content-Type: application/json');

require_once 'koneksi.php';

$user   = trim($_POST['username']   ?? '');
$pass   = $_POST['password']   ?? '';
$ingat  = $_POST['remember_me'] ?? '';

if ($user === '' || $pass === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Username dan password diperlukan.']);
    exit;
}

$user_esc = mysqli_real_escape_string($conn, $user);
$query = "SELECT * FROM users WHERE username = '$user_esc' LIMIT 1";
$res = mysqli_query($conn, $query);

if ($res && mysqli_num_rows($res) === 1) {
    $row = mysqli_fetch_assoc($res);
    $dbpass = $row['password'];

    $ok = false;
    if (password_verify($pass, $dbpass)) {
        $ok = true;
    } elseif ($pass === $dbpass) {
        // fallback for plaintext passwords in existing dump
        $ok = true;
    }

    if ($ok) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
        $_SESSION['role'] = $row['role'];

        if ($ingat === 'Y') {
            setcookie('username', $row['username'], time() + 86400 * 30, "/");
            setcookie('remember', '1', time() + 86400 * 30, "/");
        }

        $redirect = ($row['role'] === 'admin') ? 'pages/dashboard.php' : 'index.php';
        echo json_encode(['status' => 'success', 'redirect' => $redirect]);
        exit;
    }
}

http_response_code(401);
echo json_encode(['status' => 'error', 'message' => 'Username atau Password salah. Silakan coba lagi.']);
?>
