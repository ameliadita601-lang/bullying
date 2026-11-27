<?php
$videos = [
    [
        'id' => '6xIO5EUZk5g',
        'title' => 'Teman Baik Saling Menghargai',
        'description' => 'Belajar menghargai teman dan membangun pertemanan yang sehat.',
    ],
    [
        'id' => 'BF4hRjaLHNE',
        'title' => 'Kenali Perilaku Bullying',
        'description' => 'Kenali perilaku bullying agar kita tahu kapan harus mencari bantuan.',
    ],
    [
        'id' => 'rRFKxtMd--E',
        'title' => 'Berani Berkata Tidak',
        'description' => 'Belajar menetapkan batasan dengan berani dan tetap aman.',
    ],
    [
        'id' => '1UrOVHY6MeY',
        'title' => 'Ayo Bantu Teman',
        'description' => 'Cari tahu cara mendukung teman dan meminta bantuan orang dewasa.',
    ],
];

$selectedId = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : $videos[0]['id'];
$selectedVideo = $videos[0];
foreach ($videos as $video) {
    if ($video['id'] === $selectedId) {
        $selectedVideo = $video;
        break;
    }
}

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
    <meta name="description" content="Tonton video pembelajaran tentang pertemanan, bullying, dan cara membantu teman.">
    <title>Video Pembelajaran — Sahabat Tanpa Bullying</title>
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
        .title-banner {
            width: fit-content;
            max-width: 100%;
            margin: -4px auto 18px;
            padding: 10px 31px;
            border: 2px solid #f4b52f;
            border-radius: 12px 12px 18px 18px;
            background: linear-gradient(180deg, #ffe77a, #ffce4d);
            box-shadow: 0 4px 0 #edae28, inset 0 0 0 3px rgba(255,255,255,.25);
            text-align: center;
            transform: rotate(-1deg);
        }
        .title-banner h1 { margin: 0; font-size: clamp(22px, 3.2vw, 34px); line-height: 1.1; }
        .video-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.75fr) minmax(245px, .8fr);
            align-items: start;
            gap: 16px;
        }
        .player-card, .playlist {
            padding: 10px;
            border: 3px solid rgba(255,255,255,.95);
            border-radius: 20px;
            background: rgba(255,255,255,.78);
            box-shadow: var(--shadow);
        }
        .player-frame {
            position: relative;
            overflow: hidden;
            width: 100%;
            aspect-ratio: 16 / 9;
            border-radius: 13px;
            background: #15375e;
        }
        .player-frame iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
        .video-info { padding: 10px 5px 2px; }
        .video-info h2 { margin: 0 0 5px; font-size: clamp(18px, 2.3vw, 24px); }
        .video-info p { margin: 0; color: #41536d; font-size: 14px; line-height: 1.5; }
        .playlist h2 { margin: 2px 4px 10px; font-size: 18px; }
        .video-list { display: grid; gap: 7px; }
        .video-item {
            display: grid;
            grid-template-columns: 90px minmax(0, 1fr);
            align-items: center;
            gap: 10px;
            padding: 6px;
            border: 2px solid transparent;
            border-radius: 13px;
            background: rgba(235,247,255,.86);
            transition: transform .18s ease, background .18s ease;
        }
        .video-item:hover { transform: translateY(-2px); background: #e2f2ff; }
        .video-item.active { border-color: #1687f5; background: #e9f5ff; }
        .video-item img {
            display: block;
            width: 90px;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: 8px;
            background: #d7ebf7;
        }
        .video-item span { font-size: 13px; font-weight: 800; line-height: 1.25; }
        .bottom-link { display: flex; justify-content: flex-end; margin-top: 14px; }
        .bottom-link a {
            padding: 8px 14px;
            border: 2px solid #fff;
            border-radius: 25px;
            background: linear-gradient(180deg, #ffd95c, #ffb82e);
            box-shadow: 0 4px 0 #e99d1f;
            font-size: 13px;
            font-weight: 900;
        }
        @media (max-width: 760px) {
            .topbar { flex-wrap: wrap; justify-content: center; }
            .brand { margin-right: auto; }
            .profile { margin-left: auto; }
            .navigation { order: 3; width: 100%; justify-content: center; }
            .video-layout { grid-template-columns: minmax(0, 1fr); }
            .playlist { order: 2; }
            .video-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .video-item { grid-template-columns: 76px minmax(0, 1fr); }
            .video-item img { width: 76px; }
        }
        @media (max-width: 480px) {
            .page { padding-top: 10px; }
            .topbar, main { width: calc(100% - 24px); }
            .navigation { justify-content: flex-start; overflow-x: auto; }
            .nav-link { flex: 0 0 auto; padding: 7px 9px; font-size: 11px; }
            .nav-link:nth-child(3) { font-size: 0; gap: 0; }
            .nav-link:nth-child(3) .nav-icon { font-size: 15px; }
            .title-banner { margin-top: 4px; padding: 9px 16px; }
            .video-list { grid-template-columns: minmax(0, 1fr); }
            .video-item { grid-template-columns: 90px minmax(0, 1fr); }
            .video-item img { width: 90px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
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
            <a class="nav-link" href="index.php#beranda"><span class="nav-icon" aria-hidden="true">⌂</span><span>Beranda</span></a>
            <a class="nav-link" href="materi.php"><span class="nav-icon" aria-hidden="true">📖</span><span>Materi</span></a>
            <a class="nav-link active" href="video.php" aria-current="page"><span class="nav-icon" aria-hidden="true">▶</span><span>Video</span></a>
            <a class="nav-link" href="quiz.php"><span class="nav-icon" aria-hidden="true">☑</span><span>Kuis</span></a>
            <a class="nav-link" href="game.php"><span class="nav-icon" aria-hidden="true">🎮</span><span>Game</span></a>
        </nav>
        <a class="profile" href="index.php#profil" aria-label="Profil pengguna">👤</a>
    </header>

    <main>
        <a class="back-link" href="index.php#beranda"><span aria-hidden="true">‹</span> Kembali</a>
        <div class="title-banner"><h1>Video Pembelajaran</h1></div>

        <section class="video-layout" aria-label="Pemutar dan daftar video pembelajaran">
            <article class="player-card">
                <div class="player-frame">
                    <iframe
                        src="https://www.youtube-nocookie.com/embed/<?= e($selectedVideo['id']) ?>"
                        title="<?= e($selectedVideo['title']) ?>"
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen></iframe>
                </div>
                <div class="video-info">
                    <h2><?= e($selectedVideo['title']) ?></h2>
                    <p><?= e($selectedVideo['description']) ?></p>
                </div>
            </article>

            <aside class="playlist" aria-labelledby="playlist-title">
                <h2 id="playlist-title">Daftar Video</h2>
                <div class="video-list">
                    <?php foreach ($videos as $video): ?>
                        <a class="video-item<?= $video['id'] === $selectedVideo['id'] ? ' active' : '' ?>"
                           href="video.php?id=<?= e($video['id']) ?>"
                           <?= $video['id'] === $selectedVideo['id'] ? 'aria-current="true"' : '' ?>>
                            <img src="https://img.youtube.com/vi/<?= e($video['id']) ?>/hqdefault.jpg"
                                 alt="" loading="lazy">
                            <span><?= e($video['title']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </aside>
        </section>

        <div class="bottom-link"><a href="materi.php">Buka Materi <span aria-hidden="true">❯</span></a></div>
    </main>
</div>
</body>
</html>
