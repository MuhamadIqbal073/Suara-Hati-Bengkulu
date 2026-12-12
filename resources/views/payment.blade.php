<!DOCTYPE html>

<html lang="id">

  <head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,initial-scale=1.0">

    <title>Pembayaran {{ $order->order_code }} — Suara Hati</title><style>

    :root{--navy:#071d32;--gold:#d6a62e;--bg:#f7f4eb;--muted:#6d7885;--line:#e5e8ed}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--navy);font-family:Inter,Arial,sans-serif}.wrap{width:min(760px,94%);margin:28px auto}.card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:22px;box-shadow:0 12px 35px rgba(7,29,50,.07)}.brand{font-size:12px;font-weight:900;letter-spacing:1px;color:#9a7417}.card h1{margin:6px 0;font-size:25px}.intro{color:var(--muted);font-size:13px;line-height:1.55;margin:0 0 14px}.code{font-size:22px;font-weight:900;letter-spacing:1.5px;margin:5px 0 15px}.summary{display:grid;grid-template-columns:repeat(2,1fr);gap:8px}.item{background:#f7f8fa;padding:11px 12px;border-radius:10px}.item small,.bank small{display:block;color:var(--muted);font-size:11px;margin-bottom:3px}.total{font-size:24px;font-weight:900;margin:15px 0}.participant-list{margin:14px 0;padding:12px;background:#f7f8fa;border:1px solid var(--line);border-radius:12px}.participant-list h3{margin:0 0 7px;font-size:14px}.participant-line{display:flex;justify-content:space-between;gap:12px;padding:7px 0;border-top:1px solid #e8ebee;font-size:12px}.participant-line small{display:block;color:var(--muted);margin-top:2px}.paybox{background:#fffaf0;border:1px solid #ead9a0;border-radius:13px;padding:14px;margin:13px 0}.paybox h2{font-size:15px;margin:0 0 10px}.paybox p{font-size:11px;color:var(--muted);line-height:1.45}.qris-wrap{text-align:center}.qris-img{width:auto;max-width:100%;max-height:360px;height:auto;display:block;margin:0 auto;background:#fff;border-radius:10px;border:1px solid #eee;object-fit:contain}.bank{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;background:#f7f8fa;border:1px solid var(--line);border-radius:10px;padding:11px}.bank div{min-width:0}.bank strong{font-size:12px;overflow-wrap:anywhere}.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:13px 0}.step{background:#f7f8fa;border-radius:10px;padding:10px;font-size:11px;line-height:1.45}.flash{padding:11px;border-radius:10px;margin:12px 0;font-size:12px}.error{background:#fdeaea;color:#a32929}.success{background:#eaf8ef;color:#176b36}.field{margin:12px 0}.field label{display:block;font-weight:800;font-size:12px;margin-bottom:6px}.field input,.field select{width:100%;padding:10px 11px;border:1px solid #dce1e7;border-radius:9px;font:inherit;background:#fff;font-size:13px}.btn{display:inline-flex;align-items:center;justify-content:center;width:auto;min-height:42px;border:0;padding:10px 15px;border-radius:9px;background:var(--gold);color:var(--navy);font-weight:900;cursor:pointer}.payment-form{width:100%}.back{display:block;margin-top:14px;color:var(--navy);font-weight:800;text-decoration:none;font-size:12px}
.navigation-actions{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
    margin-top:16px;
}

.navigation-actions a{
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:46px;
    padding:12px 16px;
    border-radius:12px;
    text-decoration:none;
    font-weight:800;
    font-size:13px;
    text-align:center;
    transition:transform .15s ease, opacity .15s ease;
}

.navigation-actions a:hover{
    transform:translateY(-1px);
    opacity:.94;
}

.navigation-actions .nav-check{
    color:var(--navy);
    background:#fff;
    border:1px solid #d8dee5;
}

.navigation-actions .nav-home{
    color:var(--navy);
    background:linear-gradient(135deg,var(--gold2),var(--gold));
    border:1px solid var(--gold);
}

@media(max-width:680px){
    .navigation-actions{
        grid-template-columns:1fr;
    }
}

    .expiry-box{margin:14px 0;padding:14px;border:1px solid #ead9a0;background:#fffaf0;border-radius:13px;text-align:center}
    .expiry-label{display:block;color:var(--muted);font-size:11px;font-weight:800;margin-bottom:5px}
    .countdown{font-size:30px;font-weight:900;letter-spacing:2px;color:var(--navy)}
    .countdown.warning{color:#b77900}
    .countdown.danger{color:#a32929}
    .expired-box{margin:14px 0;padding:14px;border-radius:13px;background:#fdeaea;color:#a32929;font-weight:800;text-align:center}
    .payment-form.is-expired{opacity:.65;pointer-events:none}@media(max-width:650px){.wrap{width:min(94%,560px);margin:12px auto}.card{padding:15px;border-radius:15px}.card h1{font-size:22px}.summary,.steps,.bank{grid-template-columns:1fr}.code{font-size:20px}.total{font-size:22px}.paybox{padding:12px}.qris-img{width:auto;max-width:100%;max-height:320px}.participant-line{flex-direction:column;gap:3px}.payment-form .btn{width:100%}.back{text-align:center;padding:5px}.navigation-actions{grid-template-columns:1fr;}.navigation-actions a{width:100%}}

    </style></head>

    <body>

      <main class="wrap">

        <section class="card">

          <div class="brand">SUARA HATI BENGKULU</div>

          <h1>Pembayaran</h1>

          <p class="intro">Pilih metode pembayaran, bayar sesuai nominal, lalu upload bukti pembayaran untuk diverifikasi admin.</p>

          <div class="code">{{ $order->order_code }}</div>

          <div class="summary">

            <div class="item">

              <small>Nama Peserta</small>

              <strong>{{ $order->name }}</strong>

            </div>

            <div class="item">

              <small>Tiket</small>

              <strong>{{ $order->ticketType->name }} × {{ $order->quantity }}</strong>

            </div>

            <div class="item">

              <small>Email</small>

              <strong>{{ $order->email }}</strong>

            </div>

            <div class="item">

              <small>Batas Pembayaran</small>

              <strong>{{ $order->expires_at?->format('d M Y, H:i') }} WIB</strong>

            </div>

          </div>

          <div class="participant-list">

            <h3>Data Peserta & Zona</h3>@foreach(($order->participants ?? []) as $index => $participant)<div class="participant-line">

            <div>

              <strong>{{ $index + 1 }}. {{ $participant['name'] ?? $order->name }}</strong>

              <small>{{ $participant['gender'] ?? '-' }} · {{ $participant['session'] ?? '-' }} · HP {{ $participant['phone'] ?? '-' }}</small>

            </div>

            <strong>Zona {{ $participant['zone'] ?? ($participant['gender'] ?? '-') }}</strong>

          </div>@endforeach</div>

          <div class="total">Rp{{ number_format($order->total_price,0,',','.') }}</div>

          @if($order->status === 'pending' && $order->expires_at && $order->payment?->status !== 'waiting_verification' && $order->payment?->status !== 'paid')
            <div class="expiry-box" id="expiry-box" data-expires-at="{{ $order->expires_at->timestamp * 1000 }}">
              <span class="expiry-label">Sisa waktu pembayaran</span>
              <div class="countdown" id="payment-countdown">05:00</div>
              <small style="display:block;color:var(--muted);margin-top:5px">
                Upload bukti pembayaran sebelum waktu habis.
              </small>
            </div>
          @endif

          @if(session('error'))<div class="flash error">{{ session('error') }}</div>@endif

          @if(session('success'))<div class="flash success">{{ session('success') }}</div>@endif

            @if($order->payment?->status === 'waiting_verification')
              <div class="flash success">Bukti pembayaran sudah diterima dan sedang menunggu verifikasi admin.</div>

              <div class="navigation-actions">
                <a class="nav-check" href="{{ route('tickets.check') }}">
                  ← Cek Pesanan
                </a>

                <a class="nav-home" href="{{ route('home') }}">
                  Kembali ke Halaman Utama →
                </a>
              </div>
            @elseif($order->payment?->status === 'paid')
              <div class="flash success">Pembayaran sudah diverifikasi. Tiket Anda telah diterbitkan.</div>
            @elseif($order->status === 'expired')
              <div class="expired-box">
                Waktu pembayaran sudah habis. Pesanan ini tidak dapat dibayar lagi.
              </div>
            @else

              <form class="payment-form" method="POST" action="{{ route('payments.submit',$order) }}" enctype="multipart/form-data">@csrf

              <input type="hidden" name="method" value="QRIS">

              <div class="field">
                <label>Metode Pembayaran</label>
                <div class="item" style="font-weight:900">QRIS</div>
              </div>

              <div id="qris-box" class="paybox">

                <h2>QRIS PANITIA</h2>

                <div class="qris-wrap">

                  <img class="qris-img" src="{{ asset('assets/qrisbayar.jpg') }}" alt="QRIS Pembayaran Admin">

                </div>

                <p style="margin-bottom:0">Ganti file <strong>public/assets/qris-admin.svg</strong> dengan QRIS resmi panitia sebelum website digunakan.</p>

              </div>

              <div class="steps">

                <div class="step">

                  <strong>1. Bayar dengan QRIS</strong>

                  <br>Scan QRIS menggunakan aplikasi pembayaran yang mendukung QRIS.</div>

                  <div class="step">

                    <strong>2. Bayar</strong>

                    <br>Bayar tepat Rp{{ number_format($order->total_price,0,',','.') }}.</div>

                    <div class="step">

                      <strong>3. Upload</strong>

                      <br>Upload bukti pembayaran untuk diverifikasi admin.</div>

                    </div>

                    <div class="field">

                      <label for="proof">Bukti Pembayaran</label>

                      <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,image/webp" required>

                      <small style="display:block;color:var(--muted);margin-top:6px">JPG, PNG, atau WEBP. Maksimal 2 MB.</small>

                    </div>

                    <button class="btn" type="submit">Kirim Bukti Pembayaran →</button>

                  </form>
            @endif
<script>
(function () {
    const expiryBox = document.getElementById('expiry-box');
    const countdown = document.getElementById('payment-countdown');
    const form = document.querySelector('.payment-form');
    const proofInput = document.getElementById('proof');
    const submitButton = form
        ? form.querySelector('button[type="submit"]')
        : null;

    if (!expiryBox || !countdown) {
        return;
    }

    const expiresAt = Number(expiryBox.dataset.expiresAt);
    let timer = null;

    if (!Number.isFinite(expiresAt)) {
        return;
    }

    function setExpired() {
        countdown.textContent = '00:00';
        countdown.classList.remove('warning');
        countdown.classList.add('danger');

        expiryBox.classList.add('expired-box');
        expiryBox.innerHTML = `
            <div style="font-size:15px;font-weight:900">Waktu pembayaran telah habis</div>
            <small style="display:block;margin-top:5px;color:#a32929">
                Pesanan ini tidak dapat dibayar lagi.
            </small>
        `;

        if (proofInput) {
            proofInput.disabled = true;
        }

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Waktu Pembayaran Habis';
        }

        if (form) {
            form.classList.add('is-expired');
        }

        setTimeout(function () {
            window.location.href = "{{ route('home') }}";
        }, 2000);
    }

    function updateCountdown() {
        const remaining = expiresAt - Date.now();

        if (remaining <= 0) {
            setExpired();

            if (timer) {
                clearInterval(timer);
            }

            return;
        }

        const totalSeconds = Math.floor(remaining / 1000);
        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;

        countdown.textContent =
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        countdown.classList.toggle('warning', totalSeconds <= 120);
        countdown.classList.toggle('danger', totalSeconds <= 30);
    }

    updateCountdown();
    timer = setInterval(updateCountdown, 1000);

    if (form) {
        form.addEventListener('submit', function (event) {
            if (Date.now() >= expiresAt) {
                event.preventDefault();
                setExpired();
                alert(
                    'Waktu pembayaran sudah habis. Pesanan tidak dapat dilanjutkan.'
                );
            }
        });
    }
})();
</script>
