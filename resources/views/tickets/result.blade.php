<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan — Suara Hati Bengkulu</title>
    <style>
        :root {
            --navy: #071d32;
            --gold: #d6a62e;
            --bg: #f7f4eb;
            --muted: #6d7885;
            --line: #e5e8ed;
            --green: #16804d;
            --red: #b12d2d;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--navy);
            font-family: Inter, Arial, sans-serif;
        }
        .wrap { width: min(900px, 92%); margin: 35px auto; }
        .card {
            padding: 30px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: 0 16px 50px rgba(7, 29, 50, .08);
        }
        .brand { font-weight: 900; letter-spacing: 1px; }
        .eyebrow {
            margin-top: 24px;
            color: #9a7417;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        h1 { margin: 8px 0 10px; font-size: 30px; }
        h2 { margin: 0 0 15px; font-size: 20px; }
        p { color: var(--muted); line-height: 1.6; }
        .muted { color: var(--muted); font-size: 13px; }
        .order-card {
            margin-top: 22px;
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: #fff;
        }
        .code {
            margin: 8px 0 18px;
            color: #9a7417;
            font-size: 25px;
            font-weight: 900;
            letter-spacing: 1.5px;
            overflow-wrap: anywhere;
        }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .item {
            padding: 14px;
            background: #f7f8fa;
            border: 1px solid #edf0f3;
            border-radius: 12px;
            overflow-wrap: anywhere;
        }
        .item small { display: block; margin-bottom: 5px; color: var(--muted); }
        .badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 900;
        }
        .pending, .waiting_verification { background: #fff5d9; color: #8a6300; }
        .paid { background: #eaf8ef; color: var(--green); }
        .rejected, .cancelled, .expired { background: #fdeaea; color: var(--red); }
        .notice { margin: 16px 0; padding: 14px; border-radius: 11px; background: #fff7df; color: #6c5315; }
        .success { background: #eaf8ef; color: #176b36; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            margin-top: 14px;
            padding: 12px 16px;
            border-radius: 10px;
            background: var(--gold);
            color: var(--navy);
            text-decoration: none;
            font-weight: 900;
            text-align: center;
        }
        .ticket-list { margin-top: 20px; padding: 18px; border: 1px solid var(--line); border-radius: 15px; }
        .ticket-item { margin-top: 12px; padding: 14px; border: 1px solid #edf0f3; border-radius: 12px; background: #f7f8fa; }
        .ticket-code { font-size: 18px; font-weight: 900; letter-spacing: 1px; overflow-wrap: anywhere; }
        .ticket-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .ticket-actions .btn { width: 100%; margin-top: 12px; }
        .result-links { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 25px; }
        .back { color: var(--navy); font-weight: 800; text-decoration: none; }

        @media (max-width: 650px) {
            .wrap { width: 94%; margin: 12px auto; }
            .card { padding: 18px; border-radius: 18px; }
            h1 { font-size: 26px; }
            .order-card { padding: 15px; }
            .code { font-size: 21px; }
            .grid { grid-template-columns: 1fr; }
            .ticket-actions { grid-template-columns: 1fr; }
            .result-links { align-items: stretch; flex-direction: column; }
            .back { display: block; padding: 8px 0; text-align: center; }
        }
    </style>
</head>
<body>
<main class="wrap">
    <section class="card">
        <div class="brand">SUARA HATI BENGKULU</div>
        <div class="eyebrow">Cek Pesanan</div>
        <h1>Riwayat Pesanan</h1>
        <p>
            Ditemukan <strong>{{ $orders->count() }} pesanan</strong> untuk email
            <strong>{{ $orders->first()->email }}</strong>.
            Berikut daftar transaksi yang cocok dengan data email dan nomor WhatsApp Anda.
        </p>

        @if(session('success'))
            <div class="notice success">{{ session('success') }}</div>
        @endif

        @forelse($orders as $order)
            <article class="order-card">
                <div class="eyebrow">Detail Pesanan</div>
                <h2>{{ $order->name }}</h2>
                <div class="code">{{ $order->order_code }}</div>

                <div class="grid">
                    <div class="item">
                        <small>Tipe Tiket</small>
                        <strong>{{ $order->ticketType->name }}</strong>
                    </div>
                    <div class="item">
                        <small>Jumlah Tiket</small>
                        <strong>{{ $order->quantity }} orang</strong>
                    </div>
                    <div class="item">
                        <small>Total Pembayaran</small>
                        <strong>Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>
                    </div>
                    <div class="item">
                        <small>Status Pesanan</small>
                        <span class="badge {{ $order->status }}">{{ strtoupper(str_replace('_', ' ', $order->status)) }}</span>
                    </div>
                    <div class="item">
                        <small>Status Pembayaran</small>
                        <span class="badge {{ $order->payment?->status ?? 'pending' }}">
                            {{ strtoupper(str_replace('_', ' ', $order->payment?->status ?? 'pending')) }}
                        </span>
                    </div>
                    <div class="item">
                        <small>Tanggal Pesanan</small>
                        <strong>{{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}</strong>
                    </div>
                </div>

                @if($order->status === 'pending')
                    <div class="notice">
                        Pembayaran belum selesai atau masih menunggu verifikasi. Jika sudah mengirim bukti pembayaran, silakan tunggu verifikasi admin.
                    </div>
                    <a class="btn" href="{{ route('payments.show', $order) }}">Lanjutkan / Lihat Pembayaran →</a>
                @elseif($order->status === 'paid')
                    <div class="ticket-list">
                        <h2>Tiket Terbit</h2>
                        <p>Pembayaran telah diverifikasi. Gunakan kode/QR berikut saat registrasi acara.</p>

                        @forelse($order->tickets as $ticket)
                            <div class="ticket-item">
                                <div class="ticket-code">{{ $ticket->ticket_code }}</div>
                                <div style="margin-top: 8px;">
                                    <strong>{{ $ticket->participant_name }}</strong>
                                    · {{ $ticket->gender }} · {{ $ticket->session ?? '-' }}<br>
                                    <span class="muted">Zona: <strong>{{ $ticket->zone }}</strong></span>
                                </div>
                                <div style="margin-top: 8px;">
                                    Status tiket: <strong>{{ strtoupper(str_replace('_', ' ', $ticket->status)) }}</strong>
                                </div>

                                @if($ticket->status !== 'cancelled')
                                    <div class="ticket-actions">
                                        <a class="btn" href="{{ route('tickets.download', $ticket) }}">↓ Download Tiket PDF</a>
                                        <a class="btn" style="background:#071d32;color:#fff" href="{{ route('tickets.show', $ticket) }}">Lihat Tiket / QR</a>
                                    </div>
                                @else
                                    <div class="notice">Tiket ini telah dibatalkan.</div>
                                @endif
                            </div>
                        @empty
                            <div class="notice">Tiket belum tersedia. Silakan hubungi panitia jika pembayaran sudah disetujui.</div>
                        @endforelse
                    </div>
                @elseif(in_array($order->status, ['expired', 'cancelled', 'rejected'], true))
                    <div class="notice">Pesanan ini berstatus {{ strtoupper(str_replace('_', ' ', $order->status)) }} dan tidak dapat digunakan untuk masuk ke acara.</div>
                @endif
            </article>
        @empty
            <div class="notice">Tidak ada pesanan yang dapat ditampilkan.</div>
        @endforelse

        <div class="result-links">
            <a class="back" href="{{ route('tickets.check', ['new' => 1]) }}">← Cek pesanan lain</a>
            <a class="back" href="{{ route('home') }}">Kembali ke website</a>
        </div>
    </section>
</main>
</body>
</html>
