<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#FAF7F2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Undangan tidak tersedia · {{ config('app.name') }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100svh;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            background: #FAF7F2;
            color: #1C1714;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        main {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            text-align: center;
            border: 1px solid rgba(28, 23, 20, .09);
            box-shadow: 0 20px 44px -30px rgba(28, 23, 20, .35);
        }
        .mark {
            width: 44px;
            height: 44px;
            margin: 0 auto 1.25rem;
            display: block;
        }
        .eyebrow {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: #7C2232;
            margin: 0 0 .6rem;
        }
        h1 {
            font-family: "Cormorant Garamond", Georgia, serif;
            font-weight: 600;
            font-size: 1.95rem;
            line-height: 1.15;
            margin: 0 0 .75rem;
            color: #1C1714;
        }
        p {
            margin: 0 0 1.5rem;
            font-size: .92rem;
            line-height: 1.6;
            color: #6B6058;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: .65rem 1.5rem;
            border-radius: 999px;
            background: #1C1714;
            color: #FAF7F2;
            text-decoration: none;
            font-size: .85rem;
            font-weight: 600;
        }
        .btn:hover { background: #3B332E; }
    </style>
</head>
<body>
    <main>
        <svg class="mark" viewBox="0 0 40 40" fill="none" aria-hidden="true">
            <rect width="40" height="40" rx="11" fill="#1C1714"/>
            <rect x="3.5" y="3.5" width="33" height="33" rx="8" stroke="#C8A86B" stroke-opacity=".45" stroke-width="1"/>
            <path d="M13 12.5v10.2c0 4 2.9 6.8 7 6.8s7-2.8 7-6.8V12.5" stroke="#F6E5BA" stroke-width="2.1" stroke-linecap="round"/>
            <circle cx="20" cy="11.5" r="1.5" fill="#C8A86B"/>
        </svg>
        <p class="eyebrow">{{ config('app.name') }}</p>
        <h1>{{ $message }}</h1>
        <p>Silakan hubungi pihak pengundang untuk informasi terbaru mengenai tautan undangan ini.</p>
        <a class="btn" href="{{ url('/') }}">Kembali ke Beranda</a>
    </main>
</body>
</html>
