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

        /* Ambient orbs */
        body::before {
            content: '';
            position: fixed;
            top: -120px;
            left: -120px;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99,102,241,0.18) 0%, transparent 70%);
            pointer-events: none;
            animation: float1 8s ease-in-out infinite;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245,158,11,0.15) 0%, transparent 70%);
            pointer-events: none;
            animation: float2 10s ease-in-out infinite;
        }
        .orb-mid {
            position: fixed;
            top: 40%;
            right: 5%;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14,165,233,0.12) 0%, transparent 70%);
            pointer-events: none;
            animation: float1 12s ease-in-out infinite reverse;
        }

        @keyframes float1 {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, 20px); }
        }
        @keyframes float2 {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(-20px, -30px); }
        }

        /* Header */
        header {
            width: 100%;
            max-width: 580px;
            text-align: center;
            animation: fadeDown 0.7s ease both;
            position: relative;
            z-index: 2;
            padding: 0 0.5rem;
        }

        .header-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.7);
            border: 1px solid var(--glass-border);
            border-radius: 999px;
            padding: 4px 14px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--indigo);
            backdrop-filter: blur(8px);
            margin-bottom: 12px;
        }
        .header-badge .dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--indigo);
            animation: pulse 2s infinite;
        }

        h1 {
            font-family: var(--font-display);
            font-size: clamp(1.4rem, 5vw, 1.9rem);
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.03em;
            line-height: 1.25;
        }
        h1 span {
            background: linear-gradient(90deg, var(--blue), var(--indigo));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .subtitle {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 6px;
            font-weight: 400;
        }

        /* Main Card */
        main {
            width: 100%;
            max-width: 580px;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: clamp(1.25rem, 5vw, 2rem);
            box-shadow: var(--glass-shadow), 0 2px 0 rgba(255,255,255,0.9) inset;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            position: relative;
            z-index: 2;
            animation: fadeUp 0.7s 0.15s ease both;
        }

        /* Section labels */
        .field-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        /* Input */
        .field-group { margin-bottom: 1.4rem; }

        input[type="text"] {
            width: 100%;
            padding: 11px 16px;
            background: rgba(255,255,255,0.8);
            border: 1.5px solid rgba(148,163,184,0.35);
            border-radius: 12px;
            font-family: var(--font-body);
            font-size: 0.9rem;
            color: var(--text-main);
            outline: none;
            transition: border 0.2s, box-shadow 0.2s, background 0.2s;
        }
        input[type="text"]::placeholder { color: #94a3b8; }
        input[type="text"]:focus {
            border-color: var(--blue);
            background: rgba(255,255,255,0.95);
            box-shadow: 0 0 0 3px rgba(14,165,233,0.15);
        }

        /* Radio pills */
        .radio-group {
            display: flex;
            gap: 10px;
            flex-direction: column;
        }
        .radio-pill { width: 100%; }
        .radio-pill input[type="radio"] { display: none; }
        .radio-pill label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            background: rgba(255,255,255,0.7);
            border: 1.5px solid rgba(148,163,184,0.3);
            border-radius: 14px;
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
            width: 100%;
            min-height: 48px;
        }
        .radio-pill label .emoji { font-size: 1.1rem; flex-shrink: 0; }
        .radio-pill input[type="radio"]:checked + label {
            background: linear-gradient(135deg, #e0f2fe, #ede9fe);
            border-color: var(--blue);
            color: var(--blue-dark);
            box-shadow: 0 0 0 3px rgba(14,165,233,0.12);
            font-weight: 600;
        }

        /* Text prompt box */
        .prompt-box {
            background: linear-gradient(135deg, rgba(224,242,254,0.6), rgba(237,233,254,0.4));
            border: 1px solid rgba(148,163,184,0.25);
            border-radius: 16px;
            padding: 1.2rem;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }
        .prompt-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
            background: linear-gradient(to bottom, var(--blue), var(--indigo));
            border-radius: 4px 0 0 4px;
        }
        .prompt-tag {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--amber-dark);
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 8px;
        }
        .prompt-tag::before { content: '✦'; font-size: 0.55rem; }
        #prompt_text {
            font-size: 0.93rem;
            font-weight: 400;
            color: #1e293b;
            line-height: 1.7;
            font-style: italic;
        }

        /* Recording section */
        .record-center {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            margin: 1.4rem 0;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255,255,255,0.75);
            border: 1px solid rgba(148,163,184,0.25);
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--text-muted);
            backdrop-filter: blur(8px);
            transition: all 0.3s;
        }
        .status-chip.recording {
            background: rgba(254,226,226,0.8);
            border-color: rgba(239,68,68,0.3);
            color: #dc2626;
        }
        .status-chip.done {
            background: rgba(209,250,229,0.8);
            border-color: rgba(16,185,129,0.3);
            color: #059669;
        }

        .btn-row {
            display: flex;
            gap: 10px;
            width: 100%;
        }

        button {
            font-family: var(--font-body);
            cursor: pointer;
            transition: all 0.2s;
        }

        #btn_start {
            flex: 1;
            background: linear-gradient(135deg, var(--blue), var(--indigo));
            color: white;
            border: none;
            padding: 13px 20px;
            border-radius: 14px;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(14,165,233,0.35);
            min-height: 50px;
        }
        #btn_start:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(14,165,233,0.45);
        }
        #btn_start:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        #btn_stop {
            flex: 1;
            background: rgba(255,255,255,0.75);
            border: 1.5px solid rgba(148,163,184,0.3);
            color: var(--text-muted);
            padding: 13px 20px;
            border-radius: 14px;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 50px;
        }
        #btn_stop:not(:disabled):hover {
            background: rgba(254,226,226,0.8);
            border-color: rgba(239,68,68,0.4);
            color: #dc2626;
            transform: translateY(-1px);
        }
        #btn_stop:disabled {
            cursor: not-allowed;
            opacity: 0.5;
        }

        /* Divider */
        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(148,163,184,0.25), transparent);
            margin: 1.2rem 0;
        }

        /* Audio preview */
        #audio_preview {
            width: 100%;
            border-radius: 10px;
            margin-top: 6px;
        }

        /* Upload button */
        #btn_upload {
            width: 100%;
            padding: 15px;
            border-radius: 14px;
            background: linear-gradient(135deg, #10b981, #0ea5e9);
            border: none;
            color: white;
            font-size: 0.97rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            box-shadow: 0 4px 18px rgba(16,185,129,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 54px;
        }
        #btn_upload:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(16,185,129,0.4);
        }
        #btn_upload:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            transform: none;
            background: #94a3b8;
            box-shadow: none;
        }

        /* Footer */
        footer {
            font-size: 0.72rem;
            color: var(--text-muted);
            text-align: center;
            animation: fadeUp 0.7s 0.3s ease both;
            position: relative;
            z-index: 2;
            padding: 0.5rem 1rem 0.5rem;
        }

        /* Mobile fine-tuning */
        @media (max-width: 400px) {
            body { padding: 1.5rem 0.875rem 1.5rem; }
            .header-badge { font-size: 0.62rem; padding: 4px 10px; }
            main { border-radius: 20px; }
            .prompt-box { padding: 1rem; }
            #prompt_text { font-size: 0.88rem; }
        }

        /* Animations */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }

        /* Ripple for record dot */
        .rec-dot {
            position: relative;
            width: 10px; height: 10px;
            display: inline-block;
        }
        .rec-dot-inner {
            width: 8px; height: 8px;
            background: #ef4444;
            border-radius: 50%;
            position: absolute;
            top: 1px; left: 1px;
        }
        .rec-dot-ring {
            display: none;
            width: 16px; height: 16px;
            border: 2px solid rgba(239,68,68,0.5);
            border-radius: 50%;
            position: absolute;
            top: -4px; left: -4px;
            animation: ripple 1.2s infinite;
        }
        .recording .rec-dot-ring { display: block; }
        @keyframes ripple {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(1.6); opacity: 0; }
        }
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
        <!-- Respondent Name -->
        <div class="field-group">
            <label class="field-label" for="respondent_name">Nama / Inisial Responden</label>
            <input type="text" id="respondent_name" placeholder="Contoh: Responden A">
        </div>

        <!-- Condition -->
        <div class="field-group">
            <label class="field-label">Kondisi Saat Ini</label>
            <div class="radio-group">
                <div class="radio-pill">
                    <input type="radio" name="condition" id="cond_fresh" value="tidak_lelah" checked>
                    <label for="cond_fresh">
                        <span class="emoji">✨</span> Tidak Lelah — Segar / Fokus
                    </label>
                </div>
                <div class="radio-pill">
                    <input type="radio" name="condition" id="cond_tired" value="lelah">
                    <label for="cond_tired">
                        <span class="emoji">😴</span> Lelah — Fisik / Beban Pikiran
                    </label>
                </div>
            </div>
        </div>

        <!-- Prompt Text -->
        <div class="prompt-box">
            <div class="prompt-tag">Teks yang Harus Dibaca</div>
            <p id="prompt_text">
                "Sistem, tolong tampilkan rekapitulasi data terbaru dari minggu ini. Saya perlu meninjau ulang metrik aktivitas sebelum memulai sesi tugas berikutnya. Pastikan semua pengaturan awal telah disimpan ke dalam basis data utama."
            </p>
        </div>

        <!-- Recording Controls -->
        <div class="record-center">
            <div id="status_record" class="status-chip">
                <span>⚪</span> Siap Merekam
            </div>

            <div class="btn-row">
                <button id="btn_start">
                    <span class="rec-dot"><span class="rec-dot-inner"></span><span class="rec-dot-ring"></span></span>
                    Mulai Rekam
                </button>
                <button id="btn_stop" disabled>
                    ⏹️ Selesai
                </button>
            </div>

            <audio id="audio_preview" controls class="hidden"></audio>
        </div>

        <div class="divider"></div>

        <button id="btn_upload" disabled>
            ☁️ Kirim Data Suara
        </button>
    </main>

    <footer>
        &copy; 2026 Tim Riset Deep Audio Learning &nbsp;·&nbsp; All Rights Reserved
    </footer>

    <script>
        let mediaRecorder;
        let audioChunks = [];
        let audioBlob;

        const btnStart = document.getElementById('btn_start');
        const btnStop = document.getElementById('btn_stop');
        const btnUpload = document.getElementById('btn_upload');
        const statusRecord = document.getElementById('status_record');
        const audioPreview = document.getElementById('audio_preview');

        btnStart.addEventListener('click', async () => {
            audioChunks = [];
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorder = new MediaRecorder(stream);
                mediaRecorder.start();

                statusRecord.innerHTML = '<span class="rec-dot" style="display:inline-block;width:10px;height:10px;position:relative"><span style="width:8px;height:8px;background:#ef4444;border-radius:50%;position:absolute;top:1px;left:1px;display:block"></span></span> Sedang Merekam…';
                statusRecord.className = 'status-chip recording';

                btnStart.disabled = true;
                btnStop.disabled = false;

                mediaRecorder.ondataavailable = event => {
                    audioChunks.push(event.data);
                };

                mediaRecorder.onstop = () => {
                    audioBlob = new Blob(audioChunks, { type: 'audio/wav' });
                    const audioUrl = URL.createObjectURL(audioBlob);
                    audioPreview.src = audioUrl;
                    audioPreview.classList.remove('hidden');

                    statusRecord.innerHTML = '✅ Selesai merekam — cek preview sebelum mengirim';
                    statusRecord.className = 'status-chip done';

                    btnUpload.disabled = false;
                };
            } catch (err) {
                alert("Izin microphone ditolak atau perangkat tidak ditemukan.");
            }
        });

        btnStop.addEventListener('click', () => {
            if (mediaRecorder && mediaRecorder.state !== "inactive") {
                mediaRecorder.stop();
                mediaRecorder.stream.getTracks().forEach(track => track.stop());
                btnStop.disabled = true;
                btnStart.disabled = false;
            }
        });

        btnUpload.addEventListener('click', async () => {
            const name = document.getElementById('respondent_name').value;
            const condition = document.querySelector('input[name="condition"]:checked').value;

            if (!name) {
                alert("Harap isi nama atau inisial terlebih dahulu!");
                return;
            }

            const formData = new FormData();
            formData.append('audio_data', audioBlob, `${name}_${condition}.wav`);
            formData.append('name', name);
            formData.append('condition', condition);
            formData.append('_token', '{{ csrf_token() }}');

            statusRecord.innerHTML = '⏳ Mengunggah data…';
            statusRecord.className = 'status-chip';

            try {
                const response = await fetch('/upload-audio', {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    alert("Data berhasil dikirim! Terima kasih atas partisipasinya.");
                    location.reload();
                } else {
                    alert("Gagal mengunggah audio. Cek koneksi atau pengaturan server.");
                }
            } catch (error) {
                console.error("Error:", error);
                alert("Terjadi kesalahan koneksi.");
            }
        });
    </script>
</body>
</html>