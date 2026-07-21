<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sistem Informasi Desa Dosan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* ── Left Panel ── */
        .panel-left {
            flex: 1;
            background: linear-gradient(145deg, #070f1e 0%, #0b192c 40%, #1e3a8a 75%, #0f172a 100%);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 3rem 2.5rem;
            position: relative;
            overflow: hidden;
        }
        .panel-left::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse at 20% 20%, rgba(255,255,255,.08) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 80%, rgba(0,0,0,.2) 0%, transparent 50%);
        }
        .panel-left::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            bottom: -100px; right: -100px;
        }
        .panel-left .inner { position: relative; z-index: 2; text-align: center; max-width: 380px; }
        .village-emblem {
            width: 90px; height: 90px;
            background: rgba(255,255,255,.15);
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 3rem;
            margin: 0 auto 1.5rem;
            border: 1px solid rgba(255,255,255,.25);
            backdrop-filter: blur(8px);
            box-shadow: 0 8px 32px rgba(0,0,0,.3);
        }
        .panel-left h1 {
            font-size: 1.9rem; font-weight: 900; color: #fff;
            line-height: 1.15; margin-bottom: .5rem;
        }
        .panel-left .village-title {
            font-size: 1rem; font-weight: 800;
            color: rgba(255,255,255,.9);
            letter-spacing: 2px; text-transform: uppercase;
            margin-bottom: .3rem;
        }
        .panel-left .village-sub {
            font-size: .8rem; color: rgba(255,255,255,.65);
            margin-bottom: 2rem;
        }
        .panel-left hr { border-color: rgba(255,255,255,.2); margin: 1.5rem 0; }

        .info-pills { display: flex; flex-wrap: wrap; gap: .6rem; justify-content: center; }
        .info-pill {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 100px;
            padding: .35rem .9rem;
            font-size: .78rem; color: rgba(255,255,255,.85);
            display: flex; align-items: center; gap: .4rem;
        }

        /* ── Right Panel ── */
        .panel-right {
            width: 480px; flex-shrink: 0;
            background: #ffffff;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 3rem 2.5rem;
        }
        .login-card {
            width: 100%; max-width: 380px;
        }
        .login-card h2 { font-size: 1.5rem; font-weight: 800; color: #0b192c; margin-bottom: .25rem; }
        .login-card p { color: #64748b; font-size: .875rem; margin-bottom: 2rem; }

        .form-label { font-weight: 600; font-size: .82rem; color: #334155; }
        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            padding: .65rem 1rem;
            font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30,58,138,.15);
            outline: none;
        }
        .input-group-text {
            background: #f8fafc;
            border-color: #e2e8f0;
            border-radius: 10px 0 0 10px;
            color: #94a3b8;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0; }

        .btn-login {
            background: linear-gradient(135deg, #0b192c, #1e3a8a);
            color: #fff; border: none;
            border-radius: 10px; width: 100%;
            padding: .75rem; font-size: .95rem; font-weight: 700;
            transition: all .2s; letter-spacing: .3px;
            box-shadow: 0 4px 15px rgba(11,25,44,.3);
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #070f1e, #0b192c);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(11,25,44,.4);
            color: #fff;
        }
        .btn-login:active { transform: translateY(0); }

        .divider {
            display: flex; align-items: center; gap: 1rem;
            color: #9ca3af; font-size: .8rem; margin: 1.5rem 0;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: #e5e7eb;
        }

        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca;
            color: #991b1b; border-radius: 10px;
            padding: .75rem 1rem; font-size: .85rem;
            margin-bottom: 1.25rem;
            display: flex; align-items: flex-start; gap: .5rem;
        }

        /* Password toggle */
        .password-wrapper { position: relative; }
        .password-toggle {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: #9ca3af; cursor: pointer; padding: 0;
            font-size: 1rem; z-index: 5;
        }
        .password-toggle:hover { color: #1e3a8a; }

        .form-check-input:checked { background-color: #1e3a8a; border-color: #1e3a8a; }

        .back-link {
            text-align: center; margin-top: 1.5rem;
            font-size: .82rem; color: #9ca3af;
        }
        .back-link a { color: #1e3a8a; font-weight: 600; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }

        @media (max-width: 767.98px) {
            .panel-left { display: none; }
            .panel-right { width: 100%; padding: 2rem 1.25rem; }
        }
    </style>
</head>
<body>
<div class="login-wrapper">

    {{-- Left Panel --}}
    <div class="panel-left d-none d-md-flex">
        <div class="inner">
            <img src="{{ asset('img/logo-inti.png') }}" alt="Logo Desa Dosan" style="height: 70px; width: auto; object-fit: contain; margin-bottom: 1rem;">
            <div class="village-title">Desa Dosan</div>
            <div class="village-sub">Kecamatan Pusako · Kabupaten Siak · Riau</div>
            <h1>Sistem Informasi<br>Desa Digital</h1>
            <p style="color:rgba(255,255,255,.75); font-size:.875rem; line-height:1.7;">
                Portal layanan administrasi desa yang transparan, modern, dan mudah diakses oleh seluruh warga.
            </p>
            <hr>
            <div class="info-pills">
                <div class="info-pill"><i class="bi bi-file-earmark-text"></i> Pengajuan Surat</div>
                <div class="info-pill"><i class="bi bi-people"></i> Data Kependudukan</div>
                <div class="info-pill"><i class="bi bi-newspaper"></i> Berita Desa</div>
                <div class="info-pill"><i class="bi bi-shield-check"></i> Aman & Terpercaya</div>
            </div>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="panel-right">
        <div class="login-card">
            <div class="text-center mb-4 d-md-none">
                <img src="{{ asset('img/logo-inti.png') }}" alt="Logo Desa Dosan" style="height: 54px; width: auto; object-fit: contain; margin-bottom: .5rem;">
            </div>
            <h2>Selamat Datang</h2>
            <p>Masuk ke portal Sistem Informasi Desa Dosan</p>

            {{-- Session Status --}}
            @if(session('status'))
                <div class="alert-error" style="background:#f0fdf4; border-color:#bbf7d0; color:#166534;">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('status') }}
                </div>
            @endif

            {{-- Errors --}}
            @if($errors->any())
                <div class="alert-error">
                    <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label" for="email">
                        <i class="bi bi-envelope me-1"></i>Alamat Email
                    </label>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           required autofocus autocomplete="email">
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label class="form-label" for="password">
                        <i class="bi bi-lock me-1"></i>Password
                    </label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password"
                               required autocomplete="current-password">
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="bi bi-eye-slash" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- Remember + Forgot --}}
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                        <label class="form-check-label" for="remember_me" style="font-size:.82rem; color:#6b7280;">
                            Ingat saya
                        </label>
                    </div>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           style="font-size:.82rem; color:#1e3a8a; text-decoration:none; font-weight:600;">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
                </button>
            </form>

            <div class="back-link">
                <a href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Kembali ke Beranda Desa</a>
            </div>

            <div class="divider">Informasi</div>
            <div style="text-align:center;">
                <p style="font-size:.78rem; color:#9ca3af; line-height:1.6;">
                    <i class="bi bi-info-circle me-1"></i>
                    Jika belum terdaftar, hubungi kantor desa untuk mendapatkan akun warga.
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Password toggle
    document.getElementById('togglePassword').addEventListener('click', function() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('toggleIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye-slash';
        }
    });
</script>
</body>
</html>
