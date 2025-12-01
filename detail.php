<?php
ob_start();
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Memanggil file koneksi database
include 'konek.php'; // DIASUMSIKAN $konek adalah objek PDO

// Cek apakah ID hasil kuis diberikan
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$hasil_id = (int)$_GET['id'];

// Ambil data hasil kuis menggunakan PDO Prepared Statements
$sql = "SELECT nama_siswa, skor, jawaban, tanggal FROM hasil_kuis WHERE id = ?";

try {
    $stmt = $konek->prepare($sql);
    
    // Eksekusi (Execute) Statement dengan parameter
    $stmt->execute([$hasil_id]);
    
    // Ambil (Fetch) data
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = null; 

} catch (PDOException $e) {
    // Penanganan error
    die("Kesalahan Database saat mengambil data: " . $e->getMessage());
}

if (!$data) {
    die("Data hasil kuis tidak ditemukan.");
}

$nama_siswa = htmlspecialchars($data['nama_siswa']);
$skor = (int)$data['skor'];
$jawaban_detail = json_decode($data['jawaban'], true);
$tanggal = date('d F Y, H:i:s', strtotime($data['tanggal']));

// Hardcode jumlah soal dan teks pertanyaan
$total_pertanyaan = 4;
$persentase = ($total_pertanyaan > 0) ? round(($skor / $total_pertanyaan) * 100) : 0;

$questions = [
    1 => [
        'text' => "Imam mazhab fikih yang dikenal sebagai seorang pedagang sutra, yang menolak tawaran jabatan hakim dari pemerintahan Bani Umayyah maupun Abbasiyah, serta membiayai seluruh kebutuhan hidupnya dari hasil usaha dagangannya, adalah...",
        'correct' => "Imam Abu Hanifah"
    ],
    2 => [
        'text' => "Imam Malik bin Anas al-Asbahi al-Madani lahir di Madinah pada tahun 93 H / 714 M. Beliau memiliki perbedaan dengan Imam Abu Hanifah dalam hal pembiayaan hidup, di mana biaya hidup Imam Malik ditanggung seluruhnya oleh...",
        'correct' => "Baitul Mal"
    ],
    3 => [
        'text' => "Pencetus mazhab fikih yang terkenal dengan karyanya, al-Muwattha’, yang menjadi kitab induk hadis dan fikih Madinah, adalah...",
        'correct' => "Imam Malik bin Anas"
    ],
    4 => [
        'text' => "Sikap-sikap sufistik yang harus diamalkan oleh peserta didik sebagai cerminan dari keteladanan empat imam mazhab (Imam Abu Hanifah, Imam Malik, Imam Syafi'i, dan Imam Ahmad bin Hanbal), adalah...",
        'correct' => "Takwa, wara, zuhud, sabar, dan ikhlash"
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Detail Jawaban — <?php echo $nama_siswa; ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body class="layout-dashboard">

<div class="particles" aria-hidden="true">
    <span></span><span></span><span></span><span></span><span></span>
    <span></span><span></span><span></span><span></span><span></span>
</div>

<main class="page-container">
    <div class="card card-dashboard"> 
        <header class="quiz-header">
            <h2>📝 Detail Hasil Kuis</h2>
            <p style="margin-top: 10px;">
                <span style="font-weight: 600; color: #0077b6;">Nama:</span> <?php echo $nama_siswa; ?> | 
                <span style="font-weight: 600; color: #0077b6;">Skor:</span> <?php echo $skor . '/' . $total_pertanyaan; ?> (<?php echo $persentase; ?>%) | 
                <span style="font-weight: 600; color: #0077b6;">Tanggal:</span> <?php echo $tanggal; ?>
            </p>
        </header>
        
        <hr style="margin-bottom: 30px; border: 0; border-top: 1px solid #eee;">

        <div class="detail-container">
            <?php 
            $nomor_soal = 1;
            foreach ($questions as $qId => $question):
                $jawaban_user = $jawaban_detail[$qId] ?? 'Tidak Dijawab';
                $jawaban_benar = $question['correct'];
                
                // Normalisasi jawaban pengguna
                $jawaban_user_normalized = strtoupper(trim((string)$jawaban_user));
                
                $jawaban_benar_normalized = strtoupper(trim((string)$jawaban_benar));

                // Bandingkan versi yang sudah dinormalisasi
                $is_answered = !empty($jawaban_user_normalized) && $jawaban_user_normalized !== 'TIDAK DIJAWAB';
                
                // Jawaban benar jika sudah dijawab DAN normalized value cocok.
                $is_correct = $is_answered && ($jawaban_user_normalized === $jawaban_benar_normalized);
                
                // Tentukan status tampilan
                $status_class = 'default';
                $status_text = 'TIDAK DIJAWAB';
                
                if ($is_answered) {
                    $status_class = $is_correct ? 'correct' : 'incorrect';
                    $status_text = $is_correct ? 'BENAR' : 'SALAH';
                }
            ?>
            <div class="detail-item <?php echo $status_class; ?>">
                <h4 style="margin-bottom: 5px;">Soal #<?php echo $nomor_soal++; ?></h4>
                <p class="question-text"><?php echo htmlspecialchars($question['text']); ?></p>
                <div class="answer-info">
                    <p>Jawaban Anda: <span class="user-answer"><?php echo htmlspecialchars($jawaban_user); ?></span></p>
                    <p>Jawaban Benar: <span class="correct-answer"><?php echo htmlspecialchars($jawaban_benar); ?></span></p>
                    <p class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="margin-top: 30px;">
            <a href="admin.php" class="btn-primary">⬅ Kembali ke Dashboard</a>
        </div>
    </div>
</main>

</body>
</html>
<?php
ob_end_flush();
?>