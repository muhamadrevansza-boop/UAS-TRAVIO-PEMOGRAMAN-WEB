<?php
session_start();
// Jika sudah login redirect ke dashboard sesuai role
if (isset($_SESSION['username'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'pages/dashboard.php' : 'pages/user_dashboard.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="dist/img/logo.png">
    <title>Register | Travio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="dist/css/login.css">
    <!-- Using shared login.css for consistent login/register styling -->
    <style>
        /* Override only for register page: remove blue focus/hover on password fields */
        .login-card .input-box input[type="password"] {
            background: #ffffff !important;
            border: 1.5px solid #dfe5eb !important;
            box-shadow: none !important;
        }
        .login-card .input-box input[type="password"]:focus,
        .login-card .input-box input[type="password"]:active {
            outline: none !important;
            border-color: #bfcad2 !important;
            box-shadow: none !important;
        }
        .login-card .input-box .toggle-password {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }
        .login-card .input-box .toggle-password:hover {
            color: #7f8c8d !important;
        }
        .login-card .input-box .toggle-password:focus {
            outline: none !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body class="login-page">

<!-- Error Popup -->
<div class="error-popup" id="errorPopup">
    <div class="error-popup-inner">
        <i class="bi bi-exclamation-circle-fill"></i>
        <span id="errorMessage">Terjadi kesalahan.</span>
        <button class="error-close" onclick="document.getElementById('errorPopup').style.display='none'">
            <i class="bi bi-x"></i>
        </button>
    </div>
</div>

<!-- Success Popup -->
<div class="success-popup" id="successPopup">
    <div class="success-popup-inner">
        <i class="bi bi-check-circle-fill"></i>
        <span id="successMessage">Registrasi berhasil!</span>
        <button class="success-close" onclick="document.getElementById('successPopup').style.display='none'">
            <i class="bi bi-x"></i>
        </button>
    </div>
</div>

<div class="login-card">
    <div class="glass-container">
        <div>
            <img src="dist/img/logo.png" alt="Travio Logo">
            <p>Buat akun baru untuk mulai menjelajah</p>
        </div>

        <form id="registerForm" novalidate>
            <!-- Nama Lengkap -->
            <div class="input-box">
                <i class="bi bi-person-badge field-icon"></i>
                <input type="text" id="nama_lengkap" placeholder="Nama Lengkap" autocomplete="name">
                <small class="field-error" id="err_nama"></small>
            </div>
            <!-- Username -->
            <div class="input-box">
                <i class="bi bi-person field-icon"></i>
                <input type="text" id="username" placeholder="Username" autocomplete="username">
                <small class="field-error" id="err_username"></small>
            </div>
            <!-- Email -->
            <div class="input-box">
                <i class="bi bi-envelope field-icon"></i>
                <input type="email" id="email" placeholder="Email" autocomplete="email">
                <small class="field-error" id="err_email"></small>
            </div>
            <!-- Password -->
            <div class="input-box">
                <i class="bi bi-lock field-icon"></i>
                <input type="password" id="password" placeholder="Password" autocomplete="new-password">
                <small class="field-error" id="err_password"></small>
            </div>
            <!-- Konfirmasi Password -->
            <div class="input-box">
                <i class="bi bi-lock-fill field-icon"></i>
                <input type="password" id="confirm_password" placeholder="Konfirmasi Password" autocomplete="new-password">
                <small class="field-error" id="err_confirm"></small>
            </div>

            <button type="submit" id="btnRegister">Daftar Sekarang</button>
        </form>

        <div class="register-link">
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </div>
        <span class="note"></span>
    </div>
</div>

<script>
function clearErrors() {
    document.querySelectorAll('.field-error').forEach(el => el.textContent = '');
}
function setFieldError(id, msg) {
    const el = document.getElementById('err_' + id);
    if (el) el.textContent = msg;
}
function showPopup(type, msg) {
    const popup = document.getElementById(type + 'Popup');
    document.getElementById(type + 'Message').textContent = msg;
    popup.style.display = 'block';
    if (type === 'error') setTimeout(() => popup.style.display = 'none', 4000);
}

document.getElementById('registerForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    clearErrors();

    const nama    = document.getElementById('nama_lengkap').value.trim();
    const uname   = document.getElementById('username').value.trim();
    const email   = document.getElementById('email').value.trim();
    const pass    = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;

    // Validasi client-side
    let ok = true;
    if (nama.length < 3)   { setFieldError('nama',    'Nama minimal 3 karakter.');       ok = false; }
    if (uname.length < 4)  { setFieldError('username','Username minimal 4 karakter.');    ok = false; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                             setFieldError('email',   'Format email tidak valid.');        ok = false; }
    if (pass.length < 6)   { setFieldError('password','Password minimal 6 karakter.');   ok = false; }
    if (pass !== confirm)  { setFieldError('confirm', 'Konfirmasi password tidak cocok.'); ok = false; }
    if (!ok) return;

    const btn = document.getElementById('btnRegister');
    btn.disabled = true;
    btn.textContent = 'Memproses...';

    const fd = new FormData();
    fd.append('nama_lengkap',     nama);
    fd.append('username',         uname);
    fd.append('email',            email);
    fd.append('password',         pass);
    fd.append('confirm_password', confirm);

    try {
        const res  = await fetch('scripts/proses_register.php', { method: 'POST', body: fd });
        const data = await res.json();

        if (data.status === 'success') {
            showPopup('success', 'Registrasi berhasil! Mengalihkan ke halaman login...');
            setTimeout(() => window.location.href = 'login.php?registered=1', 2000);
        } else {
            if (data.field) setFieldError(data.field, data.message);
            else showPopup('error', data.message || 'Registrasi gagal. Coba lagi.');
            btn.disabled    = false;
            btn.textContent = 'Daftar Sekarang';
        }
    } catch (err) {
        showPopup('error', 'Terjadi kesalahan jaringan. Silakan coba lagi.');
        btn.disabled    = false;
        btn.textContent = 'Daftar Sekarang';
    }
});
</script>
</body>
</html>
