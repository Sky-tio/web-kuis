<?php
ob_start();
session_start();

// Cek apakah pengguna sudah login dan memiliki peran 'siswa'.
if (isset($_SESSION['role']) && $_SESSION['role'] === 'siswa') {
    // Pengguna sudah login sebagai siswa, alihkan ke halaman kuis
    header("Location: quiz.php"); 
    exit;
} elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    // Pengguna sudah login sebagai admin, alihkan ke halaman admin
    header("Location: admin.php");
    exit;
} 
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk Kuis — Suri Teladan Empat Mazhab</title>
<link rel="stylesheet" href="style.css">
<script>
function onStart(e) {
    e.preventDefault(); 
    // Ambil elemen yang diperlukan
    const namaInput = document.querySelector('input[name="nama"]');
    const nama = namaInput.value.trim();
    if (!nama) {
            namaInput.focus();
            return; 
    }

    const loginPage = document.getElementById("loginPage"); // Kontainer utama form
    const overlay = document.getElementById("transitionOverlay");
    const submitBtn = document.querySelector('.btn-primary');
    
    // Sembunyikan form login utama (mencegah flash saat redirect)
    loginPage.style.opacity = '0';
    loginPage.style.pointerEvents = 'none'; // Menonaktifkan interaksi
    
    submitBtn.disabled = true;

    // Tampilkan overlay transisi (fade in)
    overlay.classList.add("active");
    document.querySelector('.particles').classList.add("hidden-on-transition"); 
    
    const loadingDurationMs = 1500;
    const formData = new FormData(e.target);
    // 1. PROMISE UNTUK TIMER MINIMAL (1.5 detik)
    const timerPromise = new Promise(resolve => {
            setTimeout(resolve, loadingDurationMs);
    });

    // 2. PROMISE UNTUK PROSES SERVER (FETCH)
    const serverPromise = fetch(e.target.action, {
            method: 'POST',
            body: formData
    })
    .then(response => {
            if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json(); 
    });

    // 3. TUNGGU KEDUA PROMISE SELESAI
    Promise.all([timerPromise, serverPromise])
    .then(([_, data]) => {// Animasi loading selesai (1.5 detik tercapai)
        // a. Mulai fade-out loading screen
        overlay.classList.remove("active");
        
        // b. Tunggu sebentar untuk transisi opacity (400ms) sebelum redirect
        setTimeout(() => {
            if (data && data.redirect) {
                    window.location.href = data.redirect;
            } else {
                    throw new Error('Server response missing redirect URL.');
            }
        }, 400); 
    })
    .catch(error => {
        console.error('Proses Login Gagal:', error);
        alert('Terjadi kesalahan saat memulai kuis. Silakan coba lagi.');
        
        // Hentikan loading dan kembalikan tombol & form
        overlay.classList.remove("active");
        document.querySelector('.particles').classList.remove("hidden-on-transition"); 
        submitBtn.disabled = false;
        
        // Tampilkan kembali form login
        loginPage.style.opacity = '1'; 
        loginPage.style.pointerEvents = 'auto';
    });
}
</script>
</head>

<body class="login-page">

<div class="particles" aria-hidden="true">
    <span></span><span></span><span></span><span></span><span></span>
    <span></span><span></span><span></span><span></span><span></span>
</div>

<main id="loginPage" class="page-center">
    <div class="card card-login">
        <h1 class="brand">Suri Teladan — Empat Mazhab</h1>
        <p class="lead">Masukkan nama untuk memulai kuis.</p>

        <form id="loginForm" action="proses-login.php" method="POST" onsubmit="onStart(event)">
            
            <div class="input-group">
                <label>Nama / Kode Khusus</label>
                <input name="nama" placeholder="Ketik nama disini..." required autocomplete="off">
            </div>
            
            <button class="btn-login btn-primary" type="submit">Mulai Kuis</button>
            <input type="hidden" name="submit" value="SUBMIT">
        </form>

    </div>
</main>

<div id="transitionOverlay" class="overlay">
        <div class="transition-text">Memulai Kuis...</div>
        <div class="loader"></div>
</div>

</body>
</html>
