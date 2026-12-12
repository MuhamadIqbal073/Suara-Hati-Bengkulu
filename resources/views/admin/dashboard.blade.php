@extends('admin.layouts.app')
@section('title','Dashboard')
@section('heading','Dashboard')
@section('subheading','Ringkasan operasional Suara Hati Bengkulu')
@section('content')
<div class="dashboard-page">
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-icon">▤</div><div><div class="label">Total Pesanan</div><div class="stat">{{ number_format($stats['orders']) }}</div></div></div>
        <div class="stat-card"><div class="stat-icon green-icon">✓</div><div><div class="label">Pesanan Lunas</div><div class="stat green">{{ number_format($stats['paid']) }}</div></div></div>
        <div class="stat-card"><div class="stat-icon gold-icon">!</div><div><div class="label">Menunggu Verifikasi</div><div class="stat gold">{{ number_format($stats['waiting']) }}</div></div></div>
        <div class="stat-card"><div class="stat-icon ticket-icon">🎫</div><div><div class="label">Tiket Terjual</div><div class="stat">{{ number_format($stats['tickets']) }}</div></div></div>
        <div class="stat-card"><div class="stat-icon revenue-icon">Rp</div><div><div class="label">Pendapatan</div><div class="stat">Rp{{ number_format($stats['revenue'],0,',','.') }}</div></div></div>
    </div>

    <section class="section card availability-section">
        <div class="section-title dashboard-title">
            <div><h2>Ringkasan Tipe Tiket</h2><p class="section-desc">Jumlah tiket terjual berdasarkan tipe tiket.</p></div>
            <div class="dashboard-actions">
                <a class="btn primary" href="{{ route('admin.orders') }}">Lihat Pesanan</a>
                <a class="btn csv-btn" href="{{ route('admin.orders.export') }}">↓ CSV</a>
                <a class="btn pdf-btn" href="{{ route('admin.orders.export.pdf') }}">↓ PDF</a>
            </div>
        </div>
        <div class="table-wrap dashboard-ticket-table">
            <table>
                <thead><tr><th>Tipe Tiket</th><th>Event</th><th>Terjual</th><th>Status Kuota</th></tr></thead>
                <tbody>
                @forelse($ticketTypes as $type)
                    <tr>
                        <td><strong>{{ $type->name }}</strong></td>
                        <td>{{ $type->event->name }}</td>
                        <td><strong>{{ number_format($type->sold) }}</strong> tiket</td>
                        <td><span class="unlimited-pill">∞ TANPA BATAS</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada tipe tiket.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="section card dashboard-scanner">
        <div class="section-title scanner-title">
            <div><h2>Scan QR Tiket</h2><div class="label scanner-desc">Gunakan kamera HP atau laptop panitia untuk check-in peserta.</div></div>
            <span class="scan-status" id="dashboardScannerStatus">Siap memindai</span>
        </div>
        <div class="scanner-inline">
            <div id="dashboard-reader" class="dashboard-reader"></div>
            <div class="scanner-side">
                <button class="btn primary" type="button" id="dashboardStartScanner">Buka Kamera</button>
                <button class="btn" type="button" id="dashboardStopScanner" style="display:none">Matikan Kamera</button>
                <a class="btn darkbtn" href="{{ route('admin.tickets') }}">Buka Halaman Check-in</a>
                <div id="dashboardScanResult" class="scan-result" aria-live="polite"></div>
            </div>
        </div>
    </section>

    <section class="section card recent-section">
        <div class="section-title"><div><h2>Pesanan Terbaru</h2><p class="section-desc">8 transaksi terbaru.</p></div><a class="btn primary" href="{{ route('admin.orders') }}">Lihat Semua</a></div>
        <div class="table-wrap responsive-table">
            <table>
                <thead><tr><th>Kode</th><th>Peserta</th><th>Tiket</th><th>Total</th><th>Status</th><th>Waktu</th></tr></thead>
                <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td data-label="Kode"><strong>{{ $order->order_code }}</strong></td>
                    <td data-label="Peserta">{{ $order->name }}</td>
                    <td data-label="Tiket">{{ $order->ticketType->name }}</td>
                    <td data-label="Total">Rp{{ number_format($order->total_price,0,',','.') }}</td>
                    <td data-label="Status"><span class="badge {{ $order->status }}">{{ strtoupper($order->status) }}</span></td>
                    <td data-label="Waktu">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="6">Belum ada pesanan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
