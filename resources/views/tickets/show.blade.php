<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>{{ $ticket->ticket_code }} — Tiket Suara Hati</title>
<style>
:root{--navy:#071d32;--navy2:#0d2e4b;--gold:#d6a62e;--gold2:#f0c95c;--bg:#f7f4eb;--muted:#6d7885;--line:#e5e8ed;--green:#16804d}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--navy);font-family:Inter,Arial,sans-serif}
.wrap{min-height:100vh;display:grid;place-items:center;padding:24px}.ticket{width:min(600px,100%);background:#fff;border-radius:28px;overflow:hidden;box-shadow:0 22px 70px rgba(7,29,50,.12);border:1px solid var(--line)}
.top{background:linear-gradient(135deg,var(--navy),var(--navy2));color:#fff;padding:28px}.brand{font-weight:900;letter-spacing:1.2px}.event{font-size:27px;font-weight:900;margin-top:32px}.meta{color:#d4dde5;line-height:1.6;margin-top:5px}
.body{padding:28px}.label{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:1px;font-weight:900}.name{font-size:24px;font-weight:900;margin:5px 0 20px}
.ticket-main{display:grid;grid-template-columns:1fr 180px;gap:22px;align-items:center}.code{font-size:29px;font-weight:900;letter-spacing:3px;color:#9a7417;background:#fffaf0;border:2px dashed var(--gold);border-radius:16px;padding:20px;text-align:center;margin:12px 0 20px;word-break:break-word}
.qr-box{border:1px solid var(--line);border-radius:18px;padding:12px;background:#fff;text-align:center}.qr{width:150px;height:150px;margin:auto;display:grid;place-items:center}.qr img{max-width:100%;height:auto}.qr-caption{font-size:10px;color:var(--muted);margin-top:8px}
.valid{display:inline-block;background:#eaf8ef;color:var(--green);padding:8px 12px;border-radius:999px;font-size:12px;font-weight:900}
.row{display:flex;justify-content:space-between;gap:20px;padding:12px 0;border-bottom:1px solid #eee}.row:last-child{border-bottom:0}
.actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:22px}.actions .btn{width:100%;min-height:48px;display:flex;align-items:center;justify-content:center;box-sizing:border-box}.btn{display:block;text-align:center;padding:13px 16px;border-radius:11px;text-decoration:none;font-weight:900}.primary{background:var(--gold);color:var(--navy)}.secondary{background:var(--navy);color:#fff}.back{display:block;margin-top:16px;color:var(--navy);font-weight:800;text-decoration:none;text-align:center}
@media(max-width:600px){.wrap{padding:10px}.ticket{border-radius:18px}.top{padding:20px}.body{padding:18px}.event{font-size:21px;margin-top:22px;line-height:1.15}.meta{font-size:13px}.ticket-main{grid-template-columns:1fr}.qr-box{width:min(190px,100%);margin:0 auto}.code{font-size:22px;letter-spacing:1.5px;padding:16px}.actions{grid-template-columns:1fr;gap:8px}.actions .btn{width:100%}.row{align-items:flex-start;flex-direction:column;gap:4px}.back{padding:8px 0}}
</style>
</head>
<body>
<main class="wrap"><section class="ticket">
<div class="top"><div class="brand">SUARA HATI BENGKULU</div><div class="event">{{ $ticket->order->ticketType->event->name }}</div><div class="meta">6 November 2026 • Ballroom Mercure Hotel Bengkulu</div></div>
<div class="body">
<div class="ticket-main">
<div>
<div class="label">Nama Peserta</div><div class="name">{{ $ticket->participant_name }}</div>
<div class="label">Kode Tiket</div><div class="code">{{ $ticket->ticket_code }}</div>
<div style="text-align:center"><span class="valid">{{ strtoupper($ticket->status) }}</span></div>
</div>
<div class="qr-box"><div class="qr" id="qrcode"></div><div class="qr-caption">Scan QR ini untuk verifikasi tiket</div></div>
</div>
<div style="margin-top:22px">
<div class="row"><span>Jenis Kelamin</span><strong>{{ $ticket->gender }}</strong></div><div class="row"><span>Zona</span><strong>{{ $ticket->zone }}</strong></div><div class="row"><span>Sesi</span><strong>{{ $ticket->session ?? '-' }}</strong></div><div class="row"><span>No. HP</span><strong>{{ $ticket->participant_phone ?? '-' }}</strong></div><div class="row"><span>Tipe Tiket</span><strong>{{ $ticket->order->ticketType->name }}</strong></div>
<div class="row"><span>Pesanan</span><strong>{{ $ticket->order->order_code }}</strong></div>
</div>
<p style="color:var(--muted);font-size:12px;line-height:1.6">Tunjukkan QR Code atau kode tiket ini kepada panitia saat registrasi. QR Code berisi token tiket yang diverifikasi langsung oleh sistem.</p>
<div class="actions">
<a class="btn primary" href="{{ route('tickets.download', $ticket) }}">↓ Download Tiket PDF</a>
<a class="btn secondary" href="{{ route('tickets.check') }}">← Kembali ke Tiket</a>
</div>
<a class="back" href="{{ route('tickets.check', ['new'=>1]) }}">Cek pesanan lain</a>
</div>
</section></main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById("qrcode"), {
    text: @json($ticket->qr_token),
    width: 150,
    height: 150,
    correctLevel: QRCode.CorrectLevel.M
});
</script>
</body>
</html>
