<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $kode }} - {{ $judul }} | Campushub</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        /* Palet yang sama dengan aplikasi, supaya halaman error tetap satu tema */
        :root {
            color-scheme: light dark;
            --bg-page: #f4f6f4; --surface: #ffffff;
            --teks: #17201d; --teks-redup: #4d5a55;
            --garis: #e1e7e4; --tombol: #17201d; --tombol-teks: #ffffff; --tombol-hover: #39443f;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg-page: #0b0e0d; --surface: #141816;
                --teks: #f1f5f2; --teks-redup: #aab5af;
                --garis: #2d3632; --tombol: #f1f5f2; --tombol-teks: #0c1210; --tombol-hover: #dfe6e2;
            }
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background: var(--bg-page);
            color: var(--teks);
        }
        .kartu {
            max-width: 28rem;
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--garis);
            border-radius: 1.5rem;
            padding: 2.25rem 2rem;
            text-align: center;
            box-shadow: 0 10px 28px -18px rgba(23, 32, 29, 0.2);
        }
        .kode { font-size: 3.25rem; font-weight: 800; letter-spacing: -0.02em; margin: 0; }
        h1 { font-size: 1.25rem; font-weight: 700; margin: .5rem 0; }
        p { color: var(--teks-redup); line-height: 1.6; margin: .5rem 0 1.5rem; }
        a {
            display: inline-block;
            padding: .65rem 1.35rem;
            border-radius: 9999px;
            background: var(--tombol);
            color: var(--tombol-teks);
            text-decoration: none;
            font-weight: 700;
            font-size: .9rem;
            transition: background-color .15s ease;
        }
        a:hover { background: var(--tombol-hover); }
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
