<?php
ob_start();

session_start();
include "konek.php"; 

$target_url = ''; 

if(isset($_POST['submit']) && $_POST["submit"] == "SUBMIT") {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $kode = 'tiga babi kecil';

    if(empty($nama)) {
        // --- LOGIKA GAGAL: NAMA KOSONG ---
        $target_url = 'index.php?error=empty'; 
        
        // KIRIM RESPONS JSON GAGAL
        header('Content-Type: application/json');
        echo json_encode(['redirect' => $target_url]);
        exit; // PENTING: Hentikan eksekusi di sini jika GAGAL.

    } elseif($nama === $kode) {
        // --- LOGIKA SUKSES: ADMIN ---
        $_SESSION['role'] = 'admin';
        $target_url = 'admin.php'; 
        
    } else {
        // --- LOGIKA SUKSES: SISWA ---
        $_SESSION['role'] = 'siswa';
        $_SESSION['nama_siswa'] = $nama;
        $target_url = 'quiz.php';
    }

    // KIRIM RESPONS JSON UNTUK SEMUA ALUR KEBERHASILAN (Hanya dieksekusi jika login sukses)
    header('Content-Type: application/json');
    echo json_encode(['redirect' => $target_url]);
    exit; 

} else {
    // Jika tidak ada submit, kirim respons redirect JSON ke index
    header('Content-Type: application/json');
    echo json_encode(['redirect' => 'index.php']);
    exit;
}
?>