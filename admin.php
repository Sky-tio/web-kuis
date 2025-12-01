<?php
// Mulai output buffering dan sesi
ob_start();
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

include 'konek.php';

// Mendapatkan data hasil kuis (Menggunakan PDO)
$sql = "SELECT id, nama_siswa, skor, tanggal FROM hasil_kuis ORDER BY tanggal DESC";

try {
    $result = $konek->query($sql);
} catch (PDOException $e) {
    die("Query Gagal: " . $e->getMessage());
}

// Menghitung total pertanyaan (Hardcode sesuai quiz.php)
$total_pertanyaan = 4; 

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Admin Dashboard — Hasil Kuis</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="layout-dashboard">

<div class="particles" aria-hidden="true">
    <span></span><span></span><span></span><span></span><span></span>
    <span></span><span></span><span></span><span></span><span></span>
</div>

<main class="content-container">
    <div class="card">
        <h1>Dashboard Admin</h1>
        <p>Ringkasan Hasil Kuis Siswa</p>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Skor</th>
                        <th>Persentase</th>
                        <th>Tanggal Pengerjaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)): 
                        // Hitung persentase skor
                        $persentase = ($total_pertanyaan > 0) ? round(($row['skor'] / $total_pertanyaan) * 100) : 0;
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                        <td><?php echo $row['skor'] . '/' . $total_pertanyaan; ?></td>
                        <td>
                            <span style="font-weight: 600; color: <?php echo $persentase >= 75 ? '#0077b6' : '#f44336'; ?>;">
                                <?php echo $persentase; ?>%
                            </span>
                        </td>
                        <td><?php echo date('d M Y H:i:s', strtotime($row['tanggal'])); ?></td>
                        <td>
                            <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn-small btn-success">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; 
                    $result = null; // Menutup kursor/statement PDO
                    ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 30px;">
            <a href="logout.php" class="btn-ghost btn-small">⬅ Logout</a>
        </div>
    </div>
</main>

</body>
</html>
<?php
// Hentikan output buffering dan kirimkan output
ob_end_flush();
?>