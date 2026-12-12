<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $kode }} - {{ $judul }} | Campushub</title>
    <style>
        :root { color-scheme: light dark; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: ui-sans-serif, system-ui, sans-serif;
            background: #f5f5f5;
            color: #171717;
            padding: 1.5rem;
        }
        .kartu {
            max-width: 28rem;
            width: 100%;
            background: #ffffff;
            border: 1px solid #e5e5e5;
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
        }
        .kode { font-size: 3rem; font-weight: 800; margin: 0; }
        h1 { font-size: 1.25rem; margin: .5rem 0; }
        p { color: #525252; line-height: 1.6; margin: .5rem 0 1.5rem; }
        a {
            display: inline-block;
            padding: .6rem 1.25rem;
            border-radius: 9999px;
            background: #171717;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            font-size: .9rem;
        }
        a:hover { background: #404040; }
        @media (prefers-color-scheme: dark) {
            body { background: #141414; color: #ececec; }
            .kartu { background: #1e1e1e; border-color: #333; }
            p { color: #bdbdbd; }
            a { background: #ededed; color: #121212; }
            a:hover { background: #d4d4d4; }
        }
    </style>
</head>
<body>
    <div class="kartu">
        <p class="kode">{{ $kode }}</p>
        <h1>{{ $judul }}</h1>
        <p>{{ $pesan }}</p>
        <a href="{{ url('/') }}">{{ __('app.kembali_beranda') }}</a>
    </div>
</body>
</html>
