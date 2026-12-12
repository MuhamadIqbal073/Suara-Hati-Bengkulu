<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket {{ $order->order_code }}</title>
</head>
<body style="margin:0;background:#f5f7fa;font-family:Arial,Helvetica,sans-serif;color:#071d32;">
    <div style="max-width:680px;margin:30px auto;padding:0 16px;">
        <div style="background:#071d32;color:#fff;padding:28px;border-radius:18px 18px 0 0;">
            <div style="font-size:13px;font-weight:800;letter-spacing:1.5px;color:#d6a62e;">SUARA HATI BENGKULU</div>
            <h1 style="margin:12px 0 6px;font-size:27px;">Pembayaran Berhasil</h1>
            <p style="margin:0;color:#dbe4ec;">Tiket Anda telah diterbitkan dan siap digunakan.</p>
        </div>

        <div style="background:#fff;padding:30px;border-radius:0 0 18px 18px;box-shadow:0 12px 40px rgba(7,29,50,.08);">
            <p style="margin-top:0;">Halo <strong>{{ $order->name }}</strong>,</p>
            <p>Pembayaran untuk pesanan <strong>{{ $order->order_code }}</strong> telah diverifikasi oleh panitia.</p>

            <div style="background:#f7f8fa;border-radius:14px;padding:18px;margin:22px 0;">
                <div style="margin-bottom:10px;"><span style="color:#6d7885;">Event</span><br><strong>{{ $order->ticketType->event->name }}</strong></div>
                <div style="margin-bottom:10px;"><span style="color:#6d7885;">Tiket</span><br><strong>{{ $order->ticketType->name }} × {{ $order->quantity }}</strong></div>
                <div><span style="color:#6d7885;">Total</span><br><strong>Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong></div>
            </div>

            <h2 style="font-size:19px;margin-bottom:12px;">Tiket Anda</h2>

            @foreach($order->tickets as $ticket)
                <div style="border:1px solid #e5e8ed;border-radius:14px;padding:18px;margin-bottom:12px;">
                    <div style="font-size:12px;color:#6d7885;text-transform:uppercase;letter-spacing:1px;">Kode Tiket</div>
                    <div style="font-size:20px;font-weight:900;letter-spacing:1.5px;margin:5px 0 8px;">{{ $ticket->ticket_code }}</div><div style="font-size:13px;line-height:1.6;margin-bottom:12px;"><strong>{{ $ticket->participant_name }}</strong><br>{{ $ticket->gender }} · Zona {{ $ticket->zone }} · {{ $ticket->session ?? '-' }}</div>
                    <a href="{{ route('tickets.show', $ticket) }}" style="display:inline-block;background:#d6a62e;color:#071d32;text-decoration:none;font-weight:800;padding:11px 16px;border-radius:9px;">Lihat Tiket &amp; QR</a>
                </div>
            @endforeach

            <div style="background:#fff8e5;border:1px solid #ead9a0;border-radius:12px;padding:14px;margin-top:22px;font-size:13px;line-height:1.6;">
                Simpan email ini. Setiap tiket juga dilampirkan sebagai PDF. Saat masuk acara, buka tiket melalui tombol di atas dan tunjukkan QR Code pada halaman tiket kepada panitia untuk proses check-in.
            </div>

            <p style="font-size:12px;color:#6d7885;line-height:1.6;margin-bottom:0;margin-top:24px;">
                Jika Anda tidak melakukan transaksi ini, segera hubungi panitia Suara Hati Bengkulu.
            </p>
        </div>
    </div>
</body>
</html>
