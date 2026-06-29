// document.getElementById('loginForm').addEventListener('submit', function(event) {
//     event.preventDefault();

//     const username = document.getElementById('username').value;
//     const password = document.getElementById('password').value;

//     if (username === "" && password === "") {
//         alert('Username and password cannot be empty!');
//         event.preventDefault();
//         return;
//     }

//     if (username !== "admin" || password !== "12345") {
//         alert('Invalid username or password!');
//         event.preventDefault();
//         return;
//     }

//     let username = document.getElementById('username').value;
//     let password = document.getElementById('password').value;

//     let username = document.getElementById('userError');
//     let password = document.getElementById('passwordError');

//     userError.innerText = '';
//     passwordError.innerText = '';

//     let valid = true;
//     if (username === "") {
//         userError.innerText = 'Username cannot be empty!';
//         valid = false;
//     }       
//     if (password === "") {
//         passwordError.innerText = 'Password cannot be empty!';
//         valid = false;
//     }
//     if (!valid) {  
//         event.preventDefault();
//     }

//     if (username === "") {
//         userError.innerText = 'Username cannot be empty!';
//         document.getElementById('username').style.border = '1px solid red';
//     }
// });
document.getElementById('loginForm').addEventListener('submit', async function (event) {
    event.preventDefault();

    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const remember = document.getElementById('remember').checked ? 'Y' : '';

    // Clear inline errors
    document.getElementById('userError').innerText = '';
    document.getElementById('passwordError').innerText = '';

    // Basic client-side validation
    let valid = true;
    if (username === '') {
        document.getElementById('userError').innerText = 'Username tidak boleh kosong!';
        valid = false;
    }
    if (password === '') {
        document.getElementById('passwordError').innerText = 'Password tidak boleh kosong!';
        valid = false;
    }
    if (!valid) return;

    const formData = new FormData();
    formData.append('username', username);
    formData.append('password', password);
    formData.append('remember_me', remember);

    try {
        const response = await fetch('proseslogin.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.status === 'success') {
            window.location.href = data.redirect;
        } else {
            showErrorPopup(data.message || 'Username atau Password salah. Silakan coba lagi.');
        }
    } catch (err) {
        showErrorPopup('Terjadi kesalahan. Silakan coba lagi.');
    }
});

function showErrorPopup(message) {
    const popup = document.getElementById('errorPopup');
    document.getElementById('errorMessage').innerText = message;
    popup.classList.add('show');

    clearTimeout(popup._hideTimer);
    popup._hideTimer = setTimeout(() => {
        closeErrorPopup();
    }, 4000);
}

function showSuccessPopup(message) {
    const popup = document.getElementById('successPopup');
    document.getElementById('successMessage').innerText = message;
    popup.classList.add('show');

    clearTimeout(popup._hideTimer);
    popup._hideTimer = setTimeout(() => {
        closeSuccessPopup();
    }, 4000);
}

function closeErrorPopup() {
    const popup = document.getElementById('errorPopup');
    popup.classList.remove('show');
}

function closeSuccessPopup() {
    const popup = document.getElementById('successPopup');
    popup.classList.remove('show');
}

// Handle logout success parameter
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('logout') === 'success') {
        showSuccessPopup('Logout berhasil! Anda telah keluar dari akun Anda.');
        // Remove the parameter from URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});