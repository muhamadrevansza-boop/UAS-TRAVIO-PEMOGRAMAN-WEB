<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="apple-touch-icon" sizes="76x76" href="dist/img/apple-icon.png">
    <link rel="icon" type="image/png" href="dist/img/logo.png">
    <title>Login | Travio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="dist/css/login.css">
</head>

<body class="login-page">


    <!-- Error Popup (outside card) -->
    <div class="error-popup" id="errorPopup">
        <div class="error-popup-inner">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span id="errorMessage">Username atau Password salah. Silakan coba lagi.</span>
            <button class="error-close" onclick="closeErrorPopup()"><i class="bi bi-x"></i></button>
        </div>
    </div>

    <!-- Success Popup (outside card) -->
    <div class="success-popup" id="successPopup">
        <div class="success-popup-inner">
            <i class="bi bi-check-circle-fill"></i>
            <span id="successMessage">Logout berhasil! Anda telah keluar dari akun Anda.</span>
            <button class="success-close" onclick="closeSuccessPopup()"><i class="bi bi-x"></i></button>
        </div>
    </div>

    <div class="login-card">
        <div class="glass-container">
            <div>
                <img src="dist/img/logo.png" alt="Travio Logo">
                <p>Login to explore the world with Travio</p>
            </div>

            <form action="proseslogin.php" method="post" class="loginForm" id="loginForm">
                <div class="input-box">
                    <i class="bi bi-person"></i>
                    <input type="text" id="username" name="username" placeholder="Username" required>
                    <small id="userError" style="color: red;"></small>
                </div>
                <div class="input-box">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                    <small id="passwordError" style="color: red;"></small>
                </div>
                <div class="checkbox-container">
                    <input type="checkbox" value="Y" id="remember" name="remember_me">
                    <label for="remember">Remember Me</label>
                </div>
                <button type="submit" onclick="shareData">Login</button>
            </form>

            <div class="register-link">
                <p>Don't have an account? <a href="register.php">Register</a></p>
            </div>

            <span class="note"></span>
        </div>
    </div>

    <script src="dist/js/login.js"></script>
    <script>
    window.addEventListener('DOMContentLoaded', function () {
        const params = new URLSearchParams(window.location.search);
        if (params.get('registered') === '1') {
            const popup = document.getElementById('successPopup');
            const msg   = document.getElementById('successMessage');
            if (popup && msg) {
                msg.textContent = 'Registrasi berhasil! Silakan login dengan akun baru Anda.';
                popup.style.display = 'block';
                setTimeout(() => { popup.style.display = 'none'; }, 5000);
            }
        }
    });
    </script>
</body>

</html>