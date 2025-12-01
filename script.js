// script.js

// --- util untuk transition dari index (index.js onStart) ---
// onStart() dipanggil dari index.php via onsubmit, disini kita tambahkan:
// function onStart(e) { ... } (index.php memanggil), tetapi quiz flow lanjut di quiz.php

// Animasi transisi sebelum masuk kuis
function onStart(event) {
    event.preventDefault(); // Mencegah submit langsung

    const overlay = document.getElementById("transitionOverlay");
    const form = document.getElementById("loginForm");

    // Tambah efek fade-out ke kartu login
    document.getElementById("loginCard").classList.add("fade-out-up");

    // Delay sedikit sebelum overlay tampil
    setTimeout(() => {
        overlay.classList.remove("hidden");
        overlay.classList.add("fade-in-up");
    }, 250);

    // Submit form setelah animasi berjalan
    setTimeout(() => {
        form.submit();
    }, 1500);

    return false;
}


// --- QUIZ LOGIC for quiz.php ---
const QUESTIONS = [
  { q: 'Siapakah pendiri mazhab Hanafi?', options: ['Imam Malik','Imam Abu Hanifah','Imam Syafi\\'i','Imam Ahmad bin Hanbal'], answer: 1 },
  { q: 'Imam Malik menekankan sumber hukum berupa?', options: ['Ijtihad pribadi','Amal penduduk Madinah','Qiyas semata','Konsensus ulama'], answer: 1 },
  { q: 'Siapa yang menyusun Ushul Fiqh secara sistematis?', options: ['Imam Abu Hanifah','Imam Syafi\\'i','Imam Ahmad','Imam Malik'], answer: 1 },
  { q: 'Imam Ahmad bin Hanbal dikenal karena?', options: ['Keteguhan dalam hadits','Menghapus qiyas','Ijtihad rasional','Amal Madinah'], answer: 0 },
  { q: 'Salah satu nilai keteladanan para imam adalah?', options: ['Kesederhanaan dan kecintaan pada ilmu','Pengejaran kekayaan','Mengasingkan diri','Kebanggaan gelar'], answer: 0 }
];

if (document.getElementById('startQuizBtn')) {
  document.getElementById('startQuizBtn').addEventListener('click', () => {
    document.getElementById('materi').classList.add('fade-out-up');
    setTimeout(() => {
      document.getElementById('materi').classList.add('hidden');
      document.getElementById('quizArea').classList.remove('hidden');
      startQuiz();
    }, 600);
  });
}

let current = 0;
let answers = Array(QUESTIONS.length).fill(null);
const qText = () => document.getElementById('qText');
const opts = () => document.getElementById('options');
const progressFill = () => document.getElementById('progressFill');

function startQuiz(){
  renderQuestion();
  updateProgress();
  document.getElementById('prevBtn').addEventListener('click', () => {
    if (current > 0) { current--; renderQuestion(); updateProgress(); }
  });
  document.getElementById('nextBtn').addEventListener('click', () => {
    if (answers[current] === null) { alert('Pilih jawaban dulu!'); return; }
    if (current < QUESTIONS.length - 1) {
      current++; renderQuestion(); updateProgress();
    } else {
      submitAnswers();
    }
  });
}

function renderQuestion(){
  const q = QUESTIONS[current];
  qText().textContent = `(${current+1}) ${q.q}`;
  opts().innerHTML = '';
  q.options.forEach((o,i) => {
    const div = document.createElement('div');
    div.className = 'option';
    if (answers[current] === i) div.classList.add('selected');
    div.textContent = o;
    div.onclick = () => {
      answers[current] = i;
      document.querySelectorAll('.option').forEach(x => x.classList.remove('selected'));
      div.classList.add('selected');
    }
    opts().appendChild(div);
  });
}

// progress
function updateProgress(){
  const pct = Math.round(((current) / (QUESTIONS.length - 1)) * 100);
  progressFill().style.width = pct + '%';
}

// submit
function submitAnswers(){
  // compute score
  let benar = 0;
  for (let i=0;i<QUESTIONS.length;i++){
    if (answers[i] === QUESTIONS[i].answer) benar++;
  }
  const skor = benar;
  const total = QUESTIONS.length;
  const persen = Math.round((skor/total)*100);

  // send via fetch to simpan-jawaban.php
  fetch('simpan-jawaban.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ answers, skor, total, persen })
  })
  .then(resp => resp.text())
  .then(txt => {
    // redirect to hasil
    window.location.href = 'hasil.php';
  })
  .catch(err => {
    alert('Gagal menyimpan hasil: ' + err);
  });
}

// --- index transition helper (used by index.php) ---
function onStart(e) {
  e.preventDefault();
  const form = document.getElementById('loginForm');
  const overlay = document.getElementById('transitionOverlay');
  overlay.classList.remove('hidden');
  overlay.classList.add('overlay--show');
  setTimeout(()=>form.submit(), 1400);
  return false;
}
