<?php
$questions = [
    [
        'question' => 'Apa yang dimaksud dengan bullying?',
        'options' => [
            'Mengajak teman belajar bersama',
            'Menyakiti orang lain dengan sengaja dan berulang',
            'Memberi hadiah kepada teman',
            'Membantu teman yang kesulitan',
        ],
        'answer' => 1,
        'explanation' => 'Bullying adalah tindakan menyakiti yang dilakukan dengan sengaja dan berulang, biasanya disertai ketimpangan kekuatan.',
    ],
    [
        'question' => 'Manakah contoh bullying fisik?',
        'options' => [
            'Mengucapkan terima kasih',
            'Mendorong teman hingga terjatuh',
            'Mengajak teman bermain',
            'Meminjamkan alat tulis',
        ],
        'answer' => 1,
        'explanation' => 'Mendorong, memukul, atau merusak barang dapat menjadi bullying fisik.',
    ],
    [
        'question' => 'Apa contoh bullying verbal?',
        'options' => [
            'Mengejek dan memanggil teman dengan sebutan yang menyakitkan',
            'Menyapa teman dengan ramah',
            'Bertanya dengan sopan',
            'Memuji hasil karya teman',
        ],
        'answer' => 0,
        'explanation' => 'Ejekan, hinaan, dan ancaman adalah contoh perilaku verbal yang dapat menyakiti.',
    ],
    [
        'question' => 'Perilaku mana yang termasuk bullying sosial?',
        'options' => [
            'Membagi bekal dengan teman',
            'Bergiliran saat bermain',
            'Mengucilkan teman dan menyebarkan rumor',
            'Mendengarkan pendapat teman',
        ],
        'answer' => 2,
        'explanation' => 'Mengucilkan dan menyebarkan rumor dapat merusak hubungan sosial seseorang.',
    ],
    [
        'question' => 'Apa yang dimaksud dengan cyberbullying?',
        'options' => [
            'Belajar menggunakan komputer',
            'Mengirim pesan atau unggahan yang menghina melalui internet',
            'Bermain gim bersama teman',
            'Mencari informasi untuk tugas sekolah',
        ],
        'answer' => 1,
        'explanation' => 'Cyberbullying adalah perundungan yang terjadi melalui pesan, komentar, foto, atau unggahan digital.',
    ],
    [
        'question' => 'Kamu melihat teman diejek. Apa yang sebaiknya dilakukan?',
        'options' => [
            'Ikut mengejek agar dianggap keren',
            'Merekam lalu menyebarkan videonya',
            'Mendukung teman dengan aman dan memberi tahu orang dewasa',
            'Membalas dengan kekerasan',
        ],
        'answer' => 2,
        'explanation' => 'Dukung teman dengan aman dan mintalah bantuan guru atau orang dewasa tepercaya.',
    ],
    [
        'question' => 'Jika mengalami bullying, tindakan aman apa yang dapat kamu lakukan?',
        'options' => [
            'Menyimpan semuanya sendiri',
            'Pergi ke tempat aman dan bercerita kepada orang dewasa tepercaya',
            'Membalas dengan tindakan yang sama',
            'Berhenti berteman dengan semua orang',
        ],
        'answer' => 1,
        'explanation' => 'Keselamatan adalah hal utama. Ceritakan kejadian kepada guru, orang tua, atau orang dewasa yang dipercaya.',
    ],
    [
        'question' => 'Apa yang sebaiknya dilakukan saat menerima pesan cyberbullying?',
        'options' => [
            'Meneruskan pesan itu ke banyak orang',
            'Membalas dengan hinaan',
            'Menyimpan bukti, memblokir bila perlu, dan melapor',
            'Menghapus bukti lalu membiarkannya',
        ],
        'answer' => 2,
        'explanation' => 'Jangan ikut menyebarkan pesan. Simpan bukti dan laporkan kepada orang dewasa tepercaya.',
    ],
    [
        'question' => 'Apa dampak yang mungkin dirasakan korban bullying?',
        'options' => [
            'Selalu merasa senang',
            'Tidak pernah merasa takut',
            'Makin mudah berkonsentrasi',
            'Merasa sedih, takut, atau sulit belajar',
        ],
        'answer' => 3,
        'explanation' => 'Bullying dapat memengaruhi perasaan, rasa aman, dan kegiatan belajar seseorang.',
    ],
    [
        'question' => 'Bagaimana cara ikut mencegah bullying di sekolah?',
        'options' => [
            'Diam saja saat teman disakiti',
            'Menghargai teman, tidak ikut mengejek, dan meminta bantuan',
            'Membuat julukan untuk teman',
            'Menyebarkan rumor agar semua tahu',
        ],
        'answer' => 1,
        'explanation' => 'Sikap saling menghargai, mendukung teman, dan melapor membantu menciptakan lingkungan aman.',
    ],
];

