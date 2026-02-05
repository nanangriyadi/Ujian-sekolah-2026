<?php
require_once 'config.php';

$ujian_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($ujian_id == 0) {
    header('Location: index.php');
    exit;
}

$db = Database::getInstance();

// Get exam data
$ujian = $db->query("
    SELECT u.*, k.nama_kelas, k.id as kelas_id
    FROM ujian u
    JOIN kelas k ON u.kelas_id = k.id
    WHERE u.id = $ujian_id AND u.status = 'aktif'
")->fetch_assoc();

if (!$ujian) {
    die('Ujian tidak ditemukan atau tidak aktif');
}

// Get questions
$soal = $db->query("
    SELECT * FROM soal 
    WHERE ujian_id = $ujian_id 
    ORDER BY urutan
")->fetch_all(MYSQLI_ASSOC);

if (empty($soal)) {
    die('Belum ada soal untuk ujian ini');
}

// Convert to JSON for JavaScript
$soal_json = json_encode($soal);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $ujian['judul']; ?></title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<style>
body{
    background: linear-gradient(135deg,#e0f2fe,#fef9c3);
    min-height:100vh;
}

.option-label{
    transition:all .25s ease;
}
.option-input:checked + .option-label{
    background:#dbeafe;
    border-color:#2563eb;
    transform:scale(1.03);
}

.fade-in{
    animation:fade .6s ease;
}
@keyframes fade{
    from{opacity:0;transform:translateY(10px)}
    to{opacity:1;transform:none}
}

.shake {
    animation: shake 0.5s;
}
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    20%, 40%, 60%, 80% { transform: translateX(5px); }
}
</style>
</head>

<body class="text-slate-800 antialiased" oncontextmenu="return false;">

<audio id="clickSound">
    <source src="https://cdn.pixabay.com/download/audio/2022/03/15/audio_82f6c95e8a.mp3" type="audio/mpeg">
</audio>

<!-- LOGIN -->
<div id="login-screen" class="flex items-center justify-center min-h-screen p-4">
<div class="bg-white w-full max-w-md p-8 rounded-3xl shadow-xl border text-center fade-in">

<div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
<span class="text-4xl">📘</span>
</div>

<h2 class="text-2xl font-bold text-blue-700 mb-2"><?php echo $ujian['judul']; ?></h2>
<p class="text-slate-500 mb-2"><?php echo $ujian['deskripsi']; ?></p>
<p class="text-sm text-slate-600 mb-6">
    <strong>Kelas:</strong> <?php echo $ujian['nama_kelas']; ?> | 
    <strong>Durasi:</strong> <?php echo $ujian['durasi']; ?> menit | 
    <strong>Soal:</strong> <?php echo count($soal); ?>
</p>

<!-- Error Message -->
<div id="error-message" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 shake">
    <p id="error-text" class="text-sm"></p>
</div>

<!-- Login Form -->
<form id="login-form" onsubmit="validateLogin(event)">
    <div class="mb-4 text-left">
        <label class="block text-gray-700 text-sm font-semibold mb-2" for="nisn">
            NISN <span class="text-red-500">*</span>
        </label>
        <input 
            type="text" 
            id="nisn" 
            name="nisn"
            placeholder="Masukkan NISN Anda"
            class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
            required
            autofocus
        >
        <p class="text-xs text-gray-500 mt-1">Nomor Induk Siswa Nasional</p>
    </div>

    <div class="mb-6 text-left">
        <label class="block text-gray-700 text-sm font-semibold mb-2" for="nama">
            Nama Lengkap <span class="text-red-500">*</span>
        </label>
        <input 
            type="text" 
            id="nama" 
            name="nama"
            placeholder="Masukkan Nama Lengkap Anda"
            class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
            required
        >
        <p class="text-xs text-gray-500 mt-1">Sesuai dengan data yang terdaftar</p>
    </div>

    <button 
        type="submit"
        id="login-btn"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold shadow-lg transition duration-200 transform hover:scale-105"
    >
        <span id="login-text">Verifikasi & Mulai Ujian</span>
        <span id="login-loading" class="hidden">
            <svg class="animate-spin inline-block h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Memverifikasi...
        </span>
    </button>
</form>

<p class="text-xs text-slate-400 mt-4 italic">
    ⚠️ Ujian akan otomatis layar penuh
</p>

<a href="index.php" class="block mt-4 text-sm text-blue-600 hover:underline">
← Kembali ke Daftar Ujian
</a>

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4 text-left">
    <p class="text-xs text-blue-800 font-semibold mb-2">ℹ️ Informasi Penting:</p>
    <ul class="text-xs text-blue-700 space-y-1">
        <li>• NISN dan Nama harus sesuai data terdaftar</li>
        <li>• Hanya siswa kelas <?php echo $ujian['nama_kelas']; ?> yang bisa mengikuti ujian ini</li>
        <li>• Pastikan data yang dimasukkan benar</li>
    </ul>
</div>

</div>
</div>

<!-- QUIZ -->
<div id="quiz-area" class="hidden max-w-4xl mx-auto py-6 px-4">

<!-- HEADER -->
<div class="sticky top-4 z-40 bg-white/90 backdrop-blur p-4 rounded-2xl shadow mb-6 flex justify-between items-center">
<div>
<h3 id="display-name" class="font-bold text-blue-700"></h3>
<p class="text-xs text-slate-500">NISN: <span id="display-nisn"></span></p>
<p class="text-sm text-slate-500">
Belum dijawab: <span id="unanswered-count" class="font-bold text-orange-500"><?php echo count($soal); ?></span>
</p>
</div>

<div id="timer" class="bg-blue-700 text-white px-6 py-2 rounded-xl font-mono text-xl shadow">
<?php echo $ujian['durasi']; ?>:00
</div>
</div>

<!-- PROGRESS -->
<div class="mb-6">
<div class="flex justify-between text-sm mb-1">
<span>Progress</span>
<span id="progress-text">0 / <?php echo count($soal); ?></span>
</div>
<div class="w-full bg-slate-200 h-3 rounded-full overflow-hidden">
<div id="progress-bar" class="h-3 bg-gradient-to-r from-blue-500 to-yellow-400 w-0 transition-all"></div>
</div>
</div>

<form id="quiz-form" class="space-y-6">
<div id="questions-list" class="space-y-6"></div>

<button type="button" onclick="finishExam()"
class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-4 rounded-xl font-bold shadow-lg">
Selesai & Kirim
</button>
</form>
</div>

<!-- HASIL -->
<div id="result-screen" class="hidden flex items-center justify-center min-h-screen p-4">
<div class="bg-white w-full max-w-xl p-10 rounded-3xl shadow-2xl text-center fade-in">

<h2 class="text-2xl font-bold text-blue-700 mb-4">Hasil Ujian</h2>

<h1 id="final-score" class="text-7xl font-black text-blue-600 mb-4">0</h1>
<p id="score-details" class="text-lg mb-8"></p>

<div id="status-badge" class="inline-block px-6 py-3 rounded-full text-lg font-bold mb-6"></div>

<a href="index.php" class="block w-full bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700">
Kembali ke Beranda
</a>

</div>
</div>

<script>
const UJIAN_ID = <?php echo $ujian_id; ?>;
const KELAS_ID = <?php echo $ujian['kelas_id']; ?>;
const DURATION = <?php echo $ujian['durasi']; ?>;
const PASSING_GRADE = <?php echo $ujian['passing_grade']; ?>;

let timeLeft = DURATION * 60;
let timerInterval;
let waktuMulai;
let siswaData = null;

const clickSound = document.getElementById("clickSound");

const questions = <?php echo $soal_json; ?>;
const totalQuestions = questions.length;

function showError(message) {
    const errorDiv = document.getElementById('error-message');
    const errorText = document.getElementById('error-text');
    errorText.innerText = message;
    errorDiv.classList.remove('hidden');
    errorDiv.classList.add('shake');
    
    setTimeout(() => {
        errorDiv.classList.remove('shake');
    }, 500);
}

function hideError() {
    document.getElementById('error-message').classList.add('hidden');
}

function validateLogin(event) {
    event.preventDefault();
    
    const nisn = document.getElementById('nisn').value.trim();
    const nama = document.getElementById('nama').value.trim();
    
    if (!nisn || !nama) {
        showError('NISN dan Nama harus diisi!');
        return false;
    }
    
    hideError();
    
    // Show loading
    document.getElementById('login-text').classList.add('hidden');
    document.getElementById('login-loading').classList.remove('hidden');
    document.getElementById('login-btn').disabled = true;
    
    // Validate with server
    const formData = new FormData();
    formData.append('nisn', nisn);
    formData.append('nama', nama);
    formData.append('kelas_id', KELAS_ID);
    formData.append('ujian_id', UJIAN_ID);
    
    fetch('validasi-siswa.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Hide loading
        document.getElementById('login-text').classList.remove('hidden');
        document.getElementById('login-loading').classList.add('hidden');
        document.getElementById('login-btn').disabled = false;
        
        if (data.success) {
            siswaData = data.siswa;
            startExam();
        } else {
            showError(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('login-text').classList.remove('hidden');
        document.getElementById('login-loading').classList.add('hidden');
        document.getElementById('login-btn').disabled = false;
        showError('Terjadi kesalahan. Silakan coba lagi.');
    });
    
    return false;
}

function shuffle(a){
    for(let i=a.length-1;i>0;i--){
        const j=Math.floor(Math.random()*(i+1));
        [a[i],a[j]]=[a[j],a[i]];
    }
}

function startExam(){
    if (!siswaData) {
        alert("Data siswa tidak valid!");
        return;
    }

    if(document.documentElement.requestFullscreen){
        document.documentElement.requestFullscreen();
    }

    document.getElementById("display-name").innerText = siswaData.nama_lengkap;
    document.getElementById("display-nisn").innerText = siswaData.nisn;
    document.getElementById("login-screen").classList.add("hidden");
    document.getElementById("quiz-area").classList.remove("hidden");

    waktuMulai = new Date();
    renderQuestions();
    startTimer();
}

function renderQuestions(){
    shuffle(questions);
    const list = document.getElementById("questions-list");
    
    questions.forEach((q,i)=>{
        const card = document.createElement("div");
        card.className = "bg-white p-6 rounded-2xl border shadow fade-in";
        
        // Build gambar section jika ada
        let gambarHTML = '';
        if (q.gambar) {
            gambarHTML = `
                <div class="mb-4 bg-gray-50 p-3 rounded-lg">
                    <img src="<?php echo BASE_URL; ?>uploads/soal/${q.gambar}" 
                         alt="Gambar Soal" 
                         class="max-w-full h-auto rounded-lg shadow-md max-h-80 mx-auto cursor-pointer"
                         onclick="this.classList.toggle('max-h-80'); this.classList.toggle('max-h-none')">
                    ${q.gambar_caption ? `<p class="text-sm text-gray-600 text-center mt-2 italic">📷 ${q.gambar_caption}</p>` : ''}
                    <p class="text-xs text-gray-400 text-center mt-1">Klik gambar untuk memperbesar</p>
                </div>
            `;
        }
        
        card.innerHTML = `
<p class="font-semibold mb-4 text-lg">📝 ${i+1}. ${q.pertanyaan}</p>
${gambarHTML}
<div class="grid md:grid-cols-2 gap-3">
${["a","b","c","d"].map(o=>`
<label class="flex cursor-pointer">
<input type="radio" name="q${i}" value="${o}" data-soal-id="${q.id}" class="hidden option-input"
onchange="answerClick()">
<div class="option-label w-full p-4 border-2 rounded-xl bg-slate-50 hover:bg-blue-50 hover:border-blue-300">
<b class="text-blue-600">${o.toUpperCase()}.</b> ${q['pilihan_' + o]}
</div>
</label>`).join("")}
</div>`;
        list.appendChild(card);
    });
}

function answerClick(){
    clickSound.currentTime = 0;
    clickSound.play();
    updateCounter();
}

function updateCounter(){
    const answered = document.querySelectorAll("input[type=radio]:checked").length;
    document.getElementById("unanswered-count").innerText = totalQuestions - answered;
    document.getElementById("progress-text").innerText = `${answered} / ${totalQuestions}`;
    document.getElementById("progress-bar").style.width = (answered/totalQuestions*100) + "%";
}

function startTimer(){
    timerInterval = setInterval(()=>{
        let m = Math.floor(timeLeft/60);
        let s = timeLeft%60;
        document.getElementById("timer").innerText =
            `${m.toString().padStart(2,"0")}:${s.toString().padStart(2,"0")}`;
        if(timeLeft<=0){
            clearInterval(timerInterval);
            finishExam();
        }
        timeLeft--;
    },1000);
}

function finishExam(){
    if(!confirm("Yakin ingin menyelesaikan ujian?")) return;
    
    clearInterval(timerInterval);
    
    const waktuSelesai = new Date();
    const durasiPengerjaan = Math.floor((waktuSelesai - waktuMulai) / 1000);
    
    let benar = 0;
    let jawaban = [];
    
    questions.forEach((q,i)=>{
        const sel = document.querySelector(`input[name=q${i}]:checked`);
        const selectedAnswer = sel ? sel.value : null;
        const isCorrect = (selectedAnswer === q.jawaban_benar);
        
        if(isCorrect) benar++;
        
        jawaban.push({
            soal_id: q.id,
            jawaban: selectedAnswer,
            is_benar: isCorrect ? 1 : 0
        });
    });
    
    const salah = totalQuestions - benar;
    const score = Math.round((benar/totalQuestions)*100);
    
    // Kirim ke server
    const formData = new FormData();
    formData.append('siswa_id', siswaData.id);
    formData.append('nama_siswa', siswaData.nama_lengkap);
    formData.append('nisn', siswaData.nisn);
    formData.append('ujian_id', UJIAN_ID);
    formData.append('kelas_id', KELAS_ID);
    formData.append('jumlah_benar', benar);
    formData.append('jumlah_salah', salah);
    formData.append('nilai', score);
    formData.append('durasi_pengerjaan', durasiPengerjaan);
    formData.append('jawaban', JSON.stringify(jawaban));
    
    fetch('simpan-hasil.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showResult(benar, salah, score);
        } else {
            alert('Gagal menyimpan hasil: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showResult(benar, salah, score);
    });
}

function showResult(benar, salah, score) {
    document.getElementById("quiz-area").classList.add("hidden");
    document.getElementById("result-screen").classList.remove("hidden");
    document.getElementById("final-score").innerText = score;
    document.getElementById("score-details").innerText = 
        `Kamu menjawab benar ${benar} dari ${totalQuestions} soal.`;
    
    const statusBadge = document.getElementById("status-badge");
    if(score >= PASSING_GRADE){
        statusBadge.className = "inline-block px-6 py-3 rounded-full text-lg font-bold bg-green-100 text-green-700";
        statusBadge.innerText = `✓ LULUS (KKM: ${PASSING_GRADE})`;
        confetti({particleCount:150,spread:80,origin:{y:0.6}});
    } else {
        statusBadge.className = "inline-block px-6 py-3 rounded-full text-lg font-bold bg-red-100 text-red-700";
        statusBadge.innerText = `✗ TIDAK LULUS (KKM: ${PASSING_GRADE})`;
    }
    
    if(document.exitFullscreen){
        document.exitFullscreen();
    }
}
</script>
</body>
</html>