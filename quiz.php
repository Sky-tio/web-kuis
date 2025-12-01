<?php
ob_start();
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: index.php");
    exit;
}
$nama = htmlspecialchars($_SESSION['nama_siswa']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Kuis — Suri Teladan Empat Mazhab</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="particles" aria-hidden="true">
    <span></span><span></span><span></span><span></span><span></span>
    <span></span><span></span><span></span><span></span><span></span>
</div>

<main class="page-center">
    <div class="card-quiz" id="quizCard">
        <div class="top-actions" id="topActions">
            <button id="logoutBtn" class="btn btn-ghost btn-small">⬅ Logout</button>
        </div>

        <header class="quiz-header">
            <div>
                <h2>Halo, <?php echo $nama; ?></h2>
            </div>
            <div class="progress" aria-hidden="true">
                <div class="progress-fill" id="progressFill" style="width:0%"></div>
            </div>
        </header>

        <section id="contentArea">
            <article class="materi" id="materi">
                    <h3>Kuis — Suri Teladan Empat Imam</h3>
                    <div class="center">
                            <button id="startQuizBtn" class="btn btn-primary">Mulai Kuis</button>
                    </div>
            </article>
                
            <article id="quizArea" class="hidden">
                    <div id="questionCard" class="question-card">
                            <h3 id="qText">Pertanyaan</h3>
                            <div id="options" class="options"></div>
                    </div>
                    <div class="quiz-actions">
                            <button id="prevBtn" class="btn btn-ghost">Sebelumnya</button>
                            <button id="nextBtn" class="btn btn-primary">Selanjutnya</button>
                    </div>
            </article>
        </section>
    </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // === DEFINISI ELEMEN DOM ===
    const materiArea = document.getElementById('materi');
    const quizArea = document.getElementById('quizArea');
    const startQuizBtn = document.getElementById('startQuizBtn');
    
    // Elemen Kuis
    const qText = document.getElementById('qText');
    const optionsContainer = document.getElementById('options');
    const progressFill = document.getElementById('progressFill');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    // Elemen Aksi Atas
    const logoutBtn = document.getElementById('logoutBtn');
    const topActions = document.getElementById('topActions'); 

    // === DATA KUIS ===
    const questions = [
        {
            id: 1,
            text: "Imam mazhab fikih yang dikenal sebagai seorang pedagang sutra, yang menolak tawaran jabatan hakim dari pemerintahan Bani Umayyah maupun Abbasiyah, serta membiayai seluruh kebutuhan hidupnya dari hasil usaha dagangannya, adalah...",
            options: ["Imam Ahmad bin Hanbal", "Imam Malik", "Imam Abu Hanifah", "Imam Syafi'i"],
            answer: "Imam Abu Hanifah"
        },
        {
            id: 2,
            text: "Imam Malik bin Anas al-Asbahi al-Madani lahir di Madinah pada tahun 93 H / 714 M. Beliau memiliki perbedaan dengan Imam Abu Hanifah dalam hal pembiayaan hidup, di mana biaya hidup Imam Malik ditanggung seluruhnya oleh...",
            options: ["Hasil usaha perdagangan pribadi", "Keluarga dekat dan sanak saudara", "Baitul Mal", "Pemberian dari murid-muridnya"],
            answer: "Baitul Mal"
        },
        {
            id: 3,
            text: "Pencetus mazhab fikih yang terkenal dengan karyanya, al-Muwattha’, yang menjadi kitab induk hadis dan fikih Madinah, adalah...",
            options: ["Imam Abu Hanifah", "Imam Malik bin Anas", "Imam Syafi'i", "Imam Ahmad bin Hanbal"],
            answer: "Imam Malik bin Anas"
        },
        {
            id: 4,
            text: "Sikap-sikap sufistik yang harus diamalkan oleh peserta didik sebagai cerminan dari keteladanan empat imam mazhab (Imam Abu Hanifah, Imam Malik, Imam Syafi'i, dan Imam Ahmad bin Hanbal), adalah...",
            options: ["Tasāmuh, musāwah, tawasuth, dan ukhuwwah", "Al-`Afuww, al-Razzaq, al-Malik, dan al-Hakim", "Jujur, tanggung jawab, dan santun", "Takwa, wara, zuhud, sabar, dan ikhlash"],
            answer: "Takwa, wara, zuhud, sabar, dan ikhlash"
        }
    ];

    // === VARIABEL STATE ===
    let currentQuestionIndex = 0;
    // Menyimpan jawaban pengguna: {questionId: "Jawaban Pilihan", ...}
    let userAnswers = {}; 

    // === FUNGSI UTAMA ===
    
    /**
     * Memuat dan menampilkan pertanyaan saat ini.
     * @param {number} index - Indeks pertanyaan yang akan dimuat.
     */
    function loadQuestion(index) {
        if (index < 0 || index >= questions.length) return;
        
        const q = questions[index];
        qText.textContent = `${index + 1}. ${q.text}`;
        
        optionsContainer.innerHTML = ''; 

        q.options.forEach(option => {
            const div = document.createElement('div');
            div.className = 'option';
            div.textContent = option;
            div.dataset.value = option;

            // Tandai jawaban yang sudah dipilih
            if (userAnswers[q.id] === option) {
                div.classList.add('selected');
            }

            // Event listener untuk memilih jawaban
            div.addEventListener('click', () => {
                selectAnswer(q.id, option);
            });

            optionsContainer.appendChild(div);
        });
            
        updateNavigationButtons();
        updateProgressBar();
    }
        
    /**
     * Menyimpan jawaban yang dipilih pengguna dan memperbarui tampilan.
     * @param {number} questionId - ID pertanyaan.
     * @param {string} selectedOption - Jawaban yang dipilih.
     */
    function selectAnswer(questionId, selectedOption) {
        userAnswers[questionId] = selectedOption;
        
        // Hapus class 'selected' dari semua opsi di pertanyaan saat ini
        document.querySelectorAll('.option').forEach(opt => {
            opt.classList.remove('selected');
        });

        // Tambahkan class 'selected' ke opsi yang baru diklik
        const selectedElement = optionsContainer.querySelector(`[data-value="${selectedOption}"]`);
        if (selectedElement) {
            selectedElement.classList.add('selected');
        }

        updateNavigationButtons();
    }

    /**
     * Memperbarui status dan teks tombol navigasi (Sebelumnya dan Selanjutnya).
     */
    function updateNavigationButtons() {
        // --- Tombol Sebelumnya (prevBtn) ---
        if (currentQuestionIndex === 0) {
            prevBtn.textContent = "⬅ Kembali ke Materi";
            prevBtn.classList.remove('btn-primary');
            prevBtn.classList.add('btn-ghost');
            prevBtn.style.visibility = 'visible';
        } else {
            prevBtn.textContent = "Sebelumnya";
            prevBtn.classList.remove('btn-primary');
            prevBtn.classList.add('btn-ghost');
            prevBtn.style.visibility = 'visible';
        }

        // --- Tombol Selanjutnya (nextBtn) ---
        if (currentQuestionIndex === questions.length - 1) {
            // Di soal terakhir
            const isAnswered = !!userAnswers[questions[currentQuestionIndex].id];
            
            // Perbarui teks tombol secara dinamis
            nextBtn.textContent = isAnswered ? 'Selesai & Kirim Jawaban' : 'Selanjutnya';
            
            // Tombol di soal terakhir tetap biru agar terlihat dapat diklik, validasi ada di event click.
            nextBtn.classList.add('btn-primary');
            nextBtn.classList.remove('btn-ghost');

        } else {
            // Di soal biasa
            nextBtn.textContent = 'Selanjutnya';
            nextBtn.classList.add('btn-primary');
            nextBtn.classList.remove('btn-ghost');
        }
    }
    
    /**
     * Memperbarui lebar progress bar.
     */
    function updateProgressBar() {
        const progressPercentage = ((currentQuestionIndex + 1) / questions.length) * 100;
        progressFill.style.width = `${progressPercentage}%`;
    }

    /**
     * Menghitung skor dan mengirim hasil kuis ke server (submit_quiz.php).
     */
    function submitQuiz() {
        let score = 0;
        questions.forEach(q => {
            if (userAnswers[q.id] === q.answer) {
                score++;
            }
        });
            
        const finalScore = score; 
        const totalCount = questions.length;
        
        const dataToSubmit = {
            userAnswers: userAnswers,
            finalScore: finalScore,
            totalCount: totalCount 
        };

        const backendUrl = 'submit_quiz.php'; // Menggunakan file backend yang tersedia

        fetch(backendUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json' 
            },
            body: JSON.stringify(dataToSubmit)
        })
        .then(response => {
            // Periksa status HTTP
            if (!response.ok) {
                return response.json().catch(() => {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }).then(err => { 
                    throw new Error(err.message || `HTTP error! status: ${response.status}`); 
                });
            }
            return response.json(); 
        })
        .then(data => {
            // Menangani respons sukses dari server
            if (data.success) {
                alert(`Kuis Selesai! Skor Anda: ${data.score} dari ${totalCount}. Hasil berhasil disimpan!`);
                window.location.href = 'index.php'; 
            } else {
                alert('Gagal menyimpan hasil kuis: ' + data.message);
            }
        })
        .catch(error => {
            // Menangani error jaringan atau error backend
            console.error('Ada masalah dengan operasi fetch:', error);
            alert(`Terjadi kesalahan saat mencoba menyimpan data. Error: ${error.message}`);
        });
    }

    // === EVENT LISTENERS ===
    
    startQuizBtn.addEventListener('click', () => {
        // Sembunyikan Materi dan Tampilkan Kuis
        materiArea.classList.add('hidden');
        quizArea.classList.remove('hidden');
        topActions.classList.add('hidden'); // Sembunyikan tombol Logout saat kuis dimulai
        
        loadQuestion(currentQuestionIndex);
    });

    logoutBtn.addEventListener('click', () => {
        if (confirm('Apakah Anda yakin ingin keluar? Semua progres akan hilang.')) {
                window.location.href = 'logout.php'; 
        }
    });

    prevBtn.addEventListener('click', () => {
        if (currentQuestionIndex === 0) {
            // FUNGSI KHUSUS: Kembali ke Area Materi
            quizArea.classList.add('hidden');
            materiArea.classList.remove('hidden');
            topActions.classList.remove('hidden'); // Tampilkan lagi tombol Logout
            
            // Ubah tombol mulai menjadi 'Lanjutkan Kuis'
            startQuizBtn.textContent = 'Lanjutkan Kuis'; 
            startQuizBtn.classList.remove('btn-ghost');
            startQuizBtn.classList.add('btn-primary');
            
        } else if (currentQuestionIndex > 0) {
            // FUNGSI UMUM: Pindah ke pertanyaan sebelumnya
            currentQuestionIndex--;
            loadQuestion(currentQuestionIndex);
        }
    });

    nextBtn.addEventListener('click', () => {
        const currentQuestion = questions[currentQuestionIndex];
        
        // Cek apakah jawaban sudah dipilih
        if (!userAnswers[currentQuestion.id]) {
            alert('Mohon pilih jawaban Anda terlebih dahulu.');
            return;
        }

        if (currentQuestionIndex < questions.length - 1) {
            // Pindah ke pertanyaan berikutnya
            currentQuestionIndex++;
            loadQuestion(currentQuestionIndex);
        } else {
            // Pertanyaan terakhir, kirim kuis
            submitQuiz();
        }
    });
    
    // === INISIALISASI PADA SAAT DIMUAT ===
    // Sembunyikan/tampilkan tombol topActions berdasarkan tampilan awal
    if (quizArea.classList.contains('hidden')) {
        topActions.classList.remove('hidden');
    } else {
        topActions.classList.add('hidden');
    }
    // Perbarui tombol navigasi untuk tampilan awal
    updateNavigationButtons(); 
});
</script></body>
</html>
