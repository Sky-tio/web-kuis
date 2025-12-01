<?php
// MULAI OUTPUT BUFFERING
ob_start();

session_start();
include "konek.php"; 

// BERSIHKAN OUTPUT BUFFER SEBELUM MENGIRIM HEADER
ob_end_clean();

// Selalu set header JSON setelah buffer dibersihkan
header('Content-Type: application/json');

// --- OTENTIKASI DAN METODE REQUEST ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa' || !isset($_SESSION['nama_siswa'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Silakan login kembali.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan.']);
    exit;
}

// --- PENGAMBILAN DAN VALIDASI DATA INPUT ---

$data = json_decode(file_get_contents("php://input"), true);

if ($data === null || !is_array($data) || 
    !isset($data['userAnswers']) || !is_array($data['userAnswers'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Format data input tidak valid.']);
    exit;
}

// Ambil jawaban dari database
$correct_answers = [
    1 => 'Imam Abu Hanifah', // ID_Pertanyaan => Jawaban_Benar
    2 => 'Baitul Mal',
    3 => 'Imam Malik bin Anas',
    4 => 'Takwa, wara, zuhud, sabar, dan ikhlash'
];

// --- LOGIKA PENILAIAN ---
$score = 0;
$total_questions = count($correct_answers);

foreach ($data['userAnswers'] as $question_id => $user_answer) {
    if (isset($correct_answers[$question_id]) && $correct_answers[$question_id] === $user_answer) {
        $score++;
    }
}

// --- PENYIMPANAN DATA ---

$nama_siswa = $_SESSION['nama_siswa'];
$jawaban_json = json_encode($data['userAnswers']); // Simpan jawaban dalam format JSON
$final_score = $score; // Skor akhir yang sudah dihitung

// CHECK: Cek apakah nama siswa sudah ada
$check_sql = "SELECT id, skor FROM hasil_kuis WHERE nama_siswa = ?";

if (!($stmt = $konek->prepare($check_sql))) {
    http_response_code(500);
    // Menggunakan PDO::errorInfo()
    error_log("Check Prepare failed: " . json_encode($konek->errorInfo())); 
    echo json_encode(['success' => false, 'message' => 'Kesalahan sistem saat menyiapkan pengecekan data.']);
    exit;
}

try {
    if (!$stmt->execute([$nama_siswa])) {
        http_response_code(500);
        error_log("Check Execute failed: " . json_encode($stmt->errorInfo()));
        echo json_encode(['success' => false, 'message' => 'Gagal mengecek hasil kuis di database.']);
        $stmt = null; 
        exit;
    }
} catch (PDOException $e) {
    http_response_code(500);
    error_log("Check Execute PDOException: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Gagal mengecek hasil kuis di database (PDO Error).']);
    $stmt = null; 
    exit;
}


$existing_result = $stmt->fetch(PDO::FETCH_ASSOC); 
$stmt = null; // Tutup statement


if ($existing_result) {
    // UPDATE: Perbarui data yang sudah ada
    $update_sql = "UPDATE hasil_kuis SET jawaban = ?, skor = ?, tanggal = NOW() WHERE nama_siswa = ?";
    
    if (!($update_stmt = $konek->prepare($update_sql))) {
        http_response_code(500);
        error_log("Update Prepare failed: " . json_encode($konek->errorInfo()));
        echo json_encode(['success' => false, 'message' => 'Kesalahan sistem saat menyiapkan pembaruan data.']);
        exit;
    }

    try {
        // Menggunakan execute array
        if ($update_stmt->execute([$jawaban_json, $final_score, $nama_siswa])) {
            echo json_encode(['success' => true, 'message' => 'Hasil kuis berhasil diperbarui.', 'score' => $final_score]);
        } else {
            http_response_code(500);
            // Menggunakan PDOStatement::errorInfo()
            error_log("Update Execute failed: " . json_encode($update_stmt->errorInfo()));
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui hasil kuis di database.']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Update Execute PDOException: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui hasil kuis di database (PDO Error).']);
    }
    
    $update_stmt = null; // Tutup statement (PDO)
    
} else {
    // INSERT: Masukkan data baru
    $insert_sql = "INSERT INTO hasil_kuis (nama_siswa, jawaban, skor) VALUES (?, ?, ?)";
    
    if (!($insert_stmt = $konek->prepare($insert_sql))) {
        http_response_code(500);
        error_log("Insert Prepare failed: " . json_encode($konek->errorInfo()));
        echo json_encode(['success' => false, 'message' => 'Kesalahan sistem saat menyiapkan penyimpanan data baru.']);
        exit;
    }

    try {
        // Menggunakan execute array
        if ($insert_stmt->execute([$nama_siswa, $jawaban_json, $final_score])) {
            echo json_encode(['success' => true, 'message' => 'Hasil kuis berhasil disimpan.', 'score' => $final_score]);
        } else {
            http_response_code(500);
            error_log("Insert Execute failed: " . json_encode($insert_stmt->errorInfo()));
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan hasil kuis di database.']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        error_log("Insert Execute PDOException: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan hasil kuis di database (PDO Error).']);
    }

    $insert_stmt = null;
}
?>