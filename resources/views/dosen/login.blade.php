<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Dosen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/masuk.css') }}">
</head>
<body class="gate">
<main class="card">
    <h1>Masuk Dosen</h1>

    <form method="post" action="{{ route('dosen.login') }}" class="login-form">
        @csrf
        @if ($errors->any())
            <p class="err-box" role="alert">{{ $errors->first() }}</p>
        @endif

        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </label>
        <label>Kata sandi
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <button type="submit">Masuk</button>
    </form>

    <a class="back" href="{{ route('masuk') }}">Kembali ke pilihan peran</a>
</main>
</body>
</html>