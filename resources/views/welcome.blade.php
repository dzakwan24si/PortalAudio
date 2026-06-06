<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pengumpulan Data Audio - Riset XAI</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Sora:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sky: #e0f2fe;
            --sky-mid: #bae6fd;
            --blue: #0ea5e9;
            --blue-dark: #0284c7;
            --indigo: #6366f1;
            --mint: #d1fae5;
            --amber: #fde68a;
            --amber-dark: #f59e0b;
            --glass-bg: rgba(255, 255, 255, 0.55);
            --glass-border: rgba(255, 255, 255, 0.75);
            --glass-shadow: 0 8px 32px rgba(14, 165, 233, 0.12);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --font-display: 'Sora', sans-serif;
            --font-body: 'DM Sans', sans-serif;
        }

        /* BACKGROUND ASLI KEMARIN */
        body {
            font-family: var(--font-body);
            min-height: 100vh;
            background: linear-gradient(135deg, #dbeafe 0%, #e0f2fe 30%, #f0fdf4 60%, #fef9c3 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2rem;
            padding: 2.5rem 1.25rem 2rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient orbs asli kemarin */
        body::before {
            content: ''; position: fixed; top: -120px; left: -120px; width: 480px; height: 480px;
            border-radius: 50%; background: radial-gradient(circle, rgba(99,102,241,0.18) 0%, transparent 70%);
            pointer-events: none; animation: float1 8s ease-in-out infinite;
        }
        body::after {
            content: ''; position: fixed; bottom: -100px; right: -100px; width: 400px; height: 400px;
            border-radius: 50%; background: radial-gradient(circle, rgba(245,158,11,0.15) 0%, transparent 70%);
            pointer-events: none; animation: float2 10s ease-in-out infinite;
        }
        .orb-mid {
            position: fixed; top: 40%; right: 5%; width: 300px; height: 300px;
            border-radius: 50%; background: radial-gradient(circle, rgba(14,165,233,0.12) 0%, transparent 70%);
            pointer-events: none; animation: float1 12s ease-in-out infinite reverse;
        }

        @keyframes float1 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(30px, 20px); } }
        @keyframes float2 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-20px, -30px); } }

        /* HEADER ASLI KEMARIN */
        header { width: 100%; max-width: 640px; text-align: center; animation: fadeDown 0.7s ease both; position: relative; z-index: 2; padding: 0 0.5rem; }
        .header-badge {
            display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.7);
            border: 1px solid var(--glass-border); border-radius: 999px; padding: 4px 14px;
            font-size: 0.7rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase;
            color: var(--indigo); backdrop-filter: blur(8px); margin-bottom: 12px;
        }
        .header-badge .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--indigo); animation: pulse 2s infinite; }
        h1 { font-family: var(--font-display); font-size: clamp(1.4rem, 5vw, 1.9rem); font-weight: 700; color: var(--text-main); letter-spacing: -0.03em; line-height: 1.25; }
        h1 span { background: linear-gradient(90deg, var(--blue), var(--indigo)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .subtitle { font-size: 0.85rem; color: var(--text-muted); margin-top: 6px; font-weight: 400; }

        /* Main Card Container */
        main {
            width: 100%; max-width: 640px; background: var(--glass-bg); border: 1px solid var(--glass-border);
            border-radius: 24px; padding: clamp(1.25rem, 5vw, 2rem);
            box-shadow: var(--glass-shadow), 0 2px 0 rgba(255,255,255,0.9) inset;
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); position: relative; z-index: 2;
            animation: fadeUp 0.7s 0.15s ease both;
        }

        .section-title {
            font-family: var(--font-display); font-size: 0.95rem; font-weight: 700; color: var(--indigo);
            margin-bottom: 1.2rem; display: inline-flex; align-items: center; gap: 8px; border-bottom: 2px solid rgba(14,165,233,0.2); padding-bottom: 4px;
        }

        /* Inputs Asli */
        .field-group { margin-bottom: 1.4rem; }
        .field-label { display: block; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 8px; }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        input[type="text"], select {
            width: 100%; padding: 11px 16px; background: rgba(255,255,255,0.8);
            border: 1.5px solid rgba(148,163,184,0.35); border-radius: 12px;
            font-family: var(--font-body); font-size: 0.9rem; color: var(--text-main); outline: none;
            transition: border 0.2s, box-shadow 0.2s, background 0.2s;
        }
        input[type="text"]:focus, select:focus { border-color: var(--blue); background: rgba(255,255,255,0.95); box-shadow: 0 0 0 3px rgba(14,165,233,0.15); }

        /* Questionnaire Baru tapi dengan gaya Glassmorphism Asli */
        .q-card { background: rgba(255,255,255,0.7); border: 1.5px solid rgba(148,163,184,0.25); border-radius: 14px; padding: 16px; margin-bottom: 12px; }
        .q-text { font-size: 0.9rem; font-weight: 600; color: #334155; margin-bottom: 12px; }
        .q-options { display: flex; gap: 8px; }
        .q-options label {
            flex: 1; text-align: center; padding: 10px 0; background: rgba(255,255,255,0.8);
            border: 1.5px solid rgba(148,163,184,0.3); border-radius: 10px; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: all 0.2s; color: var(--text-muted);
        }
        .q-options input[type="radio"] { display: none; }
        .q-options input[type="radio"]:checked + label {
            background: linear-gradient(135deg, #e0f2fe, #ede9fe); border-color: var(--blue); color: var(--blue-dark); box-shadow: 0 0 0 3px rgba(14,165,233,0.12);
        }

        .score-box { background: rgba(209,250,229,0.7); border: 1.5px dashed #10b981; border-radius: 14px; padding: 1.2rem; text-align: center; margin-bottom: 1.5rem; display: none; backdrop-filter: blur(5px); }
        .score-box.show { display: block; animation: fadeUp 0.4s ease; }
        .score-box h3 { font-size: 1.2rem; color: #065f46; margin-bottom: 4px; font-family: var(--font-display); }
        .score-box p { font-size: 0.85rem; color: #047857; font-weight: 600; }

        /* Instruction Box Asli */
        .prompt-box {
            background: linear-gradient(135deg, rgba(224,242,254,0.6), rgba(237,233,254,0.4));
            border: 1px solid rgba(148,163,184,0.25); border-radius: 16px; padding: 1.2rem; margin-bottom: 1.5rem; position: relative; overflow: hidden;
        }
        .prompt-box::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(to bottom, var(--blue), var(--indigo)); border-radius: 4px 0 0 4px; }
        .prompt-tag { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--amber-dark); display: flex; align-items: center; gap: 5px; margin-bottom: 10px; }
        .prompt-tag::before { content: '✦'; font-size: 0.55rem; }
        #prompt_text { font-size: 0.9rem; font-weight: 400; color: #1e293b; line-height: 1.7; }

        /* Recording section Asli */
        .record-center { display: flex; flex-direction: column; align-items: center; gap: 1rem; margin: 1.4rem 0; }
        .timer-display { font-family: 'Sora', sans-serif; font-size: 2.5rem; font-weight: 700; color: var(--text-main); letter-spacing: 2px; }

        .status-chip {
            display: inline-flex; align-items: center; gap: 7px; background: rgba(255,255,255,0.75); border: 1px solid rgba(148,163,184,0.25);
            border-radius: 999px; padding: 5px 14px; font-size: 0.78rem; font-weight: 500; color: var(--text-muted); backdrop-filter: blur(8px); transition: all 0.3s;
        }
        .status-chip.recording { background: rgba(254,226,226,0.8); border-color: rgba(239,68,68,0.3); color: #dc2626; }
        .status-chip.done { background: rgba(209,250,229,0.8); border-color: rgba(16,185,129,0.3); color: #059669; }

        .btn-row { display: flex; gap: 10px; width: 100%; }
        button { font-family: var(--font-body); cursor: pointer; transition: all 0.2s; }
        #btn_start { flex: 1; background: linear-gradient(135deg, var(--blue), var(--indigo)); color: white; border: none; padding: 13px 20px; border-radius: 14px; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 14px rgba(14,165,233,0.35); min-height: 50px; }
        #btn_start:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(14,165,233,0.45); }
        #btn_start:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

        #btn_stop { flex: 1; background: rgba(255,255,255,0.75); border: 1.5px solid rgba(148,163,184,0.3); color: var(--text-muted); padding: 13px 20px; border-radius: 14px; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 8px; min-height: 50px; }
        #btn_stop:not(:disabled):hover { background: rgba(254,226,226,0.8); border-color: rgba(239,68,68,0.4); color: #dc2626; transform: translateY(-1px); }
        #btn_stop:disabled { cursor: not-allowed; opacity: 0.5; }

        .divider { height: 1px; background: linear-gradient(to right, transparent, rgba(148,163,184,0.25), transparent); margin: 1.2rem 0; }
        #audio_preview { width: 100%; border-radius: 10px; margin-top: 6px; }

        #btn_upload { width: 100%; padding: 15px; border-radius: 14px; background: linear-gradient(135deg, #10b981, #0ea5e9); border: none; color: white; font-size: 0.97rem; font-weight: 700; letter-spacing: 0.01em; box-shadow: 0 4px 18px rgba(16,185,129,0.3); display: flex; align-items: center; justify-content: center; gap: 8px; min-height: 54px; }
        #btn_upload:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(16,185,129,0.4); }
        #btn_upload:disabled { opacity: 0.45; cursor: not-allowed; transform: none; background: #94a3b8; box-shadow: none; }

        footer { font-size: 0.72rem; color: var(--text-muted); text-align: center; animation: fadeUp 0.7s 0.3s ease both; position: relative; z-index: 2; padding: 0.5rem 1rem 0.5rem; }

        /* Animations */
        @keyframes fadeDown { from { opacity: 0; transform: translateY(-18px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(0.85); } }

        /* Ripple */
        .rec-dot { position: relative; width: 10px; height: 10px; display: inline-block; }
        .rec-dot-inner { width: 8px; height: 8px; background: #ef4444; border-radius: 50%; position: absolute; top: 1px; left: 1px; }
        .rec-dot-ring { display: none; width: 16px; height: 16px; border: 2px solid rgba(239,68,68,0.5); border-radius: 50%; position: absolute; top: -4px; left: -4px; animation: ripple 1.2s infinite; }
        .recording .rec-dot-ring { display: block; }
        @keyframes ripple { 0% { transform: scale(0.8); opacity: 1; } 100% { transform: scale(1.6); opacity: 0; } }

        @media (max-width: 400px) { .row-2 { grid-template-columns: 1fr; gap: 0; } }
    </style>
</head>
<body>
    <div class="orb-mid"></div>

    <header>
        <div class="header-badge">
            <span class="dot"></span>
            Riset XAI · Deep Audio Learning
        </div>
        <h1>Sistem Pengumpulan <span>Data Audio</span></h1>
        <p class="subtitle">Eksperimen Pemodelan Kelelahan Emosional &amp; Beban Kognitif</p>
    </header>

    <main>
        <div class="section-title">👤 1. Identitas Responden</div>

        <div class="field-group">
            <label class="field-label" for="respondent_name">Nama / Inisial Responden</label>
            <input type="text" id="respondent_name" placeholder="Contoh: Responden A">
        </div>

        <div class="row-2">
            <div class="field-group">
                <label class="field-label">Pekerjaan / Status</label>
                <select id="pekerjaan">
                    <option value="" disabled selected>Pilih Profesi...</option>
                    <option value="Guru">Guru</option>
                    <option value="Dosen">Dosen</option>
                    <option value="Mahasiswa">Mahasiswa</option>
                    <option value="Operator">Operator</option>
                    <option value="CallCenter">Call Center</option>
                    <option value="Tenaga Medis">Tenaga Medis</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="field-group">
                <label class="field-label">Waktu Rekam</label>
                <select id="waktu_rekam">
                    <option value="" disabled selected>Pilih Sesi...</option>
                    <option value="pagi">Pagi</option>
                    <option value="siang">Siang</option>
                    <option value="sore">Sore</option>
                </select>
            </div>
        </div>

        <div class="section-title" style="margin-top: 1.5rem;">📝 2. Instrumen Fatigue</div>
        <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 15px;">Jawab berdasarkan kondisi Anda <b>saat ini</b>. (1 = Sangat Tidak Setuju, 5 = Sangat Setuju)</p>

        <div id="questionnaire">
            </div>

        <div class="score-box" id="score_box">
            <h3 id="display_score">Total Skor: 0</h3>
            <p id="display_label">Kategori: -</p>
        </div>

        <div class="section-title" style="margin-top: 1.5rem;">🎙️ 3. Sesi Rekaman Suara</div>

        <div class="prompt-box">
            <div class="prompt-tag">Instruksi Rekaman (1 - 2 Menit)</div>
            <p id="prompt_text">
                Anda bebas memilih salah satu dari topik berikut:<br><br>
                <b>1. Refleksi Harian:</b> Ceritakan kegiatan/pekerjaan Anda hari ini.<br>
                <b>2. Materi Bebas:</b> Jelaskan materi singkat yang Anda kuasai.<br>
                <b>3. Membaca Teks:</b> <i>"Pengembangan sistem informasi yang handal membutuhkan siklus pengujian yang ketat. Kinerja algoritma tidak hanya diukur dari kecepatan, tetapi juga stabilitas saat mengolah data..."</i> (Ulangi teks hingga mencapai 1 menit).
            </p>
        </div>

        <div class="record-center">
            <div id="status_record" class="status-chip">
                <span>⚪</span> Siap Merekam
            </div>
            <div class="timer-display" id="timer_display">00:00</div>

            <div class="btn-row">
                <button id="btn_start">
                    <span class="rec-dot"><span class="rec-dot-inner"></span><span class="rec-dot-ring"></span></span>
                    Mulai Rekam
                </button>
                <button id="btn_stop" disabled>⏹️ Selesai</button>
            </div>

            <audio id="audio_preview" controls class="hidden" style="display:none;"></audio>
        </div>

        <div class="divider"></div>

        <button id="btn_upload" disabled>☁️ Kirim Data Suara</button>
    </main>

    <footer>
        &copy; 2026 Tim Riset Deep Audio Learning &nbsp;·&nbsp; All Rights Reserved
    </footer>

    <script>
       // 1. Generate Questionnaire
       const questions = [
            "Saya merasa cepat lelah saat bekerja", "Saya merasa energi saya menurun", "Saya sulit berkonsentrasi",
            "Saya merasa kelelahan emosional", "Saya merasa kurang termotivasi", "Saya merasa burnout setelah aktivitas",
            "Saya sulit mempertahankan fokus", "Saya merasa suara saya melemah ketika lelah", "Saya merasa performa saya menurun",
            "Saya membutuhkan waktu lebih lama untuk pulih dari aktivitas"
        ];

        const qContainer = document.getElementById('questionnaire');
        questions.forEach((q, index) => {
            const qNum = index + 1;
            let optionsHtml = '';
            for(let i=1; i<=5; i++) {
                optionsHtml += `
                    <input type="radio" name="q${qNum}" id="q${qNum}_${i}" value="${i}">
                    <label for="q${qNum}_${i}">${i}</label>
                `;
            }
            qContainer.innerHTML += `
                <div class="q-card">
                    <div class="q-text">${qNum}. ${q}</div>
                    <div class="q-options">${optionsHtml}</div>
                </div>
            `;
        });

        // 2. Logic for Scoring
        let calculatedScore = 0;
        let fatigueLabel = '';

        qContainer.addEventListener('change', () => {
            let total = 0;
            let answered = 0;
            for(let i=1; i<=10; i++) {
                const checked = document.querySelector(`input[name="q${i}"]:checked`);
                if(checked) { total += parseInt(checked.value); answered++; }
            }

            if(answered === 10) {
                calculatedScore = total;

                // PERBAIKAN 1: Wajib menggunakan huruf kecil agar lolos validasi Laravel
                if(total >= 10 && total <= 20) fatigueLabel = 'low';
                else if(total >= 21 && total <= 35) fatigueLabel = 'medium';
                else if(total >= 36 && total <= 50) fatigueLabel = 'high';

                document.getElementById('display_score').innerText = `Total Skor: ${calculatedScore}`;
                // Tampilan di web tetap menggunakan huruf besar agar rapi
                document.getElementById('display_label').innerText = `Kategori: ${fatigueLabel.toUpperCase()} Fatigue`;
                document.getElementById('score_box').classList.add('show');
            }
        });

        // 3. Recorder Logic
        let mediaRecorder;
        let audioChunks = [];
        let audioBlob;
        let timerInterval;
        let secondsElapsed = 0;

        const minDuration = 60; // 1 Menit minimal
        const maxDuration = 120; // 2 Menit maksimal

        const btnStart = document.getElementById('btn_start');
        const btnStop = document.getElementById('btn_stop');
        const btnUpload = document.getElementById('btn_upload');
        const timerDisplay = document.getElementById('timer_display');
        const statusRecord = document.getElementById('status_record');
        const audioPreview = document.getElementById('audio_preview');

        function formatTime(sec) {
            const m = Math.floor(sec / 60).toString().padStart(2, '0');
            const s = (sec % 60).toString().padStart(2, '0');
            return `${m}:${s}`;
        }

        btnStart.addEventListener('click', async () => {
            if(document.querySelectorAll('input[type="radio"]:checked').length < 10) {
                alert("Harap selesaikan 10 pertanyaan kuesioner terlebih dahulu!"); return;
            }
            if(!document.getElementById('respondent_name').value || !document.getElementById('pekerjaan').value || !document.getElementById('waktu_rekam').value) {
                alert("Harap lengkapi Identitas Responden (Nama, Pekerjaan, Waktu Rekam)!"); return;
            }

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorder = new MediaRecorder(stream);
                audioChunks = [];
                secondsElapsed = 0;

                mediaRecorder.start();
                btnStart.disabled = true;
                btnStop.disabled = false;

                statusRecord.innerHTML = '<span class="rec-dot" style="display:inline-block;width:10px;height:10px;position:relative"><span style="width:8px;height:8px;background:#ef4444;border-radius:50%;position:absolute;top:1px;left:1px;display:block"></span></span> Sedang Merekam...';
                statusRecord.className = 'status-chip recording';

                timerInterval = setInterval(() => {
                    secondsElapsed++;
                    timerDisplay.innerText = formatTime(secondsElapsed);

                    if(secondsElapsed >= maxDuration) {
                        btnStop.click();
                        alert("Batas maksimal 2 menit telah tercapai!");
                    }
                }, 1000);

                mediaRecorder.ondataavailable = e => audioChunks.push(e.data);

                mediaRecorder.onstop = () => {
                    clearInterval(timerInterval);
                    btnStart.disabled = false;
                    btnStop.disabled = true;

                    if(secondsElapsed < minDuration) {
                        alert(`Durasi rekaman Anda hanya ${secondsElapsed} detik. Aturan mensyaratkan minimal 1 menit (60 detik). Silakan rekam ulang.`);
                        timerDisplay.innerText = "00:00";
                        statusRecord.innerHTML = '⚠️ Rekaman ditolak (terlalu pendek)';
                        statusRecord.className = 'status-chip';
                        audioPreview.style.display = 'none';
                        btnUpload.disabled = true;
                        return;
                    }

                    audioBlob = new Blob(audioChunks, { type: 'audio/wav' });
                    audioPreview.src = URL.createObjectURL(audioBlob);
                    audioPreview.style.display = 'block';

                    statusRecord.innerHTML = '✅ Selesai merekam — cek preview';
                    statusRecord.className = 'status-chip done';
                    btnUpload.disabled = false;
                };

            } catch (err) {
                alert("Izin microphone ditolak.");
            }
        });

        btnStop.addEventListener('click', () => {
            if (mediaRecorder && mediaRecorder.state !== "inactive") {
                mediaRecorder.stop();
                mediaRecorder.stream.getTracks().forEach(track => track.stop());
            }
        });

        // 4. Upload Logic
        btnUpload.addEventListener('click', async () => {
            const formData = new FormData();
            formData.append('nama_responden', document.getElementById('respondent_name').value);
            formData.append('pekerjaan', document.getElementById('pekerjaan').value);
            formData.append('waktu_rekam', document.getElementById('waktu_rekam').value);
            formData.append('skor_fatigue', calculatedScore);
            formData.append('label_fatigue', fatigueLabel);

            // PERBAIKAN 2: Menyertakan nama file default agar Laravel mengenalinya sebagai file utuh
            formData.append('audio_data', audioBlob, 'rekaman.wav');
            formData.append('_token', '{{ csrf_token() }}');

            btnUpload.disabled = true;
            btnUpload.innerText = "⏳ Mengunggah data...";

            try {
                const response = await fetch('/upload-audio', {
                    method: 'POST',
                    headers: {
                        // PERBAIKAN 3: Memaksa server membalas dengan JSON agar tidak terjadi redirect error
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                if (response.ok) {
                    alert("Terima kasih! Kuesioner dan audio berhasil disimpan.");
                    location.reload();
                } else {
                    // Menangkap pesan gagal yang sebenarnya dari Laravel
                    const errorData = await response.json();
                    console.log("Detail Error:", errorData);
                    alert("Gagal mengunggah data! Pastikan semua isian lengkap.");
                    btnUpload.disabled = false;
                    btnUpload.innerText = "☁️ Kirim Data Suara";
                }
            } catch (error) {
                alert("Terjadi kesalahan koneksi saat mengirim data.");
                btnUpload.disabled = false;
                btnUpload.innerText = "☁️ Kirim Data Suara";
            }
        });
    </script>
</body>
</html>