(() => {
    const reader = "dashboard-reader";
    const start = document.getElementById("dashboardStartScanner");
    const stop = document.getElementById("dashboardStopScanner");
    const status = document.getElementById("dashboardScannerStatus");
    const result = document.getElementById("dashboardScanResult");
    let scanner = null, busy = false;
    const csrf = @json(csrf_token());
    const endpoint = @json(route('admin.tickets.scan'));
    const esc = v => String(v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    const show = (m, ok) => { result.className = "scan-result " + (ok ? "ok" : "error"); result.innerHTML = m; };

    async function verify(text) {
        if (busy) return;
        busy = true; status.textContent = "Memverifikasi...";
        try {
            const r = await fetch(endpoint, {method:"POST", headers:{"Content-Type":"application/json","Accept":"application/json","X-CSRF-TOKEN":csrf}, body:JSON.stringify({code:text})});
            const data = await r.json();
            if (!r.ok || !data.ok) throw new Error(data.message || "Tiket tidak valid.");
            show("<strong>✓ Check-in berhasil</strong><br>Peserta: <strong>"+esc(data.ticket.name)+"</strong><br>Jenis kelamin: "+esc(data.ticket.gender || "-")+"<br>Zona: <strong>"+esc(data.ticket.zone || "-")+"</strong><br>Kode: "+esc(data.ticket.code)+"<br>Waktu: "+esc(data.ticket.checked_in_at), true);
            status.textContent = "Berhasil";
            if (scanner) { await scanner.stop().catch(()=>{}); scanner.clear(); scanner=null; }
            start.style.display="block"; stop.style.display="none";
        } catch(e) {
            show("<strong>Gagal:</strong> "+esc(e.message), false); status.textContent="Scan ditolak";
        } finally { setTimeout(()=>busy=false,1000); }
    }
    start.addEventListener("click", async () => {
        result.className="scan-result"; result.textContent="";
        try {
            scanner = new Html5Qrcode(reader);
            const box = Math.min(260, Math.max(180, Math.floor(document.getElementById(reader).clientWidth * .72)));
            await scanner.start({facingMode:"environment"},{fps:10,qrbox:{width:box,height:box}},verify,()=>{});
            status.textContent="Kamera aktif"; start.style.display="none"; stop.style.display="block";
        } catch(e) {
            scanner=null; status.textContent="Kamera tidak tersedia";
            show("Kamera tidak dapat dibuka. Pastikan izin kamera diberikan dan gunakan HTTPS (atau localhost).",false);
        }
    });
    stop.addEventListener("click", async () => {
        if(scanner){await scanner.stop().catch(()=>{});scanner.clear();scanner=null;}
        status.textContent="Kamera dimatikan";start.style.display="block";stop.style.display="none";
    });
})();
</script>

<style>
.dashboard-page{display:grid;gap:0;min-width:0;width:100%;max-width:1180px;margin:0 auto}.stats-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px}.stat-card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:16px;box-shadow:0 4px 16px rgba(10,25,45,.04);display:flex;gap:11px;align-items:center;min-width:0}.stat-icon{width:38px;height:38px;display:grid;place-items:center;border-radius:10px;background:#eef2f6;color:var(--navy);font-size:15px;font-weight:900;flex:none}.green-icon{background:#eaf8ef;color:var(--green)}.gold-icon{background:#fff5d9;color:#8a6300}.ticket-icon{background:#f0ecff;color:#6551a5}.revenue-icon{font-size:11px}.stat-card .stat{font-size:22px;overflow-wrap:anywhere}.section{margin-top:18px}.dashboard-title{align-items:center}.section-desc{margin:4px 0 0;color:var(--muted);font-size:12px}.dashboard-actions{display:flex;gap:7px;flex-wrap:wrap}.csv-btn{background:#16804d;color:#fff}.pdf-btn{background:#b12d2d;color:#fff}.availability-section{padding:18px}.dashboard-ticket-table table{min-width:600px}.unlimited-pill{display:inline-block;padding:5px 8px;border-radius:999px;background:#eaf8ef;color:#16804d;font-size:9px;font-weight:900;white-space:nowrap}.dashboard-scanner .section-title{margin-bottom:14px}.scanner-inline{display:grid;min-width:0;max-width:100%;grid-template-columns:minmax(280px,1fr) minmax(250px,.65fr);gap:18px;align-items:center}.dashboard-reader{width:100%;max-width:100%;min-height:180px;max-width:500px;margin:auto;border-radius:13px;overflow:hidden;background:#0b1724}.dashboard-reader video{max-width:100%!important;border-radius:12px}.scanner-side{display:grid;gap:8px}.scan-status{font-size:11px;font-weight:800;padding:6px 9px;border-radius:999px;background:#eef1f5;color:#596576;white-space:nowrap}.scan-result{border-radius:11px;padding:11px;font-size:12px;line-height:1.5;min-height:20px}.scan-result.ok{background:#eaf8ef;color:#176b36}.scan-result.error{background:#fdeaea;color:#a32929}.recent-section{padding:18px}.responsive-table{width:100%}
@media(max-width:1150px){.stats-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.scanner-inline{grid-template-columns:1fr}}
@media(max-width:720px){.stats-grid{grid-template-columns:1fr}.stat-card{padding:14px}.stat-card .stat{font-size:21px}.dashboard-title{align-items:stretch}.dashboard-actions{display:grid;grid-template-columns:1fr;gap:7px;width:100%}.dashboard-actions .btn,.recent-section .section-title>.btn{width:100%;text-align:center}.availability-section,.dashboard-scanner,.recent-section{padding:14px}.dashboard-reader{min-height:220px}.scanner-side{width:100%}.scanner-side .btn{width:100%;text-align:center}.responsive-table table{min-width:0}.responsive-table thead{display:none}.responsive-table tbody,.responsive-table tr,.responsive-table td{display:block;width:100%}.responsive-table tr{padding:10px 0;border-bottom:1px solid var(--line)}.responsive-table td{border:0;padding:5px 0;white-space:normal;display:flex;justify-content:space-between;gap:12px;text-align:right}.responsive-table td::before{content:attr(data-label);font-size:10px;color:var(--muted);font-weight:800;text-transform:uppercase;text-align:left}.responsive-table td[colspan]{display:block;text-align:left}.responsive-table td[colspan]::before{display:none}}
</style>
@endsection