$navigation = [
    ['icon' => '⌂', 'label' => 'Beranda', 'href' => 'index.php#beranda', 'active' => false],
    ['icon' => '📖', 'label' => 'Materi', 'href' => 'materi.php', 'active' => false],
    ['icon' => '▶', 'label' => 'Video', 'href' => 'video.php', 'active' => false],
    ['icon' => '☑', 'label' => 'Kuis', 'href' => 'quiz.php', 'active' => true],
    ['icon' => '🎮', 'label' => 'Game', 'href' => 'game.php', 'active' => false],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Uji pemahaman tentang bullying melalui kuis interaktif Sahabat Tanpa Bullying.">
    <title>Kuis Interaktif — Sahabat Tanpa Bullying</title>
    <style>
        :root {
            --navy: #14386e;
            --blue: #1687f5;
            --pink: #ed4385;
            --shadow: 0 5px 0 rgba(26, 85, 151, .12), 0 9px 20px rgba(34, 96, 145, .12);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            color: var(--navy);
            font-family: "Trebuchet MS", "Arial Rounded MT Bold", Arial, sans-serif;
            background:
                radial-gradient(ellipse at 2% 72%, rgba(116, 200, 80, .7) 0 5%, transparent 5.2%),
                radial-gradient(ellipse at 98% 73%, rgba(116, 200, 80, .65) 0 6%, transparent 6.2%),
                linear-gradient(180deg, #70ccff 0, #b8e9ff 43%, #e8faff 77%, #d7f4bd 100%);
        }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        .page { min-height: 100vh; padding: 14px 0 24px; }
        .topbar {
            display: flex;
            width: min(1120px, calc(100% - 36px));
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 0 auto;
        }
        .brand {
            display: flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 8px;
            padding: 6px 13px 6px 7px;
            border: 2px solid rgba(255,255,255,.9);
            border-radius: 40px;
            background: rgba(255,255,255,.82);
            box-shadow: var(--shadow);
            font-size: 13px;
            font-weight: 900;
            line-height: 1.05;
        }
        .brand-mark {
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border: 2px solid #3374c2;
            border-radius: 43%;
            background: linear-gradient(145deg, #fff, #bce7ff);
            font-size: 23px;
        }
        .navigation {
            display: flex;
            align-items: center;
            gap: 3px;
            padding: 5px;
            border: 2px solid rgba(255,255,255,.9);
            border-radius: 32px;
            background: rgba(255,255,255,.82);
            box-shadow: var(--shadow);
        }
        .nav-link {
            display: inline-flex;
            min-height: 34px;
            align-items: center;
            gap: 5px;
            padding: 7px 10px;
            border-radius: 24px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            transition: background .18s ease, transform .18s ease;
        }
        .nav-link:hover { transform: translateY(-1px); background: #e5f4ff; }
        .nav-link.active {
            color: #fff;
            background: linear-gradient(180deg, #36a5ff, #0874e8);
            box-shadow: 0 2px 0 #075ac0;
        }
        .nav-icon { font-size: 15px; }
        .profile {
            display: grid;
            width: 40px;
            height: 40px;
            flex: 0 0 auto;
            place-items: center;
            border: 2px solid #fff;
            border-radius: 50%;
            background: #e5f6ff;
            box-shadow: var(--shadow);
            font-size: 21px;
        }
        main { width: min(1080px, calc(100% - 36px)); margin: 14px auto 0; }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border: 2px solid rgba(255,255,255,.9);
            border-radius: 24px;
            background: rgba(255,255,255,.85);
            box-shadow: 0 3px 0 rgba(26,85,151,.1);
            font-size: 13px;
            font-weight: 800;
        }
        .page-heading {
            width: fit-content;
            max-width: 100%;
            margin: -4px auto 16px;
            padding: 10px 31px;
            border: 2px solid #f4b52f;
            border-radius: 12px 12px 18px 18px;
            background: linear-gradient(180deg, #ffe77a, #ffce4d);
            box-shadow: 0 4px 0 #edae28, inset 0 0 0 3px rgba(255,255,255,.25);
            text-align: center;
            transform: rotate(-1deg);
        }
        .page-heading h1 { margin: 0; color: #a92c65; font-size: clamp(25px, 4vw, 40px); line-height: 1.1; }
        .page-heading p { margin: 6px 0 0; font-size: 14px; font-weight: 800; }
        .quiz-layout {
            display: grid;
            grid-template-columns: minmax(190px, .58fr) minmax(0, 1.7fr);
            align-items: start;
            gap: 15px;
        }
        .cheer-panel, .quiz-card {
            border: 3px solid rgba(255,255,255,.96);
            border-radius: 25px;
            background: rgba(255,255,255,.83);
            box-shadow: var(--shadow);
        }
        .cheer-panel {
            position: relative;
            display: flex;
            min-height: 390px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 20px;
            background: linear-gradient(160deg, #e1f4ff, #d5f1c1);
            text-align: center;
        }
        .cheer-panel::before, .cheer-panel::after {
            position: absolute;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: rgba(255,255,255,.42);
            content: "";
        }
        .cheer-panel::before { top: -55px; left: -45px; }
        .cheer-panel::after { right: -55px; bottom: -50px; }
        .speech {
            position: relative;
            z-index: 1;
            padding: 13px 17px;
            border: 2px solid #f296bc;
            border-radius: 28px;
            background: #fff;
            color: #9e2760;
            font-size: 21px;
            font-weight: 900;
        }
        .mascot { position: relative; z-index: 1; margin: 24px 0 10px; font-size: clamp(78px, 11vw, 126px); line-height: 1; }
        .mascot::after {
            position: absolute;
            right: -10px;
            bottom: 1px;
            content: "🛡️";
            font-size: 36px;
            animation: float 2.8s ease-in-out infinite;
        }
        .cheer-panel p { position: relative; z-index: 1; margin: 0; color: #304b70; font-size: 14px; font-weight: 800; line-height: 1.45; }
        .quiz-main { min-width: 0; }
        .score-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: fit-content;
            min-height: 50px;
            margin: 0 auto 12px;
            padding: 7px 19px;
            border: 3px solid #fff;
            border-radius: 28px;
            background: linear-gradient(180deg, #ff8fb2, #f25490);
            box-shadow: 0 4px 0 #d94177;
            color: #fff;
            font-size: 17px;
            font-weight: 900;
        }
        .score-row strong { min-width: 28px; color: #fff5a8; font-size: 25px; text-align: center; }
        .score-row .score-label { font-size: 15px; }
        .quiz-card { padding: clamp(14px, 2.4vw, 24px); }
        .question-meta { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
        .question-number {
            flex: 0 0 auto;
            padding: 7px 14px;
            border: 2px solid #ff77a5;
            border-radius: 25px;
            color: #fff;
            background: linear-gradient(180deg, #ff5b99, #e83277);
            font-size: 14px;
            font-weight: 900;
        }
        .question-dots { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 6px; }
        .question-dot { width: 13px; height: 13px; border-radius: 50%; background: #c2cbd5; }
        .question-dot.current { width: 17px; height: 17px; background: #ed4385; }
        .question-dot.answered { background: #55b94c; }
        .question-card h2 { margin: 0 0 18px; font-size: clamp(20px, 2.5vw, 29px); line-height: 1.28; }
        .answer-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .answer-option {
            display: flex;
            min-height: 70px;
            align-items: center;
            gap: 12px;
            padding: 10px 13px;
            border: 2px solid #b9d1ff;
            border-radius: 23px;
            color: #14386e;
            background: linear-gradient(145deg, #fff, #f5f7ff);
            cursor: pointer;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.35;
            text-align: left;
            transition: transform .16s ease, border-color .16s ease, background .16s ease;
        }
        .answer-option:hover { transform: translateY(-2px); border-color: #708ff0; }
        .answer-letter {
            display: grid;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            place-items: center;
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(180deg, #ff5c9b, #e92d77);
            font-size: 18px;
            font-weight: 900;
        }
        .answer-option.correct { border-color: #53b84d; background: #e9ffe4; }
        .answer-option.correct .answer-letter { background: linear-gradient(180deg, #70cf57, #319e3c); }
        .answer-option.incorrect { border-color: #f06c72; background: #fff0ef; }
        .answer-option.incorrect .answer-letter { background: linear-gradient(180deg, #fa7777, #df404b); }
        .answer-option:focus-visible, .step-button:focus-visible, .restart-button:focus-visible {
            outline: 3px solid #14386e;
            outline-offset: 3px;
        }
        .feedback {
            min-height: 47px;
            margin-top: 13px;
            padding: 10px 13px;
            border: 2px solid transparent;
            border-radius: 14px;
            color: #344d6c;
            font-size: 14px;
            font-weight: 800;
            line-height: 1.45;
        }
        .feedback:empty { visibility: hidden; }
        .feedback.correct { border-color: #a5db96; background: #effbe9; color: #287333; }
        .feedback.incorrect { border-color: #f2b1ad; background: #fff1ef; color: #9e3b39; }
        .quiz-controls { display: flex; justify-content: space-between; gap: 12px; margin-top: 10px; }
        .step-button, .restart-button {
            display: inline-flex;
            min-height: 43px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 17px;
            border: 2px solid #fff;
            border-radius: 26px;
            color: #fff;
            background: linear-gradient(180deg, #39a5ff, #0874e8);
            box-shadow: 0 4px 0 #075ac0;
            cursor: pointer;
            font-size: 14px;
            font-weight: 900;
            transition: transform .18s ease, opacity .18s ease;
        }
        .step-button:hover:not(:disabled), .restart-button:hover { transform: translateY(-2px); }
        .step-button.next, .restart-button { background: linear-gradient(180deg, #ff71a2, #e93475); box-shadow: 0 4px 0 #bd245c; }
        .step-button:disabled { cursor: not-allowed; opacity: .48; }
        .result-panel { padding: 20px 10px; text-align: center; }
        .result-panel[hidden], .question-content[hidden] { display: none; }
        .result-icon { margin: 0 0 8px; font-size: 62px; }
        .result-panel h2 { margin: 0 0 8px; font-size: clamp(24px, 4vw, 34px); }
        .result-panel p { margin: 0 auto 18px; max-width: 480px; color: #41536d; font-size: 16px; font-weight: 700; line-height: 1.5; }
        .help-note {
            margin-top: 13px;
            padding: 10px 13px;
            border: 2px solid rgba(255,255,255,.95);
            border-radius: 14px;
            background: rgba(255,255,255,.82);
            box-shadow: 0 3px 0 rgba(26,85,151,.1);
            color: #304b70;
            font-size: 12px;
            line-height: 1.45;
        }
        .help-note strong { color: #14386e; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        @media (max-width: 760px) {
            .topbar { flex-wrap: wrap; justify-content: center; }
            .brand { margin-right: auto; }
            .profile { margin-left: auto; }
            .navigation { order: 3; width: 100%; justify-content: center; }
            .quiz-layout { grid-template-columns: minmax(0, 1fr); }
            .quiz-main { order: 1; }
            .cheer-panel { order: 2; min-height: 210px; }
            .mascot { margin: 12px 0; font-size: 75px; }
            .mascot::after { font-size: 28px; }
        }
        @media (max-width: 480px) {
            .page { padding-top: 10px; }
            .topbar, main { width: calc(100% - 24px); }
            .navigation { justify-content: flex-start; overflow-x: auto; }
            .nav-link { flex: 0 0 auto; padding: 7px 9px; font-size: 11px; }
            .nav-link:nth-child(3) { font-size: 0; gap: 0; }
            .nav-link:nth-child(3) .nav-icon { font-size: 15px; }
            .page-heading { margin-top: 4px; padding: 9px 16px; }
            .page-heading p { font-size: 12px; }
            .question-meta { align-items: flex-start; flex-direction: column; }
            .question-dots { justify-content: flex-start; }
            .answer-list { grid-template-columns: minmax(0, 1fr); }
            .answer-option { min-height: 58px; border-radius: 18px; }
            .score-row { margin-bottom: 10px; }
            .step-button { padding-inline: 12px; font-size: 12px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; }
        }
    </style>
</head>
<body>
<div class="page">
    <header class="topbar">
        <a class="brand" href="index.php#beranda" aria-label="Sahabat Tanpa Bullying, beranda">
            <span class="brand-mark" aria-hidden="true">🛡️</span>
            <span>Sahabat<br>Tanpa Bullying</span>
        </a>
        <nav class="navigation" aria-label="Navigasi utama">
            <?php foreach ($navigation as $item): ?>
                <a class="nav-link<?= $item['active'] ? ' active' : '' ?>" href="<?= e($item['href']) ?>"<?= $item['active'] ? ' aria-current="page"' : '' ?>>
                    <span class="nav-icon" aria-hidden="true"><?= e($item['icon']) ?></span>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <a class="profile" href="index.php#profil" aria-label="Profil pengguna">👤</a>
    </header>

    <main>
        <a class="back-link" href="index.php#beranda"><span aria-hidden="true">‹</span> Kembali</a>
        <div class="page-heading">
            <h1>Kuis Interaktif</h1>
            <p>Yuk, uji pengetahuanmu tentang bullying!</p>
        </div>

        <section class="quiz-layout" aria-label="Kuis tentang bullying">
            <aside class="cheer-panel">
                <div class="speech">Semangat ya! 💗</div>
                <div class="mascot" aria-hidden="true">👧🏻</div>
                <p>Baca soalnya dengan teliti.<br>Kamu pasti bisa!</p>
            </aside>

            <div class="quiz-main">
                <div class="score-row" aria-label="Skor saat ini" aria-live="polite">
                    <span aria-hidden="true">⭐</span>
                    <span class="score-label">Skor:</span>
                    <strong id="score-value">0</strong>
                    <span>/ <?= count($questions) ?></span>
                </div>

                <section class="quiz-card">
                    <div class="question-content" id="question-content">
                        <div class="question-meta">
                            <span class="question-number" id="question-number">Soal 1 dari <?= count($questions) ?></span>
                            <div class="question-dots" id="question-dots" aria-label="Progres kuis"></div>
                        </div>
                        <div class="question-card">
                            <h2 id="question-text"></h2>
                            <div class="answer-list" id="answer-list"></div>
                            <div class="feedback" id="feedback" role="status" aria-live="polite"></div>
                        </div>
                        <nav class="quiz-controls" aria-label="Navigasi soal">
                            <button class="step-button" id="previous-button" type="button">← Sebelumnya</button>
                            <button class="step-button next" id="next-button" type="button" disabled>Selanjutnya →</button>
                        </nav>
                    </div>

                    <div class="result-panel" id="result-panel" hidden>
                        <div class="result-icon" aria-hidden="true">🏆</div>
                        <h2 id="result-title">Kuis selesai!</h2>
                        <p id="result-message"></p>
                        <button class="restart-button" id="restart-button" type="button">Ulangi Kuis</button>
                    </div>
                </section>

                <aside class="help-note">
                    <strong>Ingat:</strong> jika kamu atau teman mengalami bullying, ceritakan kepada guru atau orang dewasa tepercaya.
                </aside>
            </div>
        </section>
    </main>
</div>

<script id="quiz-data" type="application/json"><?= json_encode($questions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?></script>
<script>
    const questions = JSON.parse(document.getElementById('quiz-data').textContent);
    const answers = Array(questions.length).fill(null);
    const letters = ['A', 'B', 'C', 'D'];
    let questionIndex = 0;

    const scoreValue = document.getElementById('score-value');
    const questionNumber = document.getElementById('question-number');
    const questionText = document.getElementById('question-text');
    const answerList = document.getElementById('answer-list');
    const feedback = document.getElementById('feedback');
    const questionDots = document.getElementById('question-dots');
    const previousButton = document.getElementById('previous-button');
    const nextButton = document.getElementById('next-button');
    const questionContent = document.getElementById('question-content');
    const resultPanel = document.getElementById('result-panel');

    function currentScore() {
        return answers.reduce((score, answer, index) => score + (answer === questions[index].answer ? 1 : 0), 0);
    }

    function renderDots() {
        questionDots.replaceChildren();
        questions.forEach((question, index) => {
            const dot = document.createElement('span');
            dot.className = 'question-dot';
            if (index === questionIndex) dot.classList.add('current');
            if (answers[index] !== null) dot.classList.add('answered');
            dot.setAttribute('aria-label', `Soal ${index + 1}${answers[index] !== null ? ', sudah dijawab' : ''}`);
            questionDots.appendChild(dot);
        });
    }

    function renderFeedback(question) {
        const selectedAnswer = answers[questionIndex];
        feedback.className = 'feedback';
        feedback.textContent = '';
        if (selectedAnswer === null) return;

        if (selectedAnswer === question.answer) {
            feedback.classList.add('correct');
            feedback.textContent = `Benar! ${question.explanation}`;
        } else {
            feedback.classList.add('incorrect');
            feedback.textContent = `Belum tepat. Jawaban yang benar: ${letters[question.answer]}. ${question.explanation}`;
        }
    }

    function renderQuestion() {
        const question = questions[questionIndex];
        questionNumber.textContent = `Soal ${questionIndex + 1} dari ${questions.length}`;
        questionText.textContent = question.question;
        scoreValue.textContent = String(currentScore());
        answerList.replaceChildren();

        question.options.forEach((option, optionIndex) => {
            const button = document.createElement('button');
            const letter = document.createElement('span');
            const text = document.createElement('span');
            button.type = 'button';
            button.className = 'answer-option';
            button.setAttribute('aria-pressed', String(answers[questionIndex] === optionIndex));
            letter.className = 'answer-letter';
            letter.textContent = letters[optionIndex];
            text.textContent = option;
            button.append(letter, text);

            if (answers[questionIndex] !== null && optionIndex === question.answer) {
                button.classList.add('correct');
            } else if (answers[questionIndex] === optionIndex) {
                button.classList.add('incorrect');
            }

            button.addEventListener('click', () => {
                answers[questionIndex] = optionIndex;
                renderQuestion();
            });
            answerList.appendChild(button);
        });

        renderFeedback(question);
        renderDots();
        previousButton.disabled = questionIndex === 0;
        nextButton.disabled = answers[questionIndex] === null;
        nextButton.textContent = questionIndex === questions.length - 1 ? 'Lihat Hasil →' : 'Selanjutnya →';
    }

    function showResults() {
        const score = currentScore();
        const percentage = Math.round((score / questions.length) * 100);
        questionContent.hidden = true;
        resultPanel.hidden = false;
        scoreValue.textContent = String(score);
        document.getElementById('result-title').textContent = `Skormu ${score} dari ${questions.length}!`;
        document.getElementById('result-message').textContent = percentage >= 80
            ? 'Hebat! Kamu sudah memahami cara mengenali dan mencegah bullying.'
            : 'Terima kasih sudah mencoba. Yuk, pelajari lagi materi dan video agar makin paham.';
    }

    previousButton.addEventListener('click', () => {
        if (questionIndex > 0) {
            questionIndex -= 1;
            renderQuestion();
        }
    });

    nextButton.addEventListener('click', () => {
        if (answers[questionIndex] === null) return;
        if (questionIndex === questions.length - 1) {
            showResults();
            return;
        }
        questionIndex += 1;
        renderQuestion();
    });

    document.getElementById('restart-button').addEventListener('click', () => {
        answers.fill(null);
        questionIndex = 0;
        resultPanel.hidden = true;
        questionContent.hidden = false;
        renderQuestion();
    });

    renderQuestion();
</script>
</body>
</html>
