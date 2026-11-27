<?php
$games = [
    [
        'kind' => 'choice',
        'mode' => 'Tebak Gambar',
        'icon' => '🖼️',
        'title' => 'Tebak gambar: Apa yang terjadi?',
        'instruction' => 'Perhatikan petunjuk gambar, lalu tebak situasinya.',
        'visual' => '🧒🏻　😟　💬',
        'prompt' => 'Teman diejek sampai terlihat sedih. Perilaku apakah ini?',
        'options' => ['Bullying verbal', 'Mengajak bermain', 'Memberi semangat', 'Bercanda yang disukai semua'],
        'answer' => 0,
        'explanation' => 'Ejekan yang menyakiti, terutama jika berulang, termasuk bullying verbal.',
    ],
    [
        'kind' => 'choice',
        'mode' => 'Tebak Gambar',
        'icon' => '🖼️',
        'title' => 'Tebak gambar: Pesan di ponsel',
        'instruction' => 'Lihat petunjuk gambar dan pilih nama perilakunya.',
        'visual' => '📱　💬　😢',
        'prompt' => 'Seseorang menerima komentar jahat di internet. Apa namanya?',
        'options' => ['Bermain daring', 'Cyberbullying', 'Belajar online', 'Mengirim kabar baik'],
        'answer' => 1,
        'explanation' => 'Perundungan melalui pesan atau komentar internet disebut cyberbullying.',
    ],
    [
        'kind' => 'choice',
        'mode' => 'Tebak Gambar',
        'icon' => '🖼️',
        'title' => 'Tebak Gambar: Tidak diajak',
        'instruction' => 'Amati gambar sederhana ini. Sikap apa yang perlu dihentikan?',
        'visual' => '👥　🚫　🧒🏽',
        'prompt' => 'Sekelompok anak sengaja tidak mengajak seorang teman. Ini contoh apa?',
        'options' => ['Bullying sosial', 'Kerja kelompok', 'Bermain bersama', 'Saling membantu'],
        'answer' => 0,
        'explanation' => 'Mengucilkan seseorang dengan sengaja dapat menjadi bullying sosial.',
    ],
    [
        'kind' => 'choice',
        'mode' => 'Tebak Gambar',
        'icon' => '🖼️',
        'title' => 'Tebak gambar: Dorongan',
        'instruction' => 'Pilih tindakan yang paling sesuai dengan petunjuk gambar.',
        'visual' => '🧒🏻　✋　🧒🏼',
        'prompt' => 'Mendorong teman hingga kesakitan termasuk jenis bullying apa?',
        'options' => ['Bullying fisik', 'Bullying sosial', 'Cyberbullying', 'Bantuan kepada teman'],
        'answer' => 0,
        'explanation' => 'Mendorong, memukul, atau menyakiti tubuh termasuk bullying fisik.',
    ],
    [
        'kind' => 'choice',
        'mode' => 'Tebak Gambar',
        'icon' => '🖼️',
        'title' => 'Tebak gambar: Teman saling mendukung',
        'instruction' => 'Tebak pesan baik yang ditunjukkan gambar.',
        'visual' => '🧒🏻　🤝　🧒🏽',
        'prompt' => 'Apa sikap yang ditunjukkan dua teman ini?',
        'options' => ['Saling membantu dan menghargai', 'Mengucilkan teman', 'Menyebarkan rumor', 'Mengejek teman'],
        'answer' => 0,
        'explanation' => 'Mendukung dan menghargai teman membantu menciptakan lingkungan aman.',
    ],
    [
        'kind' => 'choice',
        'mode' => 'Pilih Aksi',
        'icon' => '🧭',
        'title' => 'Misi: Teman diejek',
        'instruction' => 'Pilih tindakan aman yang bisa kamu lakukan.',
        'visual' => '👀　🧒🏻　💬',
        'prompt' => 'Kamu melihat teman diejek. Apa tindakan terbaik?',
        'options' => ['Ikut tertawa', 'Dukung teman dengan aman dan beri tahu guru', 'Merekam lalu menyebarkan', 'Membalas dengan kekerasan'],
        'answer' => 1,
        'explanation' => 'Dukung teman tanpa membahayakan diri, lalu minta bantuan orang dewasa.',
    ],
    [
        'kind' => 'choice',
        'mode' => 'Pilih Aksi',
        'icon' => '🧭',
        'title' => 'Misi: Pesan menyakitkan',
        'instruction' => 'Pikirkan langkah yang aman di dunia maya.',
        'visual' => '📱　😟　🛡️',
        'prompt' => 'Kamu menerima pesan yang menghina teman. Apa yang sebaiknya dilakukan?',
        'options' => ['Teruskan ke semua grup', 'Balas dengan hinaan', 'Simpan bukti dan laporkan kepada orang dewasa', 'Buat unggahan untuk mempermalukan pengirim'],
        'answer' => 2,
        'explanation' => 'Simpan bukti, jangan ikut menyebarkannya, dan laporkan kepada orang dewasa tepercaya.',
    ],
    [
        'kind' => 'choice',
        'mode' => 'Pilih Aksi',
        'icon' => '🧭',
        'title' => 'Misi: Teman merasa sendirian',
        'instruction' => 'Pilih respons yang menunjukkan kepedulian.',
        'visual' => '🧒🏼　☁️　💛',
        'prompt' => 'Seorang teman duduk sendirian dan tampak sedih. Apa yang dapat kamu lakukan?',
        'options' => ['Ajak bicara dengan ramah dan dengarkan', 'Mengejeknya', 'Memaksanya bercerita di depan kelas', 'Mengabaikannya'],
        'answer' => 0,
        'explanation' => 'Sapa dengan ramah, dengarkan jika ia ingin bercerita, dan tawarkan bantuan.',
    ],
    [
        'kind' => 'choice',
        'mode' => 'Pilih Aksi',
        'icon' => '🧭',
        'title' => 'Misi: Kamu merasa tidak aman',
        'instruction' => 'Keselamatanmu yang utama. Pilih langkah berikutnya.',
        'visual' => '🚶　➡️　👩‍🏫',
        'prompt' => 'Seseorang terus mengganggumu di sekolah. Apa yang sebaiknya dilakukan?',
        'options' => ['Hadapi sendiri dengan berkelahi', 'Menjauh ke tempat aman dan bercerita kepada orang dewasa', 'Simpan sendiri selamanya', 'Berhenti masuk sekolah tanpa memberi tahu siapa pun'],
        'answer' => 1,
        'explanation' => 'Pergi ke tempat aman dan beri tahu guru, orang tua, atau orang dewasa tepercaya.',
    ],
    [
        'kind' => 'choice',
        'mode' => 'Pilih Aksi',
        'icon' => '🧭',
        'title' => 'Misi: Rumor di grup',
        'instruction' => 'Pilih sikap yang menghentikan penyebaran rumor.',
        'visual' => '💬　🔁　🛑',
        'prompt' => 'Teman mengirim rumor tentang seseorang ke grup. Apa tindakan baik?',
        'options' => ['Sebarkan ke grup lain', 'Tambahkan cerita agar lebih ramai', 'Jangan teruskan dan ajak teman menghentikannya', 'Jadikan bahan lelucon'],
        'answer' => 2,
        'explanation' => 'Jangan meneruskan rumor. Ajak teman menghormati privasi dan perasaan orang lain.',
    ],
    [
        'kind' => 'memory',
        'mode' => 'Kartu Memori',
        'icon' => '🃏',
        'title' => 'Memori: Teman yang peduli',
        'instruction' => 'Buka kartu dan temukan tiga pasangan sikap baik.',
        'pairs' => [
            ['symbol' => '👂', 'label' => 'Mendengarkan'],
            ['symbol' => '🤝', 'label' => 'Mendukung'],
            ['symbol' => '💬', 'label' => 'Berkata baik'],
        ],
        'explanation' => 'Mendengarkan, mendukung, dan berkata baik adalah sikap teman yang peduli.',
    ],
    [
        'kind' => 'memory',
        'mode' => 'Kartu Memori',
        'icon' => '🃏',
        'title' => 'Memori: Cari bantuan',
        'instruction' => 'Cocokkan tiga gambar dengan pasangannya.',
        'pairs' => [
            ['symbol' => '🛡️', 'label' => 'Aman'],
            ['symbol' => '👩‍🏫', 'label' => 'Guru'],
            ['symbol' => '📣', 'label' => 'Melapor'],
        ],
        'explanation' => 'Saat membutuhkan bantuan, utamakan keselamatan dan ceritakan kepada guru atau orang dewasa.',
    ],
    [
        'kind' => 'memory',
        'mode' => 'Kartu Memori',
        'icon' => '🃏',
        'title' => 'Memori: Aman di internet',
        'instruction' => 'Temukan pasangan kartu untuk menjaga diri saat online.',
        'pairs' => [
            ['symbol' => '🔒', 'label' => 'Privasi'],
            ['symbol' => '📱', 'label' => 'Layar'],
            ['symbol' => '🚫', 'label' => 'Blokir'],
        ],
        'explanation' => 'Jaga privasi, gunakan internet dengan bijak, dan blokir serta laporkan pesan yang mengganggu.',
    ],
    [
        'kind' => 'memory',
        'mode' => 'Kartu Memori',
        'icon' => '🃏',
        'title' => 'Memori: Kenali perasaan',
        'instruction' => 'Cocokkan tiga tanda dukungan dan perasaan positif.',
        'pairs' => [
            ['symbol' => '💙', 'label' => 'Peduli'],
            ['symbol' => '🤗', 'label' => 'Dukungan'],
            ['symbol' => '🌱', 'label' => 'Bertumbuh'],
        ],
        'explanation' => 'Dukungan dan kepedulian membantu teman merasa lebih aman dan berani bertumbuh.',
    ],
    [
        'kind' => 'memory',
        'mode' => 'Kartu Memori',
        'icon' => '🃏',
        'title' => 'Memori: Sekolah ramah teman',
        'instruction' => 'Buka semua kartu dan pasangkan tindakan positif.',
        'pairs' => [
            ['symbol' => '🫶', 'label' => 'Menghargai'],
            ['symbol' => '⭐', 'label' => 'Berbuat baik'],
            ['symbol' => '😊', 'label' => 'Ramah'],
        ],
        'explanation' => 'Sekolah terasa nyaman saat kita saling menghargai, ramah, dan berbuat baik.',
    ],
];

