<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Bibliotēka' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;700&family=Cinzel&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <h1>{{ $title ?? 'Bibliotēka' }}</h1>
    </header>

    <main class="page">
        {{ $slot }}
    </main>
</body>
</html>