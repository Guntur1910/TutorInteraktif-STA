<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Dosen')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dosen.css') }}">
</head>
<body>
<header class="bar">
    <h1>Panel Dosen: Materi Tutor</h1>
    @auth
        <nav>
            <a href="{{ route('dosen.documents.index') }}" @class(['on' => request()->routeIs('dosen.documents.*')])>Dokumen PDF</a>
            <a href="{{ route('dosen.materials.index') }}" @class(['on' => request()->routeIs('dosen.materials.*')])>Catatan manual</a>
        </nav>
    @endauth
    @auth
        <form method="post" action="{{ route('dosen.logout') }}">
            @csrf
            <button type="submit" class="btn ghost">Keluar</button>
        </form>
    @endauth
</header>
<main class="wrap">
    @if (session('status'))
        <p class="status" role="status">{{ session('status') }}</p>
    @endif
    @yield('content')
</main>
</body>
</html>