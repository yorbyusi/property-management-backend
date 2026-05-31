<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — SiProperti</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;background:#0f172a;overflow:hidden}
        .l-left{
            width:55%;background:linear-gradient(135deg,#0f172a 0%,#1a2744 60%,#0f172a 100%);
            display:flex;flex-direction:column;align-items:center;justify-content:center;
            padding:60px;position:relative;overflow:hidden;
        }
        .l-left::before{content:'';position:absolute;top:-180px;right:-180px;width:520px;height:520px;background:rgba(197,160,89,.07);border-radius:50%;}
        .l-left::after{content:'';position:absolute;bottom:-120px;left:-120px;width:420px;height:420px;background:rgba(197,160,89,.04);border-radius:50%;}
        .lc{position:relative;z-index:2;text-align:center;width:100%;max-width:380px;}
        .logo{width:76px;height:76px;background:#c5a059;border-radius:22px;display:flex;align-items:center;justify-content:center;font-size:36px;font-weight:800;color:#0f172a;margin:0 auto 24px;box-shadow:0 20px 40px rgba(197,160,89,.28);}
        .lc h1{font-size:40px;font-weight:800;color:#fff;letter-spacing:-1.5px;margin-bottom:10px;}
        .lc h1 span{color:#c5a059;}
        .lc p{font-size:15px;color:rgba(255,255,255,.45);font-weight:500;line-height:1.6;}
        .feats{margin-top:44px;display:flex;flex-direction:column;gap:14px;text-align:left;}
        .feat{display:flex;align-items:center;gap:13px;color:rgba(255,255,255,.65);font-size:13.5px;font-weight:600;}
        .fic{width:34px;height:34px;background:rgba(197,160,89,.14);border-radius:9px;display:flex;align-items:center;justify-content:center;color:#c5a059;font-size:15px;flex-shrink:0;}
        .l-right{width:45%;background:#f8fafc;display:flex;align-items:center;justify-content:center;padding:60px 48px;}
        .fw{width:100%;max-width:370px;}
        .fh{margin-bottom:32px;}
        .fh h2{font-size:25px;font-weight:800;color:#0f172a;letter-spacing:-.5px;margin-bottom:5px;}
        .fh p{font-size:14px;color:#64748b;font-weight:500;}
        .alert-e{background:rgba(244,63,94,.07);border:1px solid rgba(244,63,94,.2);border-radius:11px;padding:11px 14px;font-size:13px;font-weight:600;color:#9f1239;margin-bottom:20px;display:flex;align-items:center;gap:8px;}
        .ig{margin-bottom:18px;}
        .ig label{display:block;font-size:11px;font-weight:700;color:#334155;text-transform:uppercase;letter-spacing:.5px;margin-bottom:7px;}
        .iw{position:relative;}
        .iw input{width:100%;padding:13px 14px 13px 42px;border:2px solid #e2e8f0;border-radius:13px;font-size:14px;font-weight:600;font-family:inherit;color:#0f172a;background:#fff;transition:all .2s;}
        .iw input::placeholder{color:#94a3b8;font-weight:400;}
        .iw input:focus{outline:none;border-color:#0f172a;box-shadow:0 0 0 3px rgba(15,23,42,.07);}
        .iw .ic{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:17px;pointer-events:none;}
        .btn-login{width:100%;padding:14px;background:#0f172a;color:#fff;border:none;border-radius:13px;font-size:15px;font-weight:800;font-family:inherit;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:6px;}
        .btn-login:hover{background:#1e293b;transform:translateY(-2px);box-shadow:0 12px 25px rgba(15,23,42,.18);}
        .note{text-align:center;margin-top:22px;font-size:12.5px;color:#94a3b8;font-weight:500;}
        .note strong{color:#c5a059;}
        @media(max-width:768px){.l-left{display:none}.l-right{width:100%;padding:40px 24px}}
    </style>
</head>
<body>
<div class="l-left">
    <div class="lc">
        <div class="logo">S</div>
        <h1>Si<span>Properti</span></h1>
        <p>Platform manajemen properti terpadu<br>untuk kos & apartemen premium</p>
        <div class="feats">
            <div class="feat"><div class="fic"><i class="bi bi-building"></i></div>Manajemen unit & tenant terpusat</div>
            <div class="feat"><div class="fic"><i class="bi bi-calendar-check"></i></div>Approval booking real-time</div>
            <div class="feat"><div class="fic"><i class="bi bi-receipt"></i></div>Monitoring tagihan & pembayaran</div>
            <div class="feat"><div class="fic"><i class="bi bi-shield-check"></i></div>Akses aman berbasis role admin</div>
        </div>
    </div>
</div>
<div class="l-right">
    <div class="fw">
        <div class="fh">
            <h2>Selamat Datang 👋</h2>
            <p>Masuk ke panel admin SiProperti</p>
        </div>
        @if($errors->any())
        <div class="alert-e"><i class="bi bi-exclamation-triangle-fill"></i>{{ $errors->first() }}</div>
        @endif
        <form action="/admin/login" method="POST">
            @csrf
            <div class="ig">
                <label>Email Address</label>
                <div class="iw">
                    <input type="email" name="email" placeholder="admin@siproperti.com" value="{{ old('email') }}" required>
                    <i class="bi bi-envelope ic"></i>
                </div>
            </div>
            <div class="ig">
                <label>Password</label>
                <div class="iw">
                    <input type="password" name="password" placeholder="••••••••" required>
                    <i class="bi bi-lock ic"></i>
                </div>
            </div>
            <button type="submit" class="btn-login"><i class="bi bi-box-arrow-in-right"></i>Sign In</button>
        </form>
        <p class="note">Hanya <strong>Admin</strong> yang dapat mengakses panel ini.</p>
    </div>
</div>
</body>
</html>
