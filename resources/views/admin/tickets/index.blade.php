@extends('admin.layouts.app')
@section('title','Tiket & Check-in')
@section('heading','Tiket & Check-in')
@section('subheading','Scan QR atau masukkan kode tiket untuk verifikasi peserta')
@section('content')
<div class="scanner-layout">
  <div class="card scanner-card">
    <div class="section-title">
      <div>
        <h2>Scan QR Tiket</h2>
        <div class="label" style="margin-top:5px">
          Gunakan kamera HP/laptop panitia untuk memindai QR pada tiket peserta.
        </div>
      </div>
      <span class="scan-status" id="scannerStatus">
      Siap memindai
      </span>
    </div>
    <div id="reader" class="qr-reader">
    </div>
    <div class="scanner-actions">
      <button
      class="btn primary"
      type="button"
      id="startScanner"
      >
      Buka Kamera
    </button>
    <button
    class="btn"
    type="button"
    id="stopScanner"
    style="display:none"
    >
    Matikan Kamera
  </button>
</div>
<div
id="scanResult"
class="scan-result"
aria-live="polite"
>
</div>
</div>
<div class="card">
  <div class="section-title">
    <div>
      <h2>Check-in Manual</h2>
      <div class="label" style="margin-top:5px">
        Masukkan kode tiket jika kamera tidak tersedia.
      </div>
    </div>
  </div>
  <form
  method="POST"
  action="{{ route('admin.tickets.checkin') }}"
  class="manual-checkin"
  >
  @csrf
  <input
  name="ticket_code"
  placeholder="Contoh: TKT-ABC1234567"
  required
  autocomplete="off"
  >
  <button
  class="btn primary"
  type="submit"
  >
  Validasi & Check-in
</button>
</form>
<div
class="notice"
style="margin-top:14px"
>
Tiket hanya dapat digunakan satu kali.
Setelah berhasil check-in, status tiket berubah menjadi
<strong>USED</strong>.
</div>
</div>
</div>
<div class="ticket-statistics">
  <div class="ticket-stat-card">
    <span class="ticket-stat-label">Total Tiket</span>
    <strong>{{ number_format($totalTickets, 0, ',', '.') }}</strong>
  </div>
  <div class="ticket-stat-card used">
    <span class="ticket-stat-label">Sudah Used</span>
    <strong>{{ number_format($usedTickets, 0, ',', '.') }}</strong>
  </div>
  <div class="ticket-stat-card unused">
    <span class="ticket-stat-label">Belum Used</span>
    <strong>{{ number_format($unusedTickets, 0, ',', '.') }}</strong>
  </div>
</div>

<div class="card section tickets-list">
  <div class="section-title" style="align-items:flex-end;flex-wrap:wrap;gap:10px">
    <div>
      <h2>Daftar Tiket</h2>
    </div>
    <div class="ticket-toolbar">
      <form method="GET" class="ticket-filter-form">
        <input name="q" value="{{ $search }}" placeholder="Cari kode, nama, pesanan">
        <select name="gender">
          <option value="">Semua gender</option>
          <option value="Laki-laki" @selected(($gender ?? '') === 'Laki-laki')>Laki-laki</option>
          <option value="Perempuan" @selected(($gender ?? '') === 'Perempuan')>Perempuan</option>
        </select>
        <select name="session">
          <option value="">Semua sesi</option>
          <option value="Sesi 1" @selected(($session ?? '') === 'Sesi 1')>Sesi 1</option>
          <option value="Sesi 2" @selected(($session ?? '') === 'Sesi 2')>Sesi 2</option>
        </select>
        <select name="ticket_type">
          <option value="">Semua tipe tiket</option>
          <option value="VIP" @selected(($ticketType ?? '') === 'VIP')>VIP</option>
          <option value="Reguler" @selected(($ticketType ?? '') === 'Reguler')>Reguler</option>
        </select>
        <select name="status">
          <option value="">Semua status</option>
          <option value="valid" {{ ($status ?? '') === 'valid' ? 'selected' : '' }}>Belum Used</option>
          <option value="used" {{ ($status ?? '') === 'used' ? 'selected' : '' }}>Sudah Used</option>
        </select>
        <button class="btn darkbtn" type="submit">Filter</button>
      </form>
      <div class="ticket-export-actions">
        <span class="export-label">Download:</span>
        <a class="btn pdf-btn" href="{{ route('admin.tickets.export.pdf', array_filter(['gender' => $gender ?? '', 'session' => $session ?? '', 'ticket_type' => $ticketType ?? '', 'q' => $search ?? ''])) }}">PDF Sesuai Filter</a>
        <a class="btn pdf-btn secondary" href="{{ route('admin.tickets.export.pdf') }}">Semua Tiket</a>
      </div>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Kode Tiket</th>
          <th>Peserta</th>
          <th>Jenis Kelamin</th>
          <th>Sesi</th>
          <th>Tipe Tiket</th>
          <th>Zona</th>
          <th>Pesanan</th>
          <th>Status</th>
          <th>Check-in</th>
        </tr>
      </thead>
      <tbody>
        @forelse($tickets as $ticket)
          <tr>
            <td data-label="Kode Tiket">
              <strong>
              {{ $ticket->ticket_code }}
              </strong>
            </td>
            <td data-label="Peserta">
              <strong>{{ $ticket->participant_name }}</strong>
            </td>
            <td data-label="Jenis Kelamin">
              {{ $ticket->gender ?? '-' }}
            </td>
            <td data-label="Sesi">
              {{ $ticket->session ?? '-' }}
            </td>
            <td data-label="Tipe Tiket">
              <span class="badge {{ ($ticket->order->ticketType->name ?? '') === 'VIP' ? 'paid' : 'cancelled' }}">
                {{ $ticket->order->ticketType->name ?? '-' }}
              </span>
            </td>
            <td data-label="Zona">
              <span class="badge paid">{{ $ticket->zone ?? '-' }}</span>
            </td>
            <td data-label="Pesanan">
              {{ $ticket->order->order_code }}
            </td>
            <td data-label="Status">
              <span
              class="badge {{ $ticket->status === 'valid' ? 'paid' : 'cancelled' }}"
              >
              {{ strtoupper($ticket->status) }}
              </span>
            </td>
            <td data-label="Check-in">
              {{ $ticket->checked_in_at?->format('d/m/Y H:i') ?? '—' }}
            </td>
          </tr>
        @empty
        <tr>
          <td colspan="9">
            Belum ada tiket terbit.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
