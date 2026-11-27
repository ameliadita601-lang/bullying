<?php
$topics = [
    [
        'slug' => 'apa-itu-bullying',
        'title' => 'Apa Itu Bullying?',
        'icon' => '🤔',
        'heading' => 'Pengertian Bullying',
        'description' => 'Bullying adalah tindakan menyakiti orang lain secara sengaja dan berulang. Biasanya ada ketimpangan kekuatan antara pelaku dan korban.',
        'remember' => 'Bullying bukan candaan. Jika membuat seseorang takut atau terluka, hentikan dan cari bantuan.',
        'color' => 'blue',
    ],
    [
        'slug' => 'bullying-fisik',
        'title' => 'Bullying Fisik',
        'icon' => '🤕',
        'heading' => 'Mengenali Bullying Fisik',
        'description' => 'Memukul, menendang, mendorong, mencubit, atau merusak barang milik orang lain termasuk bullying fisik.',
        'remember' => 'Utamakan keselamatan. Menjauh ke tempat aman dan beri tahu guru atau orang dewasa.',
        'color' => 'peach',
    ],
    [
        'slug' => 'bullying-verbal',
        'title' => 'Bullying Verbal',
        'icon' => '💬',
        'heading' => 'Kata-kata Bisa Menyakiti',
        'description' => 'Ejekan, hinaan, ancaman, atau panggilan yang merendahkan dapat menyakiti perasaan dan membuat seseorang takut.',
        'remember' => 'Pilih kata-kata yang sopan. Jika diejek, ceritakan kepada orang yang kamu percaya.',
        'color' => 'pink',
    ],
    [
        'slug' => 'bullying-sosial',
        'title' => 'Bullying Sosial',
        'icon' => '👥',
        'heading' => 'Menjaga Pertemanan',
        'description' => 'Mengucilkan, menyebarkan rumor, atau mengajak orang lain menjauhi seseorang termasuk bullying sosial.',
        'remember' => 'Ajak teman bergabung dan jangan ikut menyebarkan rumor. Bertemanlah dengan saling menghargai.',
        'color' => 'lavender',
    ],
    [
        'slug' => 'cyberbullying',
        'title' => 'Cyberbullying',
        'icon' => '📱',
        'heading' => 'Aman di Dunia Maya',
        'description' => 'Cyberbullying adalah perundungan melalui pesan, komentar, foto, atau unggahan di internet.',
        'remember' => 'Jangan membalas. Simpan bukti, blokir akun bila perlu, lalu laporkan kepada orang dewasa.',
        'color' => 'purple',
    ],
    [
        'slug' => 'dampak-bullying',
        'title' => 'Dampak Bullying',
        'icon' => '💙',
        'heading' => 'Dampak bagi Korban',
        'description' => 'Bullying dapat membuat seseorang sedih, takut, kehilangan percaya diri, sulit belajar, atau enggan ke sekolah.',
        'remember' => 'Dengarkan tanpa menyalahkan. Dukungan dari teman dan orang dewasa dapat membantu.',
        'color' => 'green',
    ],
    [
        'slug' => 'cara-mencegah-bullying',
        'title' => 'Cara Mencegah Bullying',
        'icon' => '🛡️',
        'heading' => 'Jadilah Teman yang Peduli',
        'description' => 'Jangan ikut mengejek atau menyebarkan pesan yang menyakiti. Perlakukan semua teman dengan hormat.',
        'remember' => 'Dukung teman dengan aman dan segera minta bantuan guru atau orang dewasa tepercaya.',
        'color' => 'yellow',
    ],
];

$currentIndex = 0;
if (isset($_GET['topik']) && is_string($_GET['topik'])) {
    foreach ($topics as $index => $topic) {
        if ($topic['slug'] === $_GET['topik']) {
            $currentIndex = $index;
            break;
        }
    }
}
$currentTopic = $topics[$currentIndex];
$previousTopic = $currentIndex > 0 ? $topics[$currentIndex - 1] : null;
$nextTopic = $currentIndex < count($topics) - 1 ? $topics[$currentIndex + 1] : null;
$compactIllustration = !in_array($currentTopic['slug'], ['apa-itu-bullying', 'cyberbullying'], true);

