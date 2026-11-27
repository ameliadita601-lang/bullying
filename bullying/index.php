<?php
$features = [
    [
        'icon' => '📖',
        'title' => 'Materi',
        'description' => 'Kenali bullying lebih dalam!',
        'color' => 'blue',
        'id' => 'materi',
        'href' => 'materi.php',
    ],
    [
        'icon' => '🎬',
        'title' => 'Video Pembelajaran',
        'description' => 'Tonton cerita edukatifnya!',
        'color' => 'pink',
        'id' => 'video',
        'href' => 'video.php',
    ],
    [
        'icon' => '🏆',
        'title' => 'Kuis Interaktif',
        'description' => 'Uji pemahamanmu di sini!',
        'color' => 'green',
        'id' => 'kuis',
        'href' => 'quiz.php',
    ],
    [
        'icon' => '🎮',
        'title' => 'Game',
        'description' => 'Belajar sambil bermain!',
        'color' => 'purple',
        'id' => 'game',
        'href' => 'game.php',
    ],
];

$navigation = [
    ['icon' => '⌂', 'label' => 'Beranda', 'href' => '#beranda', 'active' => true],
    ['icon' => '📖', 'label' => 'Materi', 'href' => 'materi.php', 'active' => false],
    ['icon' => '▶', 'label' => 'Video Pembelajaran', 'href' => 'video.php', 'active' => false],
    ['icon' => '☑', 'label' => 'Kuis Interaktif', 'href' => 'quiz.php', 'active' => false],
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
    <meta name="description" content="Belajar mengenal dan mencegah bullying untuk mewujudkan sekolah yang aman dan nyaman.">
    <title>Sahabat Tanpa Bullying — Beranda</title>
    <style>
        :root {
            --navy: #10366f;
            --blue: #1687f5;
            --sky: #80d5ff;
            --white: #fff;
            --shadow: 0 7px 0 rgba(26, 85, 151, .13), 0 12px 25px rgba(34, 96, 145, .14);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            min-width: 320px;
            color: var(--navy);
            font-family: "Trebuchet MS", "Arial Rounded MT Bold", Arial, sans-serif;
            background:
                radial-gradient(ellipse at 10% 12%, rgba(255,255,255,.9) 0 5%, transparent 5.2%),
                radial-gradient(ellipse at 94% 18%, rgba(255,255,255,.75) 0 5%, transparent 5.2%),
                linear-gradient(180deg, #70ccff 0%, #c9efff 45%, #e8faff 68%, #b9e877 68.2%, #fff0a1 100%);
        }

        a { color: inherit; text-decoration: none; }

        .page {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
            isolation: isolate;
        }

        .page::before,
        .page::after {
            position: absolute;
            z-index: -1;
            bottom: 0;
            width: 35%;
            height: 28%;
            content: "";
            background: radial-gradient(ellipse at bottom, #72c84f 0 42%, transparent 43%);
            opacity: .8;
        }
        .page::before { left: -12%; }
        .page::after { right: -12%; transform: scaleX(-1); }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            width: min(1320px, calc(100% - 44px));
            margin: 16px auto 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 0 0 auto;
            padding: 8px 18px 8px 10px;
            border: 2px solid rgba(255,255,255,.82);
            border-radius: 48px;
            background: rgba(255,255,255,.78);
            box-shadow: var(--shadow);
            font-weight: 900;
            line-height: 1.05;
        }

        .brand-mark {
            display: grid;
            width: 58px;
            height: 58px;
            place-items: center;
            border: 3px solid #3374c2;
            border-radius: 44% 44% 48% 48%;
            background: linear-gradient(145deg, #fff, #bce7ff);
            font-size: 32px;
            transform: rotate(-5deg);
        }

        .brand-name { font-size: 17px; }

        .navigation {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px;
            border: 2px solid rgba(255,255,255,.85);
            border-radius: 40px;
            background: rgba(255,255,255,.76);
            box-shadow: var(--shadow);
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 15px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
            transition: transform .18s ease, background .18s ease;
        }
        .nav-link:hover { transform: translateY(-2px); background: #e5f4ff; }
        .nav-link.active {
            color: var(--white);
            background: linear-gradient(180deg, #36a5ff, #0874e8);
            box-shadow: 0 3px 0 #075ac0;
        }
        .nav-icon { font-size: 19px; }

        .profile {
            display: grid;
            flex: 0 0 auto;
            width: 52px;
            height: 52px;
            place-items: center;
            border: 2px solid rgba(255,255,255,.9);
            border-radius: 50%;
            background: #e5f6ff;
            box-shadow: var(--shadow);
            font-size: 27px;
        }

        main {
            width: min(1320px, calc(100% - 44px));
            margin: 18px auto 0;
        }

        .hero {
            position: relative;
            display: grid;
            min-height: 400px;
            grid-template-columns: 1fr 1.1fr;
            align-items: center;
            padding: 22px 4.5% 10px;
        }

        .hero-copy { position: relative; z-index: 2; max-width: 600px; }

        .hero h1 {
            margin: 0;
            color: #0e3471;
            font-size: clamp(42px, 5.1vw, 72px);
            font-weight: 1000;
            letter-spacing: -2px;
            line-height: .98;
            text-shadow: 0 3px 0 #fff, 2px 5px 0 rgba(255,255,255,.9);
        }

        .hero h1 span {
            display: block;
            margin-top: 7px;
            color: #ec3e62;
        }

        .hero-intro {
            display: inline-block;
            max-width: 470px;
            margin: 20px 0 17px;
            padding: 11px 25px;
            border: 2px solid #f5b52b;
            border-radius: 28px;
            background: #ffda61;
            box-shadow: 0 4px 0 #f2ad22, inset 0 0 0 3px rgba(255,255,255,.25);
            font-size: clamp(16px, 1.8vw, 22px);
            font-weight: 900;
            line-height: 1.15;
            text-align: center;
            transform: rotate(-1deg);
        }

        .primary-button {
            display: inline-flex;
            align-items: center;
            gap: 13px;
            padding: 13px 25px;
            border: 3px solid #fff;
            border-radius: 40px;
            color: #fff;
            background: linear-gradient(180deg, #37a6ff, #0874ec);
            box-shadow: 0 5px 0 #0759bd, 0 8px 15px rgba(24,105,203,.22);
            font-size: 19px;
            font-weight: 900;
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .primary-button:hover { transform: translateY(-3px); box-shadow: 0 8px 0 #0759bd, 0 12px 18px rgba(24,105,203,.22); }
        .play-icon { font-size: 23px; }

        .scene {
            position: relative;
            align-self: stretch;
            min-height: 370px;
        }

        .school {
            position: absolute;
            top: 4%;
            right: 7%;
            width: 75%;
            height: 52%;
            border: 5px solid #d87b55;
            border-radius: 7px 7px 2px 2px;
            background: linear-gradient(#f7c77f 0 26%, #ffdda0 27% 100%);
            box-shadow: 0 8px 0 rgba(122,82,61,.2);
        }
        .school::before {
            position: absolute;
            top: -38px;
            left: -5%;
            width: 110%;
            height: 45px;
            border: 5px solid #d86f67;
            background: repeating-linear-gradient(165deg, #f47e78 0 13px, #e96968 14px 18px);
            clip-path: polygon(8% 0, 92% 0, 100% 100%, 0 100%);
            content: "";
        }
        .school::after {
            position: absolute;
            top: -60px;
            left: 39%;
            width: 22%;
            height: 60px;
            border: 5px solid #d86f67;
            border-bottom: 0;
            background: #ffdda0;
            clip-path: polygon(50% 0, 100% 50%, 100% 100%, 0 100%, 0 50%);
            content: "";
        }
        .school-windows {
            position: absolute;
            top: 38%;
            left: 7%;
            display: grid;
            width: 86%;
            height: 40%;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
        }
        .school-windows i {
            border: 3px solid #bf694b;
            background: linear-gradient(90deg, transparent 46%, #fff 47% 53%, transparent 54%), linear-gradient(transparent 46%, #fff 47% 53%, transparent 54%), #59b8ec;
        }
        .clock {
            position: absolute;
            z-index: 1;
            top: -6px;
            left: 46%;
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 3px solid #68a4d5;
            border-radius: 50%;
            background: #fff;
            font-size: 20px;
        }

        .kids {
            position: absolute;
            right: 0;
            bottom: -3px;
            left: 0;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: clamp(0px, 1.4vw, 18px);
        }
        .kid {
            position: relative;
            display: flex;
            width: clamp(88px, 12vw, 150px);
            height: clamp(210px, 24vw, 295px);
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            filter: drop-shadow(0 5px 2px rgba(33,67,103,.18));
        }
        .kid:nth-child(2), .kid:nth-child(4) { height: clamp(195px, 22vw, 270px); }
        .kid .face { z-index: 2; font-size: clamp(67px, 8.3vw, 102px); line-height: 1; }
        .kid .body {
            position: relative;
            width: 74%;
            height: 43%;
            margin-top: -1px;
            border: 3px solid #527ca9;
            border-radius: 25px 25px 8px 8px;
            background: linear-gradient(90deg, #e9f4ff, #fff 40% 72%, #e2effd);
        }
        .kid .body::before {
            position: absolute;
            top: 13px;
            left: 46%;
            width: 13px;
            height: 52%;
            background: #e63945;
            clip-path: polygon(20% 0, 80% 0, 100% 17%, 50% 100%, 0 17%);
            content: "";
        }
        .kid .body::after {
            position: absolute;
            bottom: -39%;
            left: -4px;
            width: calc(100% + 8px);
            height: 44%;
            border: 2px solid #a62f37;
            border-radius: 2px 2px 12px 12px;
            background: repeating-linear-gradient(90deg, #e83d45 0 17px, #cf303b 18px 20px);
            content: "";
        }
        .kid:nth-child(2) .body::after { background: repeating-linear-gradient(90deg, #6746b0 0 17px, #553898 18px 20px); }
        .kid:nth-child(3) .face { filter: hue-rotate(320deg); }
        .kid:nth-child(4) .face { filter: hue-rotate(12deg); }
        .kid:nth-child(1) { transform: rotate(-4deg); }
        .kid:nth-child(2) { z-index: 1; }
        .kid:nth-child(3) { z-index: 2; transform: rotate(2deg); }
        .kid:nth-child(4) { transform: rotate(4deg); }
        .backpack {
            position: absolute;
            top: 43%;
            left: 4%;
            width: 24%;
            height: 38%;
            border: 3px solid #1e5590;
            border-radius: 18px;
            background: #2388c8;
            transform: rotate(-8deg);
        }

        .feature-grid {
            position: relative;
            z-index: 3;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-top: -2px;
        }

        .feature-card {
            display: flex;
            min-height: 158px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px 15px;
            border: 4px solid rgba(255,255,255,.95);
            border-radius: 28px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform .18s ease;
        }
        .feature-card:hover { transform: translateY(-5px) rotate(-.5deg); }
        .feature-card.blue { background: linear-gradient(145deg, #d6efff, #a9d8ff); }
        .feature-card.pink { background: linear-gradient(145deg, #ffe1e7, #ffc7d0); }
        .feature-card.green { background: linear-gradient(145deg, #e1ffd3, #bfeea8); }
        .feature-card.purple { background: linear-gradient(145deg, #eee0ff, #d4bcff); }
        .feature-icon { margin-bottom: 3px; font-size: 49px; line-height: 1; }
        .feature-card h2 { margin: 3px 0 2px; font-size: 20px; line-height: 1.05; }
        .feature-card p { margin: 3px 0 0; color: #354765; font-size: 15px; line-height: 1.15; }

        .closing-note {
            width: fit-content;
            max-width: 100%;
            margin: 22px auto 28px;
            padding: 12px 34px;
            border: 2px solid #f6b82c;
            border-radius: 40px;
            background: #ffdf71;
            box-shadow: 0 4px 0 #f1ae26, inset 0 0 0 3px rgba(255,255,255,.27);
            font-size: clamp(16px, 2vw, 22px);
            font-weight: 900;
            text-align: center;
            transform: rotate(-.4deg);
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        @media (max-width: 980px) {
            .topbar { flex-wrap: wrap; justify-content: center; }
            .brand { margin-right: auto; }
            .profile { margin-left: auto; }
            .navigation { order: 3; width: 100%; overflow-x: auto; justify-content: flex-start; }
            .nav-link { padding: 10px 13px; }
            .hero { min-height: 360px; grid-template-columns: .95fr 1.05fr; padding-inline: 1%; }
            .scene { min-height: 330px; }
            .feature-grid { gap: 10px; }
            .feature-card { min-height: 145px; padding-inline: 8px; }
        }

        @media (max-width: 680px) {
            .topbar, main { width: min(100% - 24px, 500px); }
            .topbar { margin-top: 12px; }
            .brand { padding: 6px 12px 6px 7px; }
            .brand-mark { width: 45px; height: 45px; font-size: 25px; }
            .brand-name { font-size: 14px; }
            .profile { width: 46px; height: 46px; }
            .navigation { gap: 2px; padding: 5px; }
            .nav-link { gap: 5px; padding: 9px 11px; font-size: 12px; }
            .nav-icon { font-size: 16px; }
            main { margin-top: 8px; }
            .hero { display: flex; min-height: 0; flex-direction: column; align-items: stretch; padding: 24px 7px 0; }
            .hero-copy { text-align: center; }
            .hero h1 { font-size: clamp(38px, 10vw, 56px); letter-spacing: -1.5px; }
            .hero-intro { margin-top: 15px; }
            .primary-button { padding: 11px 21px; font-size: 17px; }
            .scene { min-height: 275px; margin-top: 8px; }
            .school { top: 13%; right: 8%; width: 80%; height: 49%; }
            .school::before { top: -30px; height: 36px; }
            .school::after { top: -45px; height: 45px; }
            .kids { bottom: 1px; }
            .kid { width: 22%; height: 205px; }
            .kid:nth-child(2), .kid:nth-child(4) { height: 190px; }
            .kid .face { font-size: clamp(57px, 15vw, 77px); }
            .kid .body { width: 77%; }
            .feature-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .feature-card { min-height: 145px; border-radius: 22px; }
            .feature-icon { font-size: 43px; }
            .feature-card h2 { font-size: 17px; }
            .feature-card p { font-size: 13px; }
            .closing-note { margin: 19px auto 24px; padding: 11px 18px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
<div class="page" id="beranda">
    <header class="topbar">
        <a class="brand" href="#beranda" aria-label="Sahabat Tanpa Bullying, beranda">
            <span class="brand-mark" aria-hidden="true">🛡️</span>
            <span class="brand-name">Sahabat<br>Tanpa Bullying</span>
        </a>

        <nav class="navigation" aria-label="Navigasi utama">
            <?php foreach ($navigation as $item): ?>
                <a class="nav-link<?= $item['active'] ? ' active' : '' ?>" href="<?= e($item['href']) ?>">
                    <span class="nav-icon" aria-hidden="true"><?= e($item['icon']) ?></span>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <a class="profile" href="#profil" aria-label="Profil pengguna">👤</a>
    </header>

    <main>
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-copy">
                <h1 id="hero-title">Yuk, Ciptakan<br>Sekolah yang <span>Aman dan Nyaman!</span></h1>
                <p class="hero-intro">Belajar mengenal dan mencegah bullying bersama kita!</p>
                <a class="primary-button" href="materi.php">
                    <span class="play-icon" aria-hidden="true">▶</span>
                    <span>Mulai Belajar</span>
                    <span aria-hidden="true">❯</span>
                </a>
            </div>

            <div class="scene" aria-hidden="true">
                <div class="school">
                    <span class="clock">◷</span>
                    <div class="school-windows"><i></i><i></i><i></i><i></i><i></i></div>
                </div>
                <div class="kids">
                    <span class="backpack"></span>
                    <div class="kid"><span class="face">👦🏻</span><span class="body"></span></div>
                    <div class="kid"><span class="face">👧🏻</span><span class="body"></span></div>
                    <div class="kid"><span class="face">👧🏽</span><span class="body"></span></div>
                    <div class="kid"><span class="face">👦🏽</span><span class="body"></span></div>
                </div>
            </div>
        </section>

        <section class="feature-grid" aria-label="Pilihan aktivitas belajar">
            <?php foreach ($features as $feature): ?>
                <a class="feature-card <?= e($feature['color']) ?>" id="<?= e($feature['id']) ?>" href="<?= e($feature['href']) ?>">
                    <span class="feature-icon" aria-hidden="true"><?= e($feature['icon']) ?></span>
                    <h2><?= e($feature['title']) ?></h2>
                    <p><?= e($feature['description']) ?></p>
                </a>
            <?php endforeach; ?>
        </section>

        <p class="closing-note">Bersama kita wujudkan sekolah bebas bullying!</p>
    </main>
</div>
</body>
</html>
