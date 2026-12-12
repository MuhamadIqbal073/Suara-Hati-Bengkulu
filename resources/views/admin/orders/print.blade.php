<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Data Pesanan — Suara Hati Bengkulu</title>
<style>
*{box-sizing:border-box}body{font-family:Arial,Helvetica,sans-serif;color:#172033;margin:24px;font-size:12px}.head{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:18px}.title{font-size:22px;font-weight:800;margin:0 0 5px}.muted{color:#667085}.summary{margin:4px 0 16px}.table-wrap{overflow:visible}table{width:100%;border-collapse:collapse}th,td{border:1px solid #cfd5dc;padding:7px 6px;text-align:left;vertical-align:top}th{background:#f1f3f5;font-size:10px;text-transform:uppercase}td{font-size:10px}.right{text-align:right}.no-print{margin-bottom:16px}.btn{border:0;padding:9px 13px;border-radius:7px;background:#071d32;color:#fff;font-weight:700;cursor:pointer;margin-right:6px}@media print{body{margin:0;font-size:9px}.no-print{display:none}.head{margin-bottom:8px}.title{font-size:18px}.summary{margin:4px 0 10px}table{width:100%;table-layout:fixed;border-collapse:collapse;page-break-inside:auto}thead{display:table-header-group}tfoot{display:table-footer-group}tr{page-break-inside:avoid;page-break-after:auto}th,td{padding:4px 3px;overflow-wrap:anywhere;word-break:break-word}th{font-size:8px}td{font-size:8px}@page{size:A4 landscape;margin:8mm}}
</style>
</head>
<body>
<div class="no-print"><button class="btn" onclick="window.print()">Print / Simpan PDF</button><button class="btn" onclick="window.close()">Tutup</button></div>
<div class="head"><div><h1 class="title">Data Pesanan Suara Hati Bengkulu</h1><div class="muted">Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</div></div><div class="right"><strong>{{ $orders->count() }} pesanan</strong></div></div>
<div class="summary">Filter: <strong>{{ $status ? strtoupper($status) : 'SEMUA STATUS' }}</strong> @if($search) · Pencarian: <strong>{{ $search }}</strong>@endif</div>
<div class="table-wrap"><table><thead><tr><th>No</th><th>Kode</th><th>Peserta</th><th>Kontak</th><th>Tiket</th><th>Qty</th><th>Total</th><th>Metode</th><th>Pembayaran</th><th>Pesanan</th><th>Kode Tiket</th><th>Dibuat</th></tr></thead><tbody>
@forelse($orders as $i => $order)
<tr><td>{{ $i + 1 }}</td><td><strong>{{ $order->order_code }}</strong></td><td>{{ $order->name }}<br>{{ collect($order->participants ?? [])->map(fn($p) => ($p['name'] ?? '-') . ' / ' . ($p['gender'] ?? '-') . ' / ' . ($p['session'] ?? '-') . ' / ' . ($p['phone'] ?? '-'))->implode('; ') }}</td><td>{{ $order->email }}<br>{{ $order->phone }}</td><td>{{ $order->ticketType?->name }}</td><td>{{ $order->quantity }}</td><td>Rp{{ number_format($order->total_price,0,',','.') }}</td><td>{{ $order->payment?->method ?? '—' }}</td><td>{{ strtoupper(str_replace('_',' ',$order->payment?->status ?? 'pending')) }}</td><td>{{ strtoupper($order->status) }}</td><td>{{ $order->tickets->pluck('ticket_code')->implode(', ') ?: '—' }}</td><td>{{ $order->created_at?->format('d/m/Y H:i') }}</td></tr>
@empty<tr><td colspan="12">Belum ada pesanan.</td></tr>@endforelse
</tbody></table></div>
</body></html>