$navigation = [
    ['icon' => '⌂', 'label' => 'Beranda', 'href' => 'index.php#beranda', 'active' => false],
    ['icon' => '📖', 'label' => 'Materi', 'href' => 'materi.php', 'active' => true],
    ['icon' => '▶', 'label' => 'Video', 'href' => 'video.php', 'active' => false],
    ['icon' => '☑', 'label' => 'Kuis', 'href' => 'quiz.php', 'active' => false],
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
    <meta name="description" content="Pelajari jenis-jenis bullying dan cara mencegahnya bersama Sahabat Tanpa Bullying.">
    <title><?= e($currentTopic['title']) ?> — Sahabat Tanpa Bullying</title>
    <style>
        :root {
            --navy: #14386e;
            --blue: #1687f5;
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
        main { width: min(1030px, calc(100% - 36px)); margin: 14px auto 0; }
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
        .learning-layout {
            display: grid;
            grid-template-columns: minmax(230px, .7fr) minmax(0, 2fr);
            align-items: start;
            gap: 16px;
        }
        .topic-menu, .lesson-card {
            padding: 12px;
            border: 3px solid rgba(255,255,255,.96);
            border-radius: 22px;
            background: rgba(255,255,255,.8);
            box-shadow: var(--shadow);
        }
        .menu-title {
            margin: 0 0 10px;
            color: #76501d;
            font-size: 20px;
            text-align: center;
        }
        .topic-list { display: grid; gap: 8px; }
        .topic-link {
            display: flex;
            min-height: 48px;
            align-items: center;
            gap: 10px;
            padding: 7px 10px;
            border: 2px solid #c9e5ff;
            border-radius: 28px;
            background: linear-gradient(180deg, #fff, #edf7ff);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.2;
            transition: transform .18s ease, border-color .18s ease;
        }
        .topic-link:hover { transform: translateX(2px); border-color: #1687f5; }
        .topic-link.active {
            border-color: #ed4e8a;
            background: linear-gradient(180deg, #fff, #ffe5ef);
            box-shadow: inset 0 0 0 2px rgba(237,78,138,.12);
        }
        .topic-link-icon { flex: 0 0 30px; font-size: 23px; text-align: center; }
        .lesson-header {
            width: fit-content;
            max-width: 100%;
            margin: 0 auto 13px;
            padding: 10px 25px;
            border: 3px solid #ff9fbd;
            border-radius: 22px 22px 17px 17px;
            background: linear-gradient(180deg, #ff8fb2, #f65b91);
            box-shadow: 0 4px 0 #d94177, inset 0 0 0 3px rgba(255,255,255,.25);
            color: #fff;
            text-align: center;
            transform: rotate(-.5deg);
        }
        .lesson-header h1 { margin: 0; font-size: clamp(23px, 3.2vw, 36px); line-height: 1.1; text-shadow: 0 2px 0 rgba(128,28,75,.3); }
        .lesson-card {
            display: grid;
            grid-template-columns: minmax(180px, .9fr) minmax(0, 1.1fr);
            align-items: stretch;
            gap: 14px;
            padding: 14px;
        }
        .lesson-illustration {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 290px;
            padding: 8px;
            overflow: hidden;
            border: 2px dashed #c5b7f4;
            border-radius: 24px;
            background:
                radial-gradient(circle at 20% 75%, #a9df78 0 13%, transparent 13.5%),
                radial-gradient(circle at 78% 80%, #b9e889 0 14%, transparent 14.5%),
                linear-gradient(145deg, #f1eaff, #dceeff);
        }
        .lesson-card.compact-illustration .lesson-illustration {
            align-self: start;
            height: clamp(220px, 32vw, 320px);
            min-height: 0;
        }
        .lesson-card.peach .lesson-illustration { background: linear-gradient(145deg, #ffdab7, #fff0dc); }
        .lesson-card.pink .lesson-illustration { background: linear-gradient(145deg, #ffd8e4, #fff0f4); }
        .lesson-card.lavender .lesson-illustration { background: linear-gradient(145deg, #e2d5ff, #f3edff); }
        .lesson-card.purple .lesson-illustration { background: linear-gradient(145deg, #d6d4ff, #efedff); }
        .lesson-card.green .lesson-illustration { background: linear-gradient(145deg, #cff4d0, #efffea); }
        .lesson-card.yellow .lesson-illustration { background: linear-gradient(145deg, #ffecad, #fff8df); }
        .student-art {
            display: block;
            width: 100%;
            height: 100%;
            max-height: 100%;
            filter: drop-shadow(0 5px 4px rgba(34,69,105,.12));
        }
        .art-student, .art-peer, .art-heart { display: none; }
        .art-girl {
            transform-box: fill-box;
            transform-origin: center bottom;
            animation: art-breathe 3.2s ease-in-out infinite;
        }
        .art-thought {
            transform-box: fill-box;
            transform-origin: center;
            animation: art-worry 2.8s ease-in-out infinite;
        }
        .art-alert {
            transform-box: fill-box;
            transform-origin: center bottom;
            animation: art-alert 1.8s ease-in-out infinite;
        }
        @keyframes art-breathe { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(2px); } }
        @keyframes art-worry { 0%, 100% { transform: rotate(-2deg); } 50% { transform: rotate(3deg); } }
        @keyframes art-alert { 0%, 100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-5px) scale(1.06); } }
        .lesson-copy { display: flex; flex-direction: column; gap: 12px; }
        .lesson-section {
            padding: 14px 16px;
            border: 2px dashed #f2a4c1;
            border-radius: 20px;
            background: linear-gradient(145deg, #fff, #fff0f6);
        }
        .lesson-section h2 { margin: 0 0 8px; color: #c52e68; font-size: 20px; }
        .lesson-section p { margin: 0; color: #183966; font-size: 16px; font-weight: 700; line-height: 1.55; }
        .remember {
            border-color: #f2c65d;
            background: linear-gradient(145deg, #fff8d9, #ffefb5);
        }
        .remember h2 { color: #80530a; }
        .lesson-controls {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 10px;
            margin-top: 15px;
        }
        .step-button {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border: 2px solid #fff;
            border-radius: 26px;
            color: #fff;
            background: linear-gradient(180deg, #39a5ff, #0874e8);
            box-shadow: 0 4px 0 #075ac0;
            font-size: 14px;
            font-weight: 900;
            transition: transform .18s ease;
        }
        .step-button:hover { transform: translateY(-2px); }
        .step-button.next { justify-self: end; background: linear-gradient(180deg, #ff71a2, #e93475); box-shadow: 0 4px 0 #bd245c; }
        .step-button.disabled {
            border-color: #edf2f7;
            color: #8c9caf;
            background: #dce5ed;
            box-shadow: 0 3px 0 #c6d2de;
        }
        .step-indicator { display: flex; align-items: center; justify-content: center; gap: 7px; }
        .step-dot {
            display: block;
            width: 13px;
            height: 13px;
            border-radius: 50%;
            background: #bcc7d4;
        }
        .step-dot.active { width: 17px; height: 17px; background: #ed4e8a; }
        .lesson-count { margin: 9px 0 0; color: #41536d; font-size: 12px; font-weight: 800; text-align: center; }
        .help-note {
            margin-top: 14px;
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
        .video-link {
            display: inline-flex;
            margin-top: 10px;
            padding: 8px 13px;
            border: 2px solid #fff;
            border-radius: 24px;
            background: linear-gradient(180deg, #ffd95c, #ffb82e);
            box-shadow: 0 3px 0 #e99d1f;
            font-size: 13px;
            font-weight: 900;
        }
        @media (max-width: 760px) {
            .topbar { flex-wrap: wrap; justify-content: center; }
            .brand { margin-right: auto; }
            .profile { margin-left: auto; }
            .navigation { order: 3; width: 100%; justify-content: center; }
            .nav-link { padding-inline: 9px; }
            .learning-layout { grid-template-columns: minmax(0, 1fr); }
            .topic-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .topic-link { min-height: 44px; padding: 6px 8px; font-size: 12px; }
            .topic-link-icon { flex-basis: 25px; font-size: 20px; }
            .lesson-card { grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); }
            .lesson-illustration { min-height: 250px; }
            .lesson-card.compact-illustration .lesson-illustration { height: clamp(220px, 40vw, 300px); }
            .lesson-section { padding: 12px; }
            .lesson-section p { font-size: 14px; }
        }
        @media (max-width: 480px) {
            .page { padding-top: 10px; }
            .topbar, main { width: calc(100% - 24px); }
            .navigation { justify-content: flex-start; overflow-x: auto; }
            .nav-link { flex: 0 0 auto; padding: 7px 9px; font-size: 11px; }
            .nav-link:nth-child(3) { font-size: 0; gap: 0; }
            .nav-link:nth-child(3) .nav-icon { font-size: 15px; }
            .topic-list { grid-template-columns: minmax(0, 1fr); }
            .lesson-card { grid-template-columns: minmax(0, 1fr); }
            .lesson-illustration { min-height: 190px; }
            .lesson-header { padding: 9px 15px; }
            .lesson-section h2 { font-size: 18px; }
            .lesson-section p { font-size: 14px; }
            .lesson-controls { grid-template-columns: 1fr 1fr; }
            .step-indicator { grid-column: 1 / -1; grid-row: 1; }
            .step-button { grid-row: 2; padding-inline: 10px; font-size: 12px; }
            .step-button.next { grid-column: 2; }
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
        <section class="learning-layout" aria-label="Materi pembelajaran bullying">
            <aside class="topic-menu" aria-labelledby="menu-title">
                <h2 class="menu-title" id="menu-title">Daftar Materi</h2>
                <nav class="topic-list" aria-label="Pilih materi">
                    <?php foreach ($topics as $index => $topic): ?>
                        <a class="topic-link<?= $index === $currentIndex ? ' active' : '' ?>"
                           href="materi.php?topik=<?= e($topic['slug']) ?>"
                           <?= $index === $currentIndex ? 'aria-current="page"' : '' ?>>
                            <span class="topic-link-icon" aria-hidden="true"><?= e($topic['icon']) ?></span>
                            <span><?= e($topic['title']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </aside>

            <div class="lesson-area">
                <header class="lesson-header">
                    <h1><?= e($currentTopic['title']) ?></h1>
                </header>
                <article class="lesson-card <?= e($currentTopic['color']) ?><?= $compactIllustration ? ' compact-illustration' : '' ?>">
                    <div class="lesson-illustration" role="img" aria-label="Ilustrasi <?= e($currentTopic['title']) ?>">
                        <svg class="student-art" viewBox="0 0 520 430" aria-hidden="true" focusable="false">
                            <defs>
                                <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0" stop-color="#f8f2ff"/>
                                    <stop offset="1" stop-color="#d9efff"/>
                                </linearGradient>
                                <linearGradient id="shirt" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#fff"/>
                                    <stop offset="1" stop-color="#c9e8ff"/>
                                </linearGradient>
                                <linearGradient id="skirt" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#ff6379"/>
                                    <stop offset="1" stop-color="#d92f57"/>
                                </linearGradient>
                            </defs>
                            <rect x="7" y="7" width="506" height="416" rx="34" fill="url(#sky)"/>
                            <circle cx="433" cy="79" r="36" fill="#ffe17e"/>
                            <path d="M58 93c-24 0-35-28-15-43 8-24 45-25 56-3 25-8 43 19 29 38-9 12-23 8-70 8z" fill="#fff" opacity=".8"/>
                            <path d="M357 123c-20 0-29-24-12-36 7-20 38-21 47-3 21-7 36 16 24 31-8 11-20 8-59 8z" fill="#fff" opacity=".72"/>
                            <path d="M14 334c82-28 132-11 195 2 78 17 169-24 297 0v80H14z" fill="#9bd76b"/>
                            <path d="M14 370c96-23 177 10 263 1 77-8 147-21 229-5v57H14z" fill="#78c95b"/>
                            <g fill="#fff" opacity=".68">
                                <circle cx="73" cy="352" r="5"/><circle cx="85" cy="346" r="4"/><circle cx="96" cy="354" r="5"/>
                                <circle cx="409" cy="374" r="5"/><circle cx="421" cy="367" r="4"/><circle cx="432" cy="375" r="5"/>
                            </g>
                            <g fill="#756f98" opacity=".24">
                                <circle cx="71" cy="207" r="25"/><path d="M42 234q29-20 58 0l17 91H28z"/>
                                <circle cx="454" cy="220" r="23"/><path d="M428 245q26-18 52 0l17 78h-86z"/>
                            </g>
                            <g class="art-student">
                                <path d="M114 309q6-38 30-45h77q24 12 27 48l-4 30H119z" fill="url(#shirt)" stroke="#527ca9" stroke-width="4"/>
                                <path d="M136 333q46 10 91-1l-9 45q-39 18-75 0z" fill="url(#skirt)" stroke="#a62f49" stroke-width="4"/>
                                <path d="M153 371l-8 31q-1 11 19 11h30q10-2 2-12l-20-30z" fill="#f3c7a8"/>
                                <path d="M202 371l12 28q6 11 23 9l26-4q10-4-1-12l-35-25z" fill="#f3c7a8"/>
                                <path d="M155 403q17 4 41-1l11 9q4 8-6 10h-53q-10-4 7-18zM227 400q16 4 29-1l13 8q5 8-7 11h-45q-10-4 10-18z" fill="#34415e"/>
                                <path d="M131 268q-19 19-17 42l28 22q16-10 23-25z" fill="#f1b895"/>
                                <path d="M195 266q26 0 39 22l-21 22q-24-5-36-25z" fill="#f1b895"/>
                                <path d="M113 155q-11-46 29-68 53-26 91 13 27 27 10 81l-11 74q-20 20-91 4-36-18-28-104z" fill="#4a2d32"/>
                                <ellipse cx="168" cy="156" rx="51" ry="61" fill="#f4c6a5"/>
                                <path d="M116 142q-10-52 35-68 62-19 94 28 8 13 3 39l-15-23q-35 5-65-17-20 29-51 33z" fill="#4a2d32"/>
                                <path d="M134 152q9-8 18 0M180 152q9-8 18 0" fill="none" stroke="#573a3a" stroke-width="5" stroke-linecap="round"/>
                                <path d="M145 179q12-9 23 0" fill="none" stroke="#9c4e55" stroke-width="4" stroke-linecap="round"/>
                                <path d="M139 171l-7 13M194 171l7 13" stroke="#8acbe8" stroke-width="4" stroke-linecap="round"/>
                                <path d="M145 215q24-8 44 3" fill="none" stroke="#db9f86" stroke-width="5" stroke-linecap="round"/>
                            </g>
                            <g class="art-peer">
                                <path d="M326 264q7-31 31-38h60q25 11 29 44l-3 54H328z" fill="url(#shirt)" stroke="#527ca9" stroke-width="4"/>
                                <path d="M351 271l18 11 13-11-4 43h-23z" fill="#e84953"/>
                                <path d="M340 315h81l-7 60q-29 12-69 0z" fill="#4d65a2" stroke="#35477c" stroke-width="4"/>
                                <path d="M355 371l-2 35h24l10-35M400 371l8 35h23l-5-42" fill="#f1b895"/>
                                <path d="M352 400q16 5 27 0l5 13q0 7-10 7h-31q-8-4 9-20zM409 400q14 6 24 1l9 12q1 7-10 8h-30q-7-5 7-21z" fill="#34415e"/>
                                <path class="art-offer" d="M339 272q-27-4-48-25l-26-22q-8-8 0-15 8-7 17 1l35 18q-8-12-2-17 7-6 14 2l26 28z" fill="#f1b895" stroke="#d29378" stroke-width="3"/>
                                <path d="M347 225q-9-44 18-68 34-28 70 0 19 16 15 50l-9 25q-36 17-83 0z" fill="#543632"/>
                                <ellipse cx="393" cy="176" rx="43" ry="50" fill="#f1bd98"/>
                                <path d="M350 164q2-48 45-56 44-4 58 37l-4 29q-17-4-26-24-28 17-72 9z" fill="#543632"/>
                                <path d="M371 177q7-6 13 0M401 177q7-6 13 0" fill="none" stroke="#573a3a" stroke-width="4" stroke-linecap="round"/>
                                <path d="M380 197q14 14 28-1" fill="none" stroke="#a34952" stroke-width="4" stroke-linecap="round"/>
                                <path d="M371 160q7-5 13-1M401 159q7-4 13 1" fill="none" stroke="#543632" stroke-width="4" stroke-linecap="round"/>
                            </g>
                            <g class="art-heart" fill="#f45d91">
                                <path d="M273 149c-17-16-40 8 0 37 40-29 17-53 0-37z"/>
                            </g>
                            <path d="M22 182q25-52 83-47 34-40 89-11 38-42 92-8 57-40 111 1 77-12 99 53v157H22z" fill="#cdbbf2" opacity=".8"/>
                            <g fill="#716b91" opacity=".92">
                                <circle cx="73" cy="214" r="31"/>
                                <path d="M39 248q34-24 68 0l17 87H25z"/>
                                <circle cx="442" cy="204" r="32"/>
                                <path d="M406 240q36-25 72 0l20 96h-112z"/>
                                <circle cx="355" cy="255" r="24"/>
                                <path d="M327 284q28-20 56 0l13 53h-81z"/>
                            </g>
                            <g fill="none" stroke="#e8dcff" stroke-width="5" stroke-linecap="round">
                                <path d="M59 214q7-6 14 0m18 0q7-6 14 0m-38 17q14 12 28 0"/>
                                <path d="M426 204q7-6 14 0m18 0q7-6 14 0m-37 18q14 12 28 0"/>
                            </g>
                            <g class="art-thought" fill="none" stroke="#352a3c" stroke-width="5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M77 91q-17-12-5-26 10-13 22-4 4-20 23-14 17 6 8 22 17-4 19 10 2 15-15 17 6 14-7 20-12 6-20-8-15 10-23-3-7-11 4-18-14-1-6-12z"/>
                                <path d="M127 121q13 4 17 15m5 7q9 2 12 10"/>
                            </g>
                            <g class="art-alert" fill="#f4518c">
                                <path d="M386 69q2-9 10-7 8 2 5 10l-10 27q-3 7-9 4-5-2-3-9z"/>
                                <path d="M422 80q5-8 12-3 7 4 1 11l-18 21q-5 6-10 1-4-4 1-10z"/>
                                <circle cx="391" cy="111" r="5"/>
                                <circle cx="411" cy="121" r="5"/>
                            </g>
                            <g class="art-girl">
                                <path d="M155 168q-18-80 35-113 59-36 111 5 42 32 27 112l-10 108q-28 33-133 11-40-17-30-123z" fill="#4a2d2a"/>
                                <ellipse cx="227" cy="165" rx="60" ry="72" fill="#f4c5a5"/>
                                <path d="M166 151q-8-71 46-94 63-26 106 23 16 19 10 62l-17-19q-37 14-73-4-20-10-34-27-9 38-37 59z" fill="#4a2d2a"/>
                                <path d="M167 145q-18 58-13 124l-5 49q-30-17-32-53l8-112q6-38 38-55zM286 117q35 12 41 54l-9 118q-14 29-34 34l9-80-17-83z" fill="#4a2d2a"/>
                                <path d="M195 174q10 8 21 0m25 0q11 8 22 0" fill="none" stroke="#483331" stroke-width="5" stroke-linecap="round"/>
                                <path d="M202 202q12-8 24 0m16 0q12-8 24 0" fill="none" stroke="#493432" stroke-width="4" stroke-linecap="round"/>
                                <path d="M216 222q11-7 22 1" fill="none" stroke="#a64d51" stroke-width="5" stroke-linecap="round"/>
                                <path d="M202 204l-5 12m68-12 5 12" fill="none" stroke="#8acbe8" stroke-width="4" stroke-linecap="round"/>
                                <path d="M164 272q-26-13-41 13l-17 63q34 20 74 1l17-55z" fill="url(#shirt)" stroke="#9bb7d1" stroke-width="4"/>
                                <path d="M273 264q28-8 44 17l26 58q-35 25-77 8l-22-52z" fill="url(#shirt)" stroke="#9bb7d1" stroke-width="4"/>
                                <path d="M146 318q49-26 117-6l31 47q-68 44-157 11z" fill="url(#skirt)" stroke="#ae314c" stroke-width="5"/>
                                <path d="M180 349q-7 25 11 43l67 7q30-8 47-31l-16-29q-31 22-64 8z" fill="#f2bc9e" stroke="#d99a7c" stroke-width="4"/>
                                <path d="M199 368q-16 12-12 31l20 14 47 2q15-9-1-19l-16-23zM271 371q-15 12-9 31l24 12 49 0q14-9-4-19l-27-26z" fill="#f2bc9e"/>
                                <path d="M198 401q31 8 52 1l17 16q6 10-10 13h-64q-15-8 5-30zM285 402q29 8 52-1l19 15q6 11-11 14h-64q-15-8 4-28z" fill="#383448" stroke="#29283a" stroke-width="4"/>
                                <path d="M163 292q35 1 70 28 19 15 34 3 10-9-2-18l-42-34q-21-19-47-8z" fill="#f2bc9e" stroke="#d99a7c" stroke-width="4"/>
                                <path d="M294 286q-35 0-65 27-16 15-31 3-10-9 1-18l38-34q20-18 45-8z" fill="#f2bc9e" stroke="#d99a7c" stroke-width="4"/>
                                <path d="M169 112q-9-15 6-26 13 3 14 17-2 12-12 18z" fill="#ed7292"/>
                            </g>
                        </svg>
                    </div>
                    <div class="lesson-copy">
                        <section class="lesson-section" aria-labelledby="lesson-heading">
                            <h2 id="lesson-heading"><?= e($currentTopic['heading']) ?></h2>
                            <p><?= e($currentTopic['description']) ?></p>
                        </section>
                        <section class="lesson-section remember" aria-labelledby="remember-heading">
                            <h2 id="remember-heading">⭐ Ingat Ya!</h2>
                            <p><?= e($currentTopic['remember']) ?></p>
                        </section>
                    </div>
                </article>

                <nav class="lesson-controls" aria-label="Navigasi antar materi">
                    <?php if ($previousTopic !== null): ?>
                        <a class="step-button" href="materi.php?topik=<?= e($previousTopic['slug']) ?>">
                            <span aria-hidden="true">←</span> Sebelumnya
                        </a>
                    <?php else: ?>
                        <span class="step-button disabled" aria-disabled="true"><span aria-hidden="true">←</span> Sebelumnya</span>
                    <?php endif; ?>

                    <div class="step-indicator" aria-label="Pilih urutan materi">
                        <?php foreach ($topics as $index => $topic): ?>
                            <a class="step-dot<?= $index === $currentIndex ? ' active' : '' ?>"
                               href="materi.php?topik=<?= e($topic['slug']) ?>"
                               aria-label="Materi <?= $index + 1 ?>: <?= e($topic['title']) ?>"
                               <?= $index === $currentIndex ? 'aria-current="step"' : '' ?>></a>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($nextTopic !== null): ?>
                        <a class="step-button next" href="materi.php?topik=<?= e($nextTopic['slug']) ?>">
                            Selanjutnya <span aria-hidden="true">→</span>
                        </a>
                    <?php else: ?>
                        <span class="step-button next disabled" aria-disabled="true">Selanjutnya <span aria-hidden="true">→</span></span>
                    <?php endif; ?>
                </nav>
                <p class="lesson-count">Materi <?= $currentIndex + 1 ?> dari <?= count($topics) ?></p>

                <aside class="help-note" aria-label="Cara mencari bantuan">
                    <strong>Butuh bantuan?</strong>
                    Ceritakan kepada guru, orang tua, atau orang dewasa yang kamu percaya. Kamu tidak harus menghadapinya sendirian.
                </aside>
                <a class="video-link" href="video.php">Lanjut belajar lewat video <span aria-hidden="true">▶</span></a>
            </div>
        </section>
    </main>
</div>
</body>
</html>
