<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
@page { margin: 24px; size: A4 portrait; }
body { font-family: DejaVu Sans, sans-serif; color:#132238; margin:0; font-size:12px; }
.ticket { border:1px solid #dfe4ea; border-radius:18px; overflow:hidden; }
.header { background:#071d32; color:#fff; padding:28px; }
.brand { font-size:18px; font-weight:bold; letter-spacing:1px; }
.event { font-size:21px; font-weight:bold; margin-top:20px; }
.meta { color:#d6e0e8; margin-top:6px; }
.body { padding:26px; }
.grid { width:100%; }
.left { width:65%; vertical-align:top; padding-right:20px; }
.right { width:35%; vertical-align:top; text-align:center; }
.label { color:#687586; font-size:9px; text-transform:uppercase; letter-spacing:1px; font-weight:bold; }
.name { font-size:19px; font-weight:bold; margin-top:5px; margin-bottom:18px; }
.code { border:2px dashed #d6a62e; background:#fffaf0; padding:15px; font-size:18px; font-weight:bold; letter-spacing:2px; text-align:center; margin-top:7px; }
.qr-box { border:1px solid #e2e6eb; border-radius:14px; padding:12px; }
.qr { width:145px; height:145px; }
.qr-caption { font-size:9px; color:#687586; margin-top:8px; }
.row { padding:10px 0; border-bottom:1px solid #edf0f3; }
.footer { margin-top:20px; padding-top:15px; border-top:1px solid #e5e9ee; color:#687586; font-size:9px; line-height:1.5; }
.status { display:inline-block; margin-top:15px; padding:7px 11px; background:#eaf8ef; color:#16804d; font-weight:bold; border-radius:20px; }
</style>
</head>
<body>
<div class="ticket">
    <div class="header">
        <div class="brand">SUARA HATI BENGKULU</div>
        <div class="event">{{ $ticket->order->ticketType->event->name ?? 'Tiket Acara' }}</div>
        <div class="meta">6 November 2026 • Ballroom Mercure Hotel Bengkulu</div>
    </div>
    <div class="body">
        <table class="grid"><tr>
            <td class="left">
                <div class="label">Nama Peserta</div>
                <div class="name">{{ $ticket->participant_name }}</div>
                <div class="label">Kode Tiket</div>
                <div class="code">{{ $ticket->ticket_code }}</div>
                <div class="status">{{ strtoupper($ticket->status) }}</div>
                <div style="margin-top:22px">
                    <div class="row"><span>Jenis Kelamin</span><strong style="float:right">{{ $ticket->gender ?? '-' }}</strong></div><div class="row"><span>Zona</span><strong style="float:right">{{ $ticket->zone ?? '-' }}</strong></div><div class="row"><span>Sesi</span><strong style="float:right">{{ $ticket->session ?? '-' }}</strong></div><div class="row"><span>No. HP</span><strong style="float:right">{{ $ticket->participant_phone ?? '-' }}</strong></div><div class="row"><span>Tipe Tiket</span><strong style="float:right">{{ $ticket->order->ticketType->name ?? '-' }}</strong></div>
                    <div class="row"><span>Kode Pesanan</span><strong style="float:right">{{ $ticket->order->order_code }}</strong></div>
                </div>
            </td>
            <td class="right">
                <div class="qr-box">
                    <img class="qr" src="{{ $qrDataUri }}" alt="QR Tiket">
                    <div class="qr-caption">Scan QR ini untuk verifikasi dan check-in peserta.</div>
                </div>
            </td>
        </tr></table>
        <div class="footer">
            Tunjukkan tiket ini kepada panitia saat registrasi. QR Code berisi token unik yang diverifikasi langsung oleh sistem.
            Simpan tiket ini sampai acara selesai.
        </div>
    </div>
</div>
</body>
</html>
