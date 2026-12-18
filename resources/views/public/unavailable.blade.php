<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Undangan tidak tersedia · {{ config('app.name') }}</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: system-ui, sans-serif; background: #faf7f5; color: #3b2f2f; text-align: center; padding: 1.5rem; }
        h1 { font-family: Georgia, serif; font-weight: 500; font-size: 1.8rem; margin: 0 0 .5rem; }
        a { color: #be123c; }
    </style>
</head>
<body>
    <main>
        <h1>{{ $message }}</h1>
        <p>Silakan hubungi pengundang untuk informasi lebih lanjut.</p>
        <p><a href="{{ url('/') }}">{{ config('app.name') }}</a></p>
    </main>
</body>
</html>
