<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>Login Admin — Suara Hati</title>
<style>
:root{--navy:#071d32;--navy2:#0d2e4b;--gold:#d6a62e;--ink:#142238;--muted:#6b7787}
*{box-sizing:border-box}
html,body{min-height:100%;margin:0}
body{min-height:100dvh;display:grid;place-items:center;padding:24px 16px;background:linear-gradient(135deg,var(--navy),var(--navy2));font-family:Inter,Arial,sans-serif;color:var(--ink)}
.card{width:min(430px,100%);background:#fff;border-radius:24px;padding:34px;box-shadow:0 25px 80px rgba(0,0,0,.22)}
.logo{width:64px;height:64px;object-fit:contain;border-radius:50%;background:#fff;display:block;margin:0 0 20px}
.eyebrow{font-size:12px;font-weight:800;letter-spacing:1.5px;color:#9a7417;text-transform:uppercase}
h1{margin:8px 0;font-size:clamp(25px,6vw,30px);line-height:1.15;color:var(--navy)}
p{color:var(--muted);line-height:1.6;margin:0 0 18px;font-size:14px}
.field{display:grid;gap:7px;margin:14px 0}label{font-size:13px;font-weight:800;color:var(--ink)}
input{width:100%;min-height:48px;padding:13px 14px;border:1px solid #dbe0e6;border-radius:10px;font:inherit;outline:none;color:var(--ink)}
input:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(214,166,46,.12)}
.btn{width:100%;min-height:48px;padding:13px;border:0;border-radius:10px;background:var(--gold);color:var(--navy);font-weight:900;cursor:pointer;font:inherit;margin-top:4px}
.error,.success{padding:11px 12px;border-radius:9px;margin:12px 0;font-size:13px;line-height:1.5}.error{background:#fdeaea;color:#a32929}.success{background:#eaf8ef;color:#176b36}
@media(max-width:480px){body{padding:14px 10px}.card{padding:24px 20px;border-radius:18px}.logo{width:56px;height:56px;margin-bottom:16px}h1{font-size:26px}p{font-size:13px}.field{margin:12px 0}}
</style>
</head>
<body>
<div class="card">
<img class="logo" src="{{ asset('assets/logo-suara-hati.jpg') }}" alt="Logo Suara Hati">
<div class="eyebrow">Administrator</div>
<h1>Masuk ke Dashboard</h1>
<p>Kelola pesanan, pembayaran QRIS, tiket, dan check-in peserta.</p>
@if(session('error'))<div class="error">{{ session('error') }}</div>@endif
@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('admin.login.submit') }}">
@csrf
<div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></div>
<div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password"></div>
<button class="btn" type="submit">Masuk</button>
</form>
</div>
</body>
</html>