$navigation = [
    ['icon' => '⌂', 'label' => 'Beranda', 'href' => 'index.php#beranda', 'active' => false],
    ['icon' => '📖', 'label' => 'Materi', 'href' => 'materi.php', 'active' => false],
    ['icon' => '▶', 'label' => 'Video', 'href' => 'video.php', 'active' => false],
    ['icon' => '☑', 'label' => 'Kuis', 'href' => 'quiz.php', 'active' => false],
    ['icon' => '🎮', 'label' => 'Game', 'href' => 'game.php', 'active' => true],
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
    <meta name="description" content="Mainkan 15 game edukatif tentang persahabatan, bullying, dan cara membantu teman.">
    <title>Game Edukatif — Sahabat Tanpa Bullying</title>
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
        main { width: min(1120px, calc(100% - 36px)); margin: 14px auto 0; }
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
            margin: -4px auto 13px;
            padding: 10px 31px;
            border: 2px solid #ca7e3b;
            border-radius: 16px 16px 23px 23px;
            background: linear-gradient(180deg, #ffdb91, #ffbd62);
            box-shadow: 0 4px 0 #cc8741, inset 0 0 0 3px rgba(255,255,255,.25);
            text-align: center;
            transform: rotate(-.7deg);
        }
        .page-heading h1 { margin: 0; color: #683513; font-size: clamp(24px, 3.8vw, 38px); line-height: 1.1; }
        .page-heading p { margin: 5px 0 0; color: #593047; font-size: 14px; font-weight: 900; }
        .score-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 0 0 12px;
        }
        .score-pill, .mode-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border: 2px solid #fff;
            border-radius: 28px;
            background: rgba(255,255,255,.88);
            box-shadow: var(--shadow);
            font-weight: 900;
        }
        .score-pill { color: #68460b; }
        .score-pill strong { color: #13366b; font-size: 21px; }
        .mode-pill { color: #783359; }
        .game-layout {
            display: grid;
            grid-template-columns: minmax(190px, .58fr) minmax(0, 1.75fr);
            align-items: stretch;
            gap: 15px;
        }
        .encouragement, .game-card {
            border: 3px solid rgba(255,255,255,.96);
            border-radius: 25px;
            background: rgba(255,255,255,.84);
            box-shadow: var(--shadow);
        }
        .encouragement {
            position: relative;
            display: flex;
            min-height: 440px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 18px;
            background: linear-gradient(160deg, #e2f5ff, #d8f3c9);
            text-align: center;
        }
        .encouragement::before, .encouragement::after {
            position: absolute;
            width: 125px;
            height: 125px;
            border-radius: 50%;
            background: rgba(255,255,255,.42);
            content: "";
        }
        .encouragement::before { top: -50px; left: -45px; }
        .encouragement::after { right: -52px; bottom: -48px; }
        .speech {
            position: relative;
            z-index: 1;
            padding: 12px 16px;
            border: 2px solid #ef91b8;
            border-radius: 28px;
            color: #982658;
            background: #fff;
            font-size: 20px;
            font-weight: 900;
        }
        .mascot { position: relative; z-index: 1; margin: 24px 0 12px; font-size: clamp(82px, 11vw, 125px); line-height: 1; }
        .mascot span { position: absolute; right: -24px; bottom: 0; font-size: 39px; animation: float 2.4s ease-in-out infinite; }
        .encouragement h2 { position: relative; z-index: 1; margin: 0 0 7px; color: #285d38; font-size: 21px; }
        .encouragement p { position: relative; z-index: 1; margin: 0; color: #344b63; font-size: 13px; font-weight: 800; line-height: 1.45; }
        .game-card { min-width: 0; padding: clamp(14px, 2.5vw, 25px); }
        .round-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
        .round-number {
            padding: 7px 13px;
            border: 2px solid #f47eaa;
            border-radius: 24px;
            color: #fff;
            background: linear-gradient(180deg, #ff5b99, #e83277);
            font-size: 14px;
            font-weight: 900;
            white-space: nowrap;
        }
        .round-progress { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 5px; }
        .progress-dot { width: 11px; height: 11px; border-radius: 50%; background: #c4cbd2; }
        .progress-dot.current { width: 15px; height: 15px; background: #ed4385; }
        .progress-dot.done { background: #55b94c; }
        .game-card h2 { margin: 0 0 6px; font-size: clamp(21px, 2.5vw, 29px); line-height: 1.25; }
        .game-instruction { margin: 0 0 14px; color: #41536d; font-size: 14px; font-weight: 700; line-height: 1.4; }
        .picture-stage {
            display: flex;
            min-height: 150px;
            align-items: center;
            justify-content: center;
            gap: 13px;
            margin-bottom: 15px;
            padding: 14px;
            border: 2px dashed #e6a1c3;
            border-radius: 22px;
            background:
                radial-gradient(circle at 16% 18%, rgba(255,255,255,.85) 0 7%, transparent 7.5%),
                linear-gradient(135deg, #f8eaff, #e6f4ff);
            font-size: clamp(39px, 7vw, 68px);
            text-align: center;
        }
        .picture-stage span { display: inline-block; animation: float 2.5s ease-in-out infinite; }
        .picture-stage span:nth-child(2) { animation-delay: .25s; }
        .picture-stage span:nth-child(3) { animation-delay: .5s; }
        .game-prompt { margin: 0 0 13px; font-size: 17px; font-weight: 900; line-height: 1.4; }
        .choice-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; }
        .choice-button {
            display: flex;
            min-height: 60px;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border: 2px solid #b9d1ff;
            border-radius: 20px;
            color: #14386e;
            background: linear-gradient(145deg, #fff, #f4f7ff);
            cursor: pointer;
            font-size: 14px;
            font-weight: 800;
            line-height: 1.3;
            text-align: left;
            transition: transform .16s ease, border-color .16s ease;
        }
        .choice-button:hover { transform: translateY(-2px); border-color: #708ff0; }
        .choice-letter {
            display: grid;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            place-items: center;
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(180deg, #ff63a0, #e83378);
            font-size: 16px;
        }
        .choice-button.right { border-color: #61bb57; background: #ecffe7; }
        .choice-button.right .choice-letter { background: #46a945; }
        .choice-button.wrong { border-color: #f27b78; background: #fff0ef; }
        .choice-button.wrong .choice-letter { background: #e85454; }
        .memory-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
        .memory-card {
            display: flex;
            min-height: 102px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            border: 2px solid #a9cbff;
            border-radius: 18px;
            color: #173a71;
            background: linear-gradient(145deg, #f7fbff, #e8f2ff);
            cursor: pointer;
            transition: transform .16s ease, background .16s ease;
        }
        .memory-card:hover:not(:disabled) { transform: translateY(-3px); }
        .memory-card .memory-symbol { font-size: 32px; line-height: 1; }
        .memory-card .memory-label { font-size: 12px; font-weight: 800; }
        .memory-card.hidden-card .memory-symbol { color: #fff; }
        .memory-card.hidden-card .memory-label { color: transparent; }
        .memory-card.matched { border-color: #67be5a; background: #eaffdf; cursor: default; }
        .game-feedback {
            min-height: 43px;
            margin-top: 12px;
            padding: 9px 12px;
            border: 2px solid transparent;
            border-radius: 13px;
            color: #344d6c;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.4;
        }
        .game-feedback:empty { visibility: hidden; }
        .game-feedback.good { border-color: #a5db96; background: #effbe9; color: #287333; }
        .game-feedback.try-again { border-color: #f2c65d; background: #fff8d9; color: #80530a; }
        .game-controls { display: flex; justify-content: space-between; gap: 10px; margin-top: 9px; }
        .game-nav-button, .restart-button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 15px;
            border: 2px solid #fff;
            border-radius: 25px;
            color: #fff;
            background: linear-gradient(180deg, #39a5ff, #0874e8);
            box-shadow: 0 4px 0 #075ac0;
            cursor: pointer;
            font-size: 13px;
            font-weight: 900;
            transition: transform .16s ease, opacity .16s ease;
        }
        .game-nav-button:hover:not(:disabled), .restart-button:hover { transform: translateY(-2px); }
        .game-nav-button.next, .restart-button { background: linear-gradient(180deg, #ff71a2, #e93475); box-shadow: 0 4px 0 #bd245c; }
        .game-nav-button:disabled { cursor: not-allowed; opacity: .48; }
        .result-panel { padding: 20px 10px; text-align: center; }
        .result-panel[hidden], .game-content[hidden] { display: none; }
        .result-panel .result-icon { font-size: 66px; }
        .result-panel h2 { margin: 5px 0 8px; font-size: clamp(25px, 4vw, 36px); }
        .result-panel p { margin: 0 auto 17px; max-width: 500px; color: #41536d; font-size: 15px; font-weight: 700; line-height: 1.5; }
        .help-note {
            margin-top: 12px;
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
            .game-layout { grid-template-columns: minmax(0, 1fr); }
            .game-card { order: 1; }
            .encouragement { order: 2; min-height: 190px; }
            .mascot { margin: 10px 0; font-size: 75px; }
            .mascot span { font-size: 28px; }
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
            .score-row { align-items: flex-start; flex-direction: column; }
            .round-header { align-items: flex-start; flex-direction: column; }
            .round-progress { justify-content: flex-start; }
            .picture-stage { min-height: 120px; }
            .choice-list { grid-template-columns: minmax(0, 1fr); }
            .memory-grid { gap: 7px; }
            .memory-card { min-height: 83px; border-radius: 13px; }
            .memory-card .memory-symbol { font-size: 27px; }
            .game-nav-button { padding-inline: 11px; font-size: 12px; }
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
            <h1>Game Edukatif</h1>
            <p>Belajar tentang pertemanan sambil bermain!</p>
        </div>

        <div class="score-row">
            <div class="score-pill"><span aria-hidden="true">⭐</span><span>Skor:</span><strong id="score-value" aria-live="polite">0</strong><span>/ 15</span></div>
            <div class="mode-pill"><span aria-hidden="true">🎮</span><span id="mode-label">Game 1 dari 15</span></div>
        </div>

        <section class="game-layout" aria-label="Game edukatif tentang bullying">
            <aside class="encouragement">
                <div class="speech">Semangat ya! 💗</div>
                <div class="mascot" aria-hidden="true">👧🏻<span>⭐</span></div>
                <h2>Jadilah teman baik!</h2>
                <p>Perhatikan gambar dan pilih tindakan yang baik.<br>Kamu pasti bisa!</p>
            </aside>

            <div class="game-main">
                <section class="game-card">
                    <div class="game-content" id="game-content">
                        <div class="round-header">
                            <span class="round-number" id="round-number">Game 1 dari 15</span>
                            <div class="round-progress" id="round-progress" aria-label="Progres game"></div>
                        </div>
                        <h2 id="game-title"></h2>
                        <p class="game-instruction" id="game-instruction"></p>
                        <div id="game-stage"></div>
                        <p class="game-prompt" id="game-prompt"></p>
                        <div class="game-feedback" id="game-feedback" role="status" aria-live="polite"></div>
                        <nav class="game-controls" aria-label="Navigasi game">
                            <button class="game-nav-button" id="previous-button" type="button">← Sebelumnya</button>
                            <button class="game-nav-button next" id="next-button" type="button" disabled>Selanjutnya →</button>
                        </nav>
                    </div>
                    <div class="result-panel" id="result-panel" hidden>
                        <div class="result-icon" aria-hidden="true">🏆🎉</div>
                        <h2 id="result-title"></h2>
                        <p id="result-message"></p>
                        <button class="restart-button" id="restart-button" type="button">Main Lagi</button>
                    </div>
                </section>
                <aside class="help-note"><strong>Ingat:</strong> jika kamu atau teman mengalami bullying, ceritakan kepada guru atau orang dewasa tepercaya.</aside>
            </div>
        </section>
    </main>
</div>

<script id="game-data" type="application/json"><?= json_encode($games, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?></script>
<script>
    const games = JSON.parse(document.getElementById('game-data').textContent);
    const selectedAnswers = Array(games.length).fill(null);
    const memoryStates = games.map(game => ({
        deck: game.kind === 'memory'
            ? game.pairs.flatMap((pair, pairIndex) => [
                { pairIndex, symbol: pair.symbol, label: pair.label },
                { pairIndex, symbol: pair.symbol, label: pair.label },
            ]).sort(() => Math.random() - 0.5)
            : [],
        revealed: [],
        matched: [],
        checking: false,
        complete: false,
        message: '',
    }));
    let gameIndex = 0;
    let resultShown = false;
    let memoryTimeout = null;
    const letters = ['A', 'B', 'C', 'D'];

    const scoreValue = document.getElementById('score-value');
    const modeLabel = document.getElementById('mode-label');
    const roundNumber = document.getElementById('round-number');
    const roundProgress = document.getElementById('round-progress');
    const gameTitle = document.getElementById('game-title');
    const gameInstruction = document.getElementById('game-instruction');
    const gameStage = document.getElementById('game-stage');
    const gamePrompt = document.getElementById('game-prompt');
    const gameFeedback = document.getElementById('game-feedback');
    const gameContent = document.getElementById('game-content');
    const resultPanel = document.getElementById('result-panel');
    const previousButton = document.getElementById('previous-button');
    const nextButton = document.getElementById('next-button');

    function currentScore() {
        return games.reduce((score, game, index) => {
            const completed = game.kind === 'memory'
                ? memoryStates[index].complete
                : selectedAnswers[index] === game.answer;
            return score + (completed ? 1 : 0);
        }, 0);
    }

    function renderProgress() {
        roundProgress.replaceChildren();
        games.forEach((game, index) => {
            const dot = document.createElement('span');
            dot.className = 'progress-dot';
            const complete = game.kind === 'memory'
                ? memoryStates[index].complete
                : selectedAnswers[index] === game.answer;
            if (index === gameIndex) dot.classList.add('current');
            if (complete) dot.classList.add('done');
            dot.setAttribute('aria-label', `Game ${index + 1}${complete ? ', selesai' : ''}`);
            roundProgress.appendChild(dot);
        });
    }

    function setFeedback(message, kind) {
        gameFeedback.className = 'game-feedback';
        gameFeedback.textContent = message;
        if (kind) gameFeedback.classList.add(kind);
    }

    function renderChoices(game) {
        const scene = document.createElement('div');
        scene.className = 'picture-stage';
        scene.setAttribute('aria-label', 'Petunjuk gambar');
        game.visual.trim().split(/\s+/).forEach(symbol => {
            const item = document.createElement('span');
            item.setAttribute('aria-hidden', 'true');
            item.textContent = symbol;
            scene.appendChild(item);
        });
        gameStage.appendChild(scene);

        const choices = document.createElement('div');
        choices.className = 'choice-list';
        game.options.forEach((option, optionIndex) => {
            const button = document.createElement('button');
            const letter = document.createElement('span');
            const label = document.createElement('span');
            button.type = 'button';
            button.className = 'choice-button';
            button.setAttribute('aria-pressed', String(selectedAnswers[gameIndex] === optionIndex));
            letter.className = 'choice-letter';
            letter.textContent = letters[optionIndex];
            label.textContent = option;
            button.append(letter, label);

            if (selectedAnswers[gameIndex] !== null && optionIndex === game.answer) {
                button.classList.add('right');
            } else if (selectedAnswers[gameIndex] === optionIndex) {
                button.classList.add('wrong');
            }

            button.addEventListener('click', () => {
                selectedAnswers[gameIndex] = optionIndex;
                scoreValue.textContent = String(currentScore());
                if (optionIndex === game.answer) {
                    setFeedback(`Hebat, benar! ${game.explanation}`, 'good');
                } else {
                    setFeedback(`Belum tepat. Coba pilih jawaban lain. ${game.explanation}`, 'try-again');
                }
                renderGame();
            });
            choices.appendChild(button);
        });
        gameStage.appendChild(choices);

        const selection = selectedAnswers[gameIndex];
        if (selection !== null) {
            setFeedback(
                selection === game.answer
                    ? `Hebat, benar! ${game.explanation}`
                    : `Belum tepat. Coba pilih jawaban lain. ${game.explanation}`,
                selection === game.answer ? 'good' : 'try-again'
            );
        } else {
            setFeedback('', '');
        }
    }

    function renderMemory(game) {
        const state = memoryStates[gameIndex];
        const grid = document.createElement('div');
        grid.className = 'memory-grid';

        state.deck.forEach((card, cardIndex) => {
            const button = document.createElement('button');
            const isRevealed = state.revealed.includes(cardIndex);
            const isMatched = state.matched.includes(card.pairIndex);
            const isVisible = isRevealed || isMatched;
            button.type = 'button';
            button.className = `memory-card${isVisible ? '' : ' hidden-card'}${isMatched ? ' matched' : ''}`;
            button.disabled = isMatched || state.checking;
            button.setAttribute('aria-label', isVisible ? card.label : 'Kartu tertutup');
            button.setAttribute('aria-pressed', String(isVisible));
            const symbol = document.createElement('span');
            symbol.className = 'memory-symbol';
            symbol.textContent = isVisible ? card.symbol : '⭐';
            const label = document.createElement('span');
            label.className = 'memory-label';
            label.textContent = isVisible ? card.label : 'Buka kartu';
            button.append(symbol, label);
            button.addEventListener('click', () => revealMemoryCard(cardIndex));
            grid.appendChild(button);
        });

        gameStage.appendChild(grid);
        if (state.complete) {
            setFeedback(`Semua pasangan ditemukan! ${game.explanation}`, 'good');
        } else if (state.message) {
            setFeedback(state.message, state.message.startsWith('Cocok!') ? 'good' : 'try-again');
        } else {
            setFeedback('Buka dua kartu untuk mencari pasangan yang sama.', '');
        }
    }

    function revealMemoryCard(cardIndex) {
        const state = memoryStates[gameIndex];
        if (state.complete || state.checking || state.revealed.includes(cardIndex)) return;
        if (state.matched.includes(state.deck[cardIndex].pairIndex)) return;
        state.revealed.push(cardIndex);
        state.message = '';

        if (state.revealed.length === 2) {
            const first = state.deck[state.revealed[0]];
            const second = state.deck[state.revealed[1]];
            if (first.pairIndex === second.pairIndex) {
                state.matched.push(first.pairIndex);
                state.revealed = [];
                state.message = 'Cocok! Temukan pasangan lainnya.';
                if (state.matched.length === games[gameIndex].pairs.length) {
                    state.complete = true;
                    state.message = '';
                    scoreValue.textContent = String(currentScore());
                }
            } else {
                state.checking = true;
                state.message = 'Belum cocok. Coba ingat posisi gambarnya, ya!';
                memoryTimeout = window.setTimeout(() => {
                    state.revealed = [];
                    state.checking = false;
                    renderGame();
                }, 850);
            }
        }
        renderGame();
    }

    function renderGame() {
        if (resultShown) return;
        const game = games[gameIndex];
        modeLabel.textContent = `Game ${gameIndex + 1} dari ${games.length}`;
        roundNumber.textContent = `Game ${gameIndex + 1} dari ${games.length}`;
        gameTitle.textContent = `${game.icon} ${game.title}`;
        gameInstruction.textContent = game.instruction;
        gameStage.replaceChildren();
        gamePrompt.textContent = game.kind === 'choice' ? game.prompt : `Temukan ${game.pairs.length} pasangan kartu yang sama.`;
        scoreValue.textContent = String(currentScore());
        renderProgress();

        if (game.kind === 'choice') {
            renderChoices(game);
        } else {
            renderMemory(game);
        }

        const complete = game.kind === 'memory'
            ? memoryStates[gameIndex].complete
            : selectedAnswers[gameIndex] === game.answer;
        previousButton.disabled = gameIndex === 0;
        nextButton.disabled = !complete;
        nextButton.textContent = gameIndex === games.length - 1 ? 'Lihat Hasil →' : 'Selanjutnya →';
    }

    function showResults() {
        resultShown = true;
        const score = currentScore();
        gameContent.hidden = true;
        resultPanel.hidden = false;
        document.getElementById('result-title').textContent = `Skormu ${score} dari ${games.length}!`;
        document.getElementById('result-message').textContent = score >= 12
            ? 'Hebat! Kamu jago mengenali perilaku baik dan cara membantu teman.'
            : 'Terima kasih sudah bermain! Coba lagi agar makin jago dan ingat untuk selalu menghargai teman.';
    }

    previousButton.addEventListener('click', () => {
        if (gameIndex > 0) {
            gameIndex -= 1;
            renderGame();
        }
    });

    nextButton.addEventListener('click', () => {
        const game = games[gameIndex];
        const complete = game.kind === 'memory'
            ? memoryStates[gameIndex].complete
            : selectedAnswers[gameIndex] === game.answer;
        if (!complete) return;
        if (gameIndex === games.length - 1) {
            showResults();
            return;
        }
        gameIndex += 1;
        renderGame();
    });

    document.getElementById('restart-button').addEventListener('click', () => {
        if (memoryTimeout !== null) window.clearTimeout(memoryTimeout);
        selectedAnswers.fill(null);
        memoryStates.forEach(state => {
            state.revealed = [];
            state.matched = [];
            state.checking = false;
            state.complete = false;
            state.message = '';
        });
        gameIndex = 0;
        resultShown = false;
        gameContent.hidden = false;
        resultPanel.hidden = true;
        renderGame();
    });

    renderGame();
</script>
</body>
</html>
