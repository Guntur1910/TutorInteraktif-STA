<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/masuk.css') }}">
</head>
<body class="gate">
<main class="card">
    <h1>Masuk Sebagai:</h1>
    <nav class="roles" aria-label="Pilih peran">
        <a class="role" href="{{ url('/tutor') }}">
            <img src="{{ asset('images/icon-mahasiswa.png') }}" alt="" width="238" height="238">
            <span>Mahasiswa</span>
        </a>
        <a class="role" href="{{ route('dosen.login') }}">
            <img src="{{ asset('images/icon-dosen.png') }}" alt="" width="238" height="238">
            <span>Dosen</span>
        </a>
    </nav>
</main>
</body>
</html>