</div>
{{-- ==========================================
PAGINATION
========================================== --}}
@if ($tickets->hasPages())
  <div class="custom-pagination">
    {{-- Previous --}}
    @if ($tickets->onFirstPage())
      <span class="pagination-btn disabled">
      « Previous
      </span>
    @else
    <a
    href="{{ $tickets->previousPageUrl() }}"
    class="pagination-btn"
    >
    « Previous
    </a>
  @endif
  {{-- Nomor halaman --}}
  @foreach ($tickets->getUrlRange(1, $tickets->lastPage()) as $page => $url)
    @if ($page == $tickets->currentPage())
      <span class="pagination-number active">
      {{ $page }}
      </span>
    @else
    <a
    href="{{ $url }}"
    class="pagination-number"
    >
    {{ $page }}
    </a>
  @endif
@endforeach
{{-- Next --}}
@if ($tickets->hasMorePages())
  <a
  href="{{ $tickets->nextPageUrl() }}"
  class="pagination-btn"
  >
  Next »
  </a>
@else
<span class="pagination-btn disabled">
Next »
</span>
@endif
</div>
@endif
@push('styles')
<style>
/* Statistik tiket */
.ticket-statistics {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 14px;
  margin-bottom: 18px;
}
.ticket-stat-card {
  display: flex;
  flex-direction: column;
  gap: 7px;
  padding: 18px;
  border: 1px solid var(--line);
  border-radius: 14px;
  background: #fff;
}
.ticket-stat-label {
  color: var(--muted);
  font-size: 12px;
  font-weight: 700;
}
.ticket-stat-card strong {
  color: #10233f;
  font-size: 26px;
  line-height: 1.2;
}
.ticket-stat-card.used strong { color: #168044; }
.ticket-stat-card.unused strong { color: #a36b12; }

/* ==========================================
SCANNER
========================================== */
.scanner-layout {
display: grid;
grid-template-columns: minmax(0, 1.15fr) minmax(320px, .85fr);
gap: 18px;
}
.scanner-card {
min-width: 0;
}
.qr-reader {
width: 100%;
max-width: 520px;
margin: 12px auto;
border-radius: 16px;
overflow: hidden;
background: #0b1724;
min-height: 80px;
}
.qr-reader video {
border-radius: 12px;
}
.scanner-actions {
display: flex;
gap: 8px;
justify-content: center;
flex-wrap: wrap;
}
.scan-status {
font-size: 11px;
font-weight: 800;
padding: 7px 10px;
border-radius: 999px;
background: #eef1f5;
color: #596576;
}
.scan-result {
margin-top: 14px;
}
.scan-result.ok {
background: #eaf8ef;
color: #176b36;
border-radius: 12px;
padding: 14px;
}
.scan-result.error {
background: #fdeaea;
color: #a32929;
border-radius: 12px;
padding: 14px;
}
.ticket-toolbar {
display: flex;
align-items: center;
justify-content: space-between;
gap: 12px;
flex-wrap: wrap;
width: 100%;
}
.ticket-filter-form,
.ticket-export-actions {
display: flex;
align-items: center;
gap: 8px;
flex-wrap: wrap;
}
.ticket-export-actions {
justify-content: flex-end;
}
.export-label {
font-size: 12px;
font-weight: 800;
color: var(--muted);
margin-right: 2px;
}
.pdf-btn {
text-decoration: none;
background: #8a6417;
color: #fff !important;
border: 1px solid #8a6417;
font-size: 12px;
padding: 9px 12px;
}
.pdf-btn:hover {
background: #6f5012;
}
.pdf-btn.secondary {
background: #10233f;
border-color: #10233f;
}
.manual-checkin {
display: flex;
gap: 9px;
}
.manual-checkin input {
flex: 1;
min-width: 0;
border: 1px solid var(--line);
border-radius: 9px;
padding: 11px 12px;
font: inherit;
}
.notice {
background: #f7f2df;
border: 1px solid #ead9a0;
padding: 13px;
border-radius: 11px;
color: #6c5315;
font-size: 13px;
line-height: 1.5;
}
/* ==========================================
PAGINATION
========================================== */
.custom-pagination {
display: flex;
align-items: center;
flex-wrap: wrap;
gap: 6px;
margin-top: 20px;
margin-bottom: 20px;
}
.pagination-btn,
.pagination-number {
display: inline-flex;
align-items: center;
justify-content: center;
min-height: 36px;
box-sizing: border-box;
border: 1px solid var(--line);
border-radius: 8px;
background: #fff;
color: #10233f;
text-decoration: none;
font-size: 13px;
line-height: 1;
}
.pagination-btn {
padding: 0 12px;
}
.pagination-number {
width: 36px;
}
.pagination-number:hover,
.pagination-btn:hover {
background: #f4f6f8;
}
.pagination-number.active {
background: #10233f;
border-color: #10233f;
color: #fff;
}
.pagination-btn.disabled {
color: #9aa4af;
background: #f7f8fa;
cursor: not-allowed;
}
/* ==========================================
TABLE MOBILE
========================================== */
@media (max-width: 720px) {
.ticket-statistics {
  grid-template-columns: 1fr;
}
.ticket-stat-card { padding: 14px; }
.ticket-stat-card strong { font-size: 23px; }
.tickets-list .table-wrap {
overflow: visible;
}
.tickets-list table {
min-width: 0;
}
.tickets-list thead {
display: none;
}
.tickets-list tbody,
.tickets-list tr,
.tickets-list td {
display: block;
width: 100%;
}
.tickets-list tr {
padding: 12px 0;
border-bottom: 1px solid var(--line);
}
.tickets-list tr:last-child {
border-bottom: 0;
}
.tickets-list td {
display: grid;
grid-template-columns: 90px minmax(0, 1fr);
gap: 10px;
padding: 7px 0;
border: 0;
white-space: normal;
text-align: left;
align-items: start;
}
.tickets-list td::before {
content: attr(data-label);
font-size: 10px;
font-weight: 800;
text-transform: uppercase;
color: var(--muted);
padding-top: 3px;
}
.tickets-list td[colspan] {
display: block;
}
.tickets-list td[colspan]::before {
display: none;
}
}
/* ==========================================
SCANNER RESPONSIVE
========================================== */
@media (max-width: 900px) {
.scanner-layout {
grid-template-columns: 1fr;
}
.ticket-toolbar {
align-items: stretch;
}
.ticket-filter-form,
.ticket-export-actions {
width: 100%;
}
.ticket-export-actions {
justify-content: flex-start;
}
}
@media (max-width: 720px) {
.manual-checkin {
flex-direction: column;
}
.manual-checkin .btn {
width: 100%;
text-align: center;
}
.qr-reader {
max-width: 100%;
}
.custom-pagination {
width: 100%;
justify-content: flex-start;
}
.pagination-btn,
.pagination-number {
min-height: 36px;
}
}
.scanner-actions .btn{min-width:150px}.manual-checkin input{min-width:0}@media (max-width:720px){.scanner-actions{display:grid!important;grid-template-columns:1fr!important;width:100%!important}.scanner-actions .btn{width:100%!important;min-width:0}.manual-checkin{display:grid!important;grid-template-columns:1fr!important;width:100%}.manual-checkin input,.manual-checkin .btn{width:100%!important}.tickets-list{overflow:hidden}.custom-pagination{justify-content:center}.custom-pagination .pagination-btn{flex:1 1 auto}.custom-pagination .pagination-number{flex:0 0 36px}}
.tickets-list .section-title form{display:flex;gap:8px;flex-wrap:wrap}.tickets-list .section-title form input,.tickets-list .section-title form select{min-width:150px}.tickets-list .section-title form .btn{min-height:42px}
@media(max-width:720px){.tickets-list .section-title form{width:100%;display:grid;grid-template-columns:1fr;}.tickets-list .section-title form input,.tickets-list .section-title form select,.tickets-list .section-title form .btn{width:100%;min-width:0}.tickets-list .table-wrap{overflow:visible}.tickets-list table{min-width:0}.tickets-list thead{display:none}.tickets-list tbody,.tickets-list tr,.tickets-list td{display:block;width:100%}.tickets-list tr{padding:12px 0;border-bottom:1px solid var(--line)}.tickets-list td{display:grid;grid-template-columns:90px minmax(0,1fr);gap:10px;padding:7px 0;border:0;white-space:normal;text-align:left}.tickets-list td::before{content:attr(data-label);font-size:10px;font-weight:800;text-transform:uppercase;color:var(--muted)}}
</style>
@endpush
@push('scripts')
<script
src="https://unpkg.com/html5-qrcode"
type="text/javascript"
></script>
<script>
(() => {
const readerId = "reader";
const startBtn =
document.getElementById("startScanner");
const stopBtn =
document.getElementById("stopScanner");
const status =
document.getElementById("scannerStatus");
const result =
document.getElementById("scanResult");
const csrf =
@json(csrf_token());
let scanner = null;
let busy = false;
function showResult(message, ok) {
result.className =
"scan-result " + (ok ? "ok" : "error");
result.innerHTML = message;
}
async function verify(decodedText) {
if (busy) return;
busy = true;
status.textContent =
"Memverifikasi...";
try {
const response = await fetch(
@json(route('admin.tickets.scan')),
{
method: "POST",
headers: {
"Content-Type": "application/json",
"Accept": "application/json",
"X-CSRF-TOKEN": csrf
},
body: JSON.stringify({
code: decodedText
})
}
);
const data =
await response.json();
if (!response.ok || !data.ok) {
throw new Error(
data.message ||
"Tiket tidak valid."
);
}
showResult(
"<strong>✓ Check-in berhasil</strong><br>" +
"Peserta: <strong>" +
escapeHtml(data.ticket.name) +
"</strong><br>" +
"Kode: " +
escapeHtml(data.ticket.code) +
"<br>" +
"Waktu: " +
escapeHtml(data.ticket.checked_in_at),
true
);
status.textContent =
"Berhasil";
if (scanner) {
await scanner
.stop()
.catch(() => {});
scanner.clear();
scanner = null;
}
startBtn.style.display =
"inline-block";
stopBtn.style.display =
"none";
} catch (e) {
showResult(
"<strong>Gagal:</strong> " +
escapeHtml(e.message),
false
);
status.textContent =
"Scan ditolak";
} finally {
setTimeout(() => {
busy = false;
}, 1000);
}
}
function escapeHtml(value) {
return String(value).replace(
/[&<>"']/g,
c => ({
'&': '&amp;',
'<': '&lt;',
'>': '&gt;',
'"': '&quot;',
"'": '&#039;'
}[c])
);
}
startBtn.addEventListener(
"click",
async () => {
result.className =
"scan-result";
result.textContent = "";
try {
scanner =
new Html5Qrcode(readerId);
const config = {
fps: 10,
qrbox: {
width: 250,
height: 250
}
};
await scanner.start(
{
facingMode: "environment"
},
config,
verify,
() => {}
);
status.textContent =
"Kamera aktif";
startBtn.style.display =
"none";
stopBtn.style.display =
"inline-block";
} catch (e) {
scanner = null;
status.textContent =
"Kamera tidak tersedia";
showResult(
"Kamera tidak dapat dibuka. " +
"Pastikan izin kamera diberikan " +
"dan gunakan HTTPS (atau localhost).",
false
);
}
}
);
stopBtn.addEventListener(
"click",
async () => {
if (scanner) {
await scanner
.stop()
.catch(() => {});
scanner.clear();
scanner = null;
}
status.textContent =
"Kamera dimatikan";
startBtn.style.display =
"inline-block";
stopBtn.style.display =
"none";
}
);
})();
</script>
@endpush
@endsection
```