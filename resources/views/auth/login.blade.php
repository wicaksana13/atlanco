<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>Masuk — Atlan.co</title>
    <style>
        :root{--navy:#101b35;--navy2:#172847;--blue:#315fbd;--ink:#18243b;--muted:#738099;--line:#e4e9f1;--bg:#f3f6fb;--white:#fff;--danger:#b42318;--success:#137547}
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);background:radial-gradient(circle at 15% 10%,rgba(75,117,194,.22),transparent 32%),linear-gradient(135deg,#edf2fa 0%,#f8faff 48%,#e9eef7 100%);display:flex;align-items:center;justify-content:center;padding:28px}
        .shell{width:min(100%,980px);min-height:590px;background:var(--white);border:1px solid rgba(255,255,255,.75);border-radius:26px;overflow:hidden;display:grid;grid-template-columns:1.02fr .98fr;box-shadow:0 28px 80px rgba(17,31,58,.16)}
        .visual{position:relative;overflow:hidden;background:linear-gradient(155deg,#111d38 0%,#172b50 55%,#24477f 100%);padding:48px;color:white;display:flex;flex-direction:column;justify-content:space-between}
        .visual:before,.visual:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.12);border-radius:50%;pointer-events:none}
        .visual:before{width:490px;height:490px;right:-190px;top:-115px}.visual:after{width:360px;height:360px;right:-105px;top:-50px}
        .brand{position:relative;z-index:1;display:flex;align-items:center;gap:12px;font-weight:800;font-size:24px;letter-spacing:-.7px}
        .brand-mark{width:42px;height:42px;border-radius:13px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.22);display:grid;place-items:center;font-size:19px;font-weight:900}
        .visual-copy{position:relative;z-index:1;max-width:400px;margin:55px 0}
        .eyebrow{font-size:11px;text-transform:uppercase;letter-spacing:2.4px;color:#b9c9e7;font-weight:700;margin-bottom:18px}
        .visual h1{font-size:clamp(32px,4vw,48px);line-height:1.12;letter-spacing:-1.8px;margin:0 0 18px;font-weight:800}
        .visual p{margin:0;color:#d1dcef;font-size:15px;line-height:1.8;max-width:350px}
        .visual-foot{position:relative;z-index:1;color:#aebed9;font-size:12px}
        .form-side{padding:58px clamp(28px,5vw,66px);display:flex;flex-direction:column;justify-content:center}
        .mobile-brand{display:none;color:var(--navy);font-weight:800;font-size:21px;margin-bottom:38px;align-items:center;gap:10px}
        .form-head .kicker{color:var(--blue);font-size:11px;text-transform:uppercase;letter-spacing:1.8px;font-weight:800;margin-bottom:12px}
        .form-head h2{font-size:31px;letter-spacing:-1.2px;margin:0 0 9px;color:var(--navy);font-weight:800}
        .form-head p{margin:0 0 32px;color:var(--muted);font-size:14px;line-height:1.65}
        .alert{padding:12px 14px;border-radius:12px;font-size:13px;margin-bottom:18px;line-height:1.5}
        .alert-error{color:var(--danger);background:#fff1f0;border:1px solid #ffd2ce}.alert-success{color:var(--success);background:#effaf4;border:1px solid #c7eed7}
        .field{margin-bottom:19px}.field label{display:block;font-size:13px;font-weight:700;color:#34415a;margin-bottom:8px}
        .input-wrap{position:relative}.field input{display:block;width:100%;height:50px;border:1px solid #dce3ed;border-radius:12px;padding:0 15px;background:#fbfcfe;color:var(--ink);font:inherit;font-size:14px;outline:none;transition:border-color .18s,box-shadow .18s}
        .field input:focus{border-color:#6386cc;box-shadow:0 0 0 4px rgba(49,95,189,.11);background:white}
        .password-input{padding-right:60px!important}.show-password{position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:transparent;color:#58709a;font-size:12px;font-weight:700;cursor:pointer;padding:8px}
        .options{display:flex;align-items:center;justify-content:space-between;margin:2px 0 25px}.remember{display:flex;align-items:center;gap:9px;color:#68758c;font-size:13px}.remember input{accent-color:var(--blue);width:15px;height:15px}
        .submit{width:100%;height:51px;border:0;border-radius:12px;background:linear-gradient(100deg,#244b91,#376bc5);color:white;font-weight:800;font-size:14px;letter-spacing:.2px;cursor:pointer;box-shadow:0 9px 18px rgba(49,95,189,.2);transition:transform .15s,box-shadow .15s}
        .submit:hover{transform:translateY(-1px);box-shadow:0 12px 22px rgba(49,95,189,.25)}.submit:active{transform:translateY(0)}
        .security-note{display:flex;align-items:center;justify-content:center;gap:7px;color:#98a2b3;font-size:11px;margin-top:24px;text-align:center}
        @media(max-width:760px){body{padding:14px}.shell{grid-template-columns:1fr;min-height:0;max-width:480px;border-radius:22px}.visual{display:none}.form-side{padding:35px 27px 32px}.mobile-brand{display:flex}.form-head h2{font-size:28px}.form-head p{margin-bottom:26px}}
    </style>
</head>
<body>
<div class="shell">
    <aside class="visual">
        <div class="brand"><div class="brand-mark">A</div><span>Atlan.co</span></div>
        <div class="visual-copy">
            <div class="eyebrow">Workspace Management</div>
            <h1>Kelola pesanan dengan lebih terarah.</h1>
            <p>Satu tempat untuk memantau laporan keuangan, pesanan, profit, dan katalog produk Atlan.co.</p>
        </div>
        <div class="visual-foot">© {{ date('Y') }} Atlan.co · Internal workspace</div>
    </aside>

    <main class="form-side">
        <div class="mobile-brand"><span class="brand-mark" style="background:#172847;color:#fff;width:36px;height:36px">A</span>Atlan.co</div>
        <div class="form-head">
            <div class="kicker">Area khusus tim</div>
            <h2>Selamat datang</h2>
            <p>Masuk menggunakan akun Atlan.co untuk melanjutkan ke dashboard.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" autocomplete="on">
            @csrf
            <div class="field">
                <label for="email">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@atlan.co" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="input-wrap">
                    <input class="password-input" id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    <button class="show-password" type="button" id="togglePassword" aria-label="Tampilkan kata sandi">Lihat</button>
                </div>
            </div>
            <div class="options">
                <label class="remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            </div>
            <button class="submit" type="submit">Masuk ke Atlan.co</button>
        </form>
        <div class="security-note"><span aria-hidden="true">●</span> Akses terbatas untuk pengguna yang memiliki akun.</div>
    </main>
</div>
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const password = document.getElementById('password');
        const isHidden = password.type === 'password';
        password.type = isHidden ? 'text' : 'password';
        this.textContent = isHidden ? 'Sembunyi' : 'Lihat';
        this.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
</script>
</body>
</html>
