<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan | Desa Dosan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 40%, #388e3c 70%, #1a4a1e 100%);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; position: relative;
        }

        /* Decorative circles */
        .bg-circle {
            position: absolute; border-radius: 50%;
            background: rgba(255,255,255,.04);
            animation: float 8s ease-in-out infinite;
        }
        .bg-circle:nth-child(1) { width: 600px; height: 600px; top: -200px; right: -200px; animation-delay: 0s; }
        .bg-circle:nth-child(2) { width: 400px; height: 400px; bottom: -100px; left: -100px; animation-delay: 3s; }
        .bg-circle:nth-child(3) { width: 200px; height: 200px; top: 30%; left: 10%; animation-delay: 5s; border: 1px solid rgba(255,255,255,.08); }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-20px); }
        }

        .error-card {
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(20px);
            border-radius: 28px;
            padding: 3.5rem 3rem;
            text-align: center;
            max-width: 480px;
            width: 90%;
            box-shadow: 0 32px 80px rgba(0,0,0,.3);
            position: relative; z-index: 10;
            animation: card-in .6s cubic-bezier(.25,.46,.45,.94);
        }
        @keyframes card-in {
            from { opacity: 0; transform: translateY(30px) scale(.97); }
            to   { opacity: 1; transform: translateY(0)  scale(1); }
        }

        .error-number {
            font-size: 6rem; font-weight: 900; line-height: 1;
            background: linear-gradient(135deg, #1b5e20, #43a047);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: .5rem;
            text-shadow: none;
        }
        .error-icon {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 24px rgba(46,125,50,.2);
        }
        h1 { font-size: 1.5rem; font-weight: 800; color: #1a2e1a; margin-bottom: .6rem; }
        p  { color: #6b7280; font-size: .9rem; line-height: 1.7; margin-bottom: 2rem; }

        .btn-home {
            display: inline-flex; align-items: center; gap: .5rem;
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: #fff; text-decoration: none;
            padding: .8rem 2rem; border-radius: 12px;
            font-weight: 700; font-size: .95rem;
            transition: all .2s;
            box-shadow: 0 4px 16px rgba(46,125,50,.35);
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(46,125,50,.45);
            color: #fff;
        }
        .btn-back {
            display: inline-flex; align-items: center; gap: .5rem;
            background: #f8faf8; color: #2e7d32; text-decoration: none;
            padding: .75rem 1.5rem; border-radius: 12px;
            font-weight: 600; font-size: .9rem;
            transition: all .2s;
            border: 1.5px solid #c8e6c9;
            margin-left: .75rem;
        }
        .btn-back:hover { background: #e8f5e9; color: #1b5e20; }

        .village-badge {
            display: inline-flex; align-items: center; gap: .5rem;
            background: #e8f5e9; color: #2e7d32;
            border-radius: 100px; padding: .4rem 1rem;
            font-size: .78rem; font-weight: 700;
            margin-bottom: 1.25rem;
        }
    </style>
</head>
<body>
    <div class="bg-circle"></div>
    <div class="bg-circle"></div>
    <div class="bg-circle"></div>

    <div class="error-card">
        <div class="village-badge">
            <img src="{{ asset('img/logo-dosan.png') }}" alt="Logo Desa Dosan" style="height: 32px; width: auto; object-fit: contain;" class="me-2"> Desa Dosan
        </div>
        <div class="error-icon">🗺️</div>
        <div class="error-number">404</div>
        <h1>Halaman Tidak Ditemukan</h1>
        <p>
            Maaf, halaman yang Anda cari tidak ada atau mungkin telah dipindahkan.
            Silakan kembali ke beranda.
        </p>
        <div>
            <a href="{{ url('/') }}" class="btn-home">
                <i class="bi bi-house-fill"></i>Kembali ke Beranda
            </a>
            <a href="javascript:history.back()" class="btn-back">
                <i class="bi bi-arrow-left"></i>Kembali
            </a>
        </div>
        <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid #f0f4f0;
                    font-size:.75rem;color:#9ca3af;">
            Kode Error: 404 &nbsp;·&nbsp; Sistem Informasi Desa Dosan
        </div>
    </div>
</body>
</html>
