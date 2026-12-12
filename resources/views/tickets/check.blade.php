<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Cek Tiket — Suara Hati Bengkulu</title>
<style>
:root{--navy:#071d32;--gold:#d6a62e;--bg:#f7f4eb;--muted:#6d7885;--line:#e5e8ed}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--navy);font-family:Inter,Arial,sans-serif}.wrap{min-height:100vh;display:grid;place-items:center;padding:28px}.card{width:min(620px,100%);background:#fff;border:1px solid var(--line);border-radius:24px;padding:34px;box-shadow:0 20px 60px rgba(7,29,50,.1)}.brand{display:flex;align-items:center;gap:12px;font-weight:900;letter-spacing:.5px;margin-bottom:30px}.brand img{width:42px;height:42px;border-radius:50%;object-fit:contain;background:#fff}.eyebrow{text-transform:uppercase;letter-spacing:1.5px;font-size:11px;font-weight:900;color:#9a7417}h1{font-size:36px;margin:8px 0 10px}p{line-height:1.65;color:var(--muted)}.field{margin:18px 0}.field label{display:block;font-weight:800;font-size:13px;margin-bottom:8px}.field input{width:100%;padding:13px 14px;border:1px solid #dce1e7;border-radius:11px;font:inherit;outline:none}.field input:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(214,166,46,.12)}.btn{width:100%;border:0;border-radius:11px;padding:14px 18px;background:var(--gold);color:var(--navy);font-weight:900;font-size:14px;cursor:pointer}.flash{padding:13px 14px;border-radius:11px;margin:18px 0;font-size:13px}.hint{font-size:12px;color:var(--muted);line-height:1.5;margin:-5px 0 16px}.error{background:#fdeaea;color:#a32929}.back{display:inline-block;margin-top:20px;color:var(--navy);font-weight:800;text-decoration:none}@media(max-width:600px){.wrap{padding:12px}.card{padding:20px;border-radius:18px}.brand{margin-bottom:22px}.brand img{width:38px;height:38px}h1{font-size:29px;line-height:1.1}.field{margin:15px 0}.field input{padding:13px}.back{display:block;text-align:center;padding:8px 0}}
</style>
</head>
<body><main class="wrap"><section class="card">
<div class="brand"><img src="{{ asset('assets/logo-suara-hati.jpg') }}" alt="Logo"><span>SUARA HATI BENGKULU</span></div>
<div class="eyebrow">Peserta</div><h1>Cek Pesanan & Tiket</h1>
<p>Lupa kode pesanan? Masukkan email dan nomor WhatsApp yang digunakan saat pendaftaran. Anda tidak perlu membuat akun.</p>
@if(session('error'))<div class="flash error">{{ session('error') }}</div>@endif
<form method="POST" action="{{ route('tickets.search') }}">
@csrf
<div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="email@example.com" required autocomplete="email" inputmode="email"></div>
<div class="field"><label for="phone">Nomor WhatsApp</label><input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required autocomplete="tel" inputmode="tel"></div>
<div class="hint">Gunakan email dan nomor WhatsApp yang sama saat melakukan pemesanan.</div>
<button class="btn" type="submit">Cari Tiket →</button>
</form>
<a class="back" href="{{ route('home') }}">← Kembali ke website</a>
</section></main></body></html>
