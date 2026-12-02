<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tutor Visualisasi Data</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/tutor.css', 'resources/js/tutor.js'])
</head>
<body data-mode="avatar" data-avatar-url="{{ asset('avatars/tutor.vrm') }}">

<div class="stage" aria-hidden="true">
    <canvas id="avatar-canvas"></canvas>
</div>
<p class="loading" id="avatar-loading">Memuat avatar…</p>

<aside class="side" aria-label="Menu">
    {{-- <div class="logo"> --}}
        {{-- Placeholder logo. Nanti isi div ini dengan:
             <img src="{{ asset('images/logo.png') }}" alt="Logo"> --}}
    </div>

    <nav class="nav">
        <button type="button" id="new-chat" title="Percakapan baru" aria-label="Percakapan baru">
            <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        </button>
        <button type="button" data-open="history" aria-pressed="false" title="Riwayat" aria-label="Riwayat">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        </button>
        <button type="button" data-open="topics" aria-pressed="false" title="Topik" aria-label="Topik">
            <svg viewBox="0 0 24 24"><rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/></svg>
        </button>
    </nav>

    <nav class="nav bottom">
        <button type="button" data-open="settings" aria-pressed="false" title="Pengaturan" aria-label="Pengaturan">
            <svg viewBox="0 0 24 24"><path d="M4 7h9M19 7h1M4 17h1M11 17h9"/><circle cx="16" cy="7" r="2.5"/><circle cx="8" cy="17" r="2.5"/></svg>
        </button>
    </nav>
</aside>

<section class="panel" id="panel" hidden>
    <div data-panel="history" hidden>
        <h2>Riwayat</h2>
        <ol class="log" id="log"></ol>
    </div>

    <div data-panel="topics" hidden>
        <h2>Topik</h2>
        <div class="topics">
            <button type="button" data-q="Bagaimana memakai warna di grafik?">Warna</button>
            <button type="button" data-q="Jelaskan tentang fokus dan highlight di grafik.">Fokus</button>
            <button type="button" data-q="Bagaimana mengurangi clutter di grafik yang ramai?">Clutter</button>
            <button type="button" data-q="Bagaimana memilih jenis grafik yang tepat?">Pemilihan grafik</button>
        </div>
    </div>

    <div data-panel="settings" hidden>
        <h2>Pengaturan</h2>
        <fieldset class="mode">
            <legend>Tampilan feedback</legend>
            <label><input type="radio" name="mode" value="avatar" checked> Avatar</label>
            <label><input type="radio" name="mode" value="text"> Teks saja</label>
        </fieldset>
    </div>
</section>

<header class="top">
    {{-- <h1>Tutor Visualisasi Data</h1> --}}
</header>

<section class="dock">
    <p class="caption" id="caption" aria-live="polite">Halo! Tanyakan apa saja soal membuat grafik yang jelas, misalnya warna, fokus, atau memilih jenis grafik.</p>

    <div class="starters" id="starters">
        <button type="button">Bagaimana memakai warna di grafik?</button>
        <button type="button">Grafikku terlalu ramai, gimana?</button>
        <button type="button">Kapan pakai bar chart atau line chart?</button>
    </div>

    <form id="ask-form" class="ask" autocomplete="off">
        <label class="sr" for="question">Pertanyaanmu</label>
        <textarea id="question" rows="2" maxlength="1000" placeholder="Tanya soal visualisasi data…" required data-gramm="false"></textarea>
        <button type="submit" id="send" aria-label="Kirim pertanyaan">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg>
        </button>
    </form>
</section>

</body>
</html>