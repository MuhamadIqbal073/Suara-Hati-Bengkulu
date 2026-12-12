@extends('admin.layouts.app')
@section('title','Pembayaran')
@section('heading','Pembayaran')
@section('subheading','Verifikasi manual pembayaran QRIS peserta')
@section('content')
<div class="filters payments-filter"><form method="GET" style="display:flex;gap:8px"><select name="status"><option value="">Semua status</option>@foreach(['pending','waiting_verification','paid','rejected'] as $s)<option value="{{ $s }}" @selected($status===$s)>{{ strtoupper(str_replace('_',' ',$s)) }}</option>@endforeach</select><button class="btn darkbtn">Filter</button></form></div>
<div class="card responsive-admin-list payments-list"><div class="table-wrap"><table><thead><tr><th>Pesanan</th><th>Peserta</th><th>Metode</th><th>Nominal</th><th>Status</th><th>Bukti</th><th>Verifikasi</th></tr></thead><tbody>
@forelse($payments as $payment)
<tr>
<td data-label="Pesanan"><strong>{{ $payment->order->order_code }}</strong><br><span class="label">{{ $payment->order->ticketType->name }} × {{ $payment->order->quantity }}</span></td>
<td data-label="Peserta"><strong>{{ $payment->order->name }}</strong><br><span class="label">{{ $payment->order->email }}</span><br><span class="label">{{ collect($payment->order->participants ?? [])->where('gender','Laki-laki')->count() }} L · {{ collect($payment->order->participants ?? [])->where('gender','Perempuan')->count() }} P</span></td>
<td data-label="Metode"><strong>{{ $payment->method }}</strong></td>
<td data-label="Nominal">Rp{{ number_format($payment->amount,0,',','.') }}</td>
<td data-label="Status"><span class="badge {{ $payment->status }}">{{ strtoupper(str_replace('_',' ',$payment->status)) }}</span>@if($payment->note)<div class="label payment-note">{{ $payment->note }}</div>@endif</td>
<td data-label="Bukti">@if($payment->proof)<a class="proof-link" href="{{ asset('storage/'.$payment->proof) }}" target="_blank"><img class="proof" src="{{ asset('storage/'.$payment->proof) }}" alt="Bukti pembayaran"></a>@else<span class="label">Belum ada bukti</span>@endif</td>
<td data-label="Verifikasi">
@if($payment->status === 'waiting_verification' && filled($payment->proof))
<div class="verify-actions">
<form method="POST" action="{{ route('admin.payments.approve',$payment) }}">@csrf<input type="hidden" name="note" value="Pembayaran diverifikasi admin."><button class="btn successbtn" onclick="return confirm('Pastikan bukti pembayaran sudah diperiksa. Terima pembayaran ini?')">Terima</button></form>
<form method="POST" action="{{ route('admin.payments.reject',$payment) }}">@csrf<div class="reject-row"><input name="note" placeholder="Alasan penolakan" required><button class="btn danger" onclick="return confirm('Tolak bukti pembayaran ini?')">Tolak</button></div></form>
</div>
@elseif($payment->status === 'paid')
<div class="payment-verified"><span class="label">Diverifikasi {{ $payment->verified_at?->format('d/m/Y H:i') }}</span><form method="POST" action="{{ route('admin.payments.resend-ticket',$payment) }}">@csrf<button class="btn" onclick="return confirm('Kirim ulang tiket ke email peserta?')">Kirim Ulang Tiket</button></form></div>
@elseif(blank($payment->proof))
<span class="label">Belum ada bukti pembayaran. Tidak dapat diterima.</span>
@else
<span class="label">Menunggu verifikasi.</span>
@endif
</td>
</tr>
@empty<tr><td colspan="7">Belum ada data pembayaran.</td></tr>@endforelse
</tbody></table></div></div>
<style>
.payment-note{margin-top:5px;white-space:normal}.verify-actions{display:grid;gap:8px}.payment-verified{display:grid;gap:8px}.payment-verified .btn{width:100%}.verify-actions form{margin:0}.reject-row{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:6px}.reject-row input{width:100%;min-width:0;border:1px solid var(--line);border-radius:9px;padding:10px 11px}.proof-link{display:inline-block;max-width:100%}
@media(max-width:720px){.payments-filter{width:100%}.payments-filter form{width:100%!important;display:grid!important;grid-template-columns:1fr auto;gap:8px}.payments-filter select{width:100%}.payments-filter .btn{min-width:90px}.payments-list .table-wrap{overflow:visible}.payments-list table{min-width:0}.payments-list thead{display:none}.payments-list tbody,.payments-list tr,.payments-list td{display:block;width:100%}.payments-list tr{padding:14px 0;border-bottom:1px solid var(--line)}.payments-list tr:last-child{border-bottom:0}.payments-list td{display:grid;grid-template-columns:90px minmax(0,1fr);gap:10px;padding:8px 0;border:0;white-space:normal;text-align:left;align-items:start}.payments-list td::before{content:attr(data-label);font-size:10px;font-weight:800;text-transform:uppercase;color:var(--muted);padding-top:3px}.payments-list td[colspan]{display:block}.payments-list td[colspan]::before{display:none}.payments-list .proof{width:150px;height:auto;max-height:190px}.verify-actions .btn{width:100%}.reject-row{grid-template-columns:1fr}.reject-row .btn{width:100%}}
</style><div class="pagination">{{ $payments->links() }}</div>
@endsection
