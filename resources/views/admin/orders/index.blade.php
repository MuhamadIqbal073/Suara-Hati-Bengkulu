@extends('admin.layouts.app')

@section('title','Pesanan')

@section('heading','Pesanan')

@section('subheading','Daftar seluruh transaksi peserta')

@section('content')

<div class="section-title" style="align-items:flex-end;flex-wrap:wrap;gap:10px">

    <div class="filters" style="margin:0">
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap">
            <input
                name="q"
                value="{{ $search }}"
                placeholder="Cari kode, nama, email, HP"
            >

            <select name="status">
                <option value="">Semua status</option>

                @foreach(['pending','paid','expired','cancelled'] as $s)
                    <option value="{{ $s }}" @selected($status === $s)>
                        {{ strtoupper($s) }}
                    </option>
                @endforeach
            </select>

            <button class="btn darkbtn">
                Cari
            </button>
        </form>
    </div>

    <div class="order-export-actions" style="display:flex;gap:8px;flex-wrap:wrap">
        <a
            class="btn primary"
            href="{{ route('admin.orders.print', request()->query()) }}"
            target="_blank"
        >
            🖨 Print Data
        </a>

        <a
            class="btn"
            style="background:#16804d;color:#fff"
            href="{{ route('admin.orders.export', request()->query()) }}"
        >
            ↓ CSV
        </a>

        <a
            class="btn"
            style="background:#b12d2d;color:#fff"
            href="{{ route('admin.orders.export.pdf', request()->query()) }}"
        >
            ↓ PDF
        </a>
    </div>

</div>


<div class="card responsive-admin-list orders-list">

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Detail</th>
                    <th>Kode</th>
                    <th>Peserta</th>
                    <th>Tiket</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Order</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($orders as $order)
                    @php
                        $participants = collect($order->participants ?? []);
                    @endphp

                    <tr>
                        <td data-label="Detail">
                            <button
                                type="button"
                                class="btn order-detail-trigger"
                                data-order-code="{{ $order->order_code }}"
                                data-buyer-name="{{ $order->name }}"
                                data-buyer-email="{{ $order->email ?? '—' }}"
                                data-buyer-phone="{{ $order->phone ?? '—' }}"
                                data-ticket-type="{{ $order->ticketType?->name ?? '—' }}"
                                data-quantity="{{ $order->quantity }}"
                                data-total="Rp{{ number_format($order->total_price,0,',','.') }}"
                                data-payment-status="{{ strtoupper(str_replace('_',' ',$order->payment?->status ?? 'pending')) }}"
                                data-payment-method="{{ $order->payment?->method ?? '—' }}"
                                data-order-status="{{ strtoupper($order->status) }}"
                                data-created-at="{{ $order->created_at?->format('d/m/Y H:i') ?? '—' }}"
                                data-participants="{{ $participants->values()->toJson() }}"
                                aria-label="Lihat detail pesanan {{ $order->order_code }}"
                            >
                                Detail
                            </button>
                        </td>

                        <td data-label="Kode">
                            <strong>{{ $order->order_code }}</strong>
                        </td>

                        <td data-label="Peserta">
                            {{ $order->name }}<br>
                            <span class="label">{{ $order->email }}</span><br>
                            <span class="label">{{ $order->phone }}</span><br>
                            <span class="label">{{ $participants->where('gender','Laki-laki')->count() }} L · {{ $participants->where('gender','Perempuan')->count() }} P</span>
                        </td>

                        <td data-label="Tiket">
                            {{ $order->ticketType->name }}
                        </td>

                        <td data-label="Qty">
                            {{ $order->quantity }}
                        </td>

                        <td data-label="Total">
                            Rp{{ number_format($order->total_price,0,',','.') }}
                        </td>

                        <td data-label="Pembayaran">
                            <span class="badge {{ $order->payment?->status ?? 'pending' }}">
                                {{ strtoupper(str_replace('_',' ',$order->payment?->status ?? 'pending')) }}
                            </span>
                            <br>
                            <span class="label">
                                {{ $order->payment?->method ?? '—' }}
                            </span>
                        </td>

                        <td data-label="Order">
                            <span class="badge {{ $order->status }}">
                                {{ strtoupper($order->status) }}
                            </span>
                        </td>

                        <td data-label="Dibuat">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </td>

                        <td data-label="Aksi">
                            <form
                                method="POST"
                                action="{{ route('admin.orders.destroy',$order) }}"
                                onsubmit="return confirm('Hapus pesanan {{ $order->order_code }}? Data pembayaran dan tiket terkait juga akan dihapus.')"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="btn danger" type="submit">
                                    Hapus
                                </button>
                            </form>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="10">
                            Belum ada pesanan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


<style>

/* =========================================
   RESPONSIVE KHUSUS HP
   Desktop TIDAK DIUBAH
   ========================================= */

@media (max-width: 720px) {

    /* Header/filter */
    .section-title {
        width: 100%;
        align-items: stretch !important;
    }

    .section-title > div {
        width: 100%;
    }


    /* =========================
       FORM PENCARIAN
       ========================= */

    .section-title .filters form {
        width: 100%;
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
    }

    .section-title .filters input,
    .section-title .filters select,
    .section-title .filters button {
        width: 100%;
        box-sizing: border-box;
    }


    /* =========================
       BUTTON PRINT / CSV / PDF
       ========================= */

    .order-export-actions {
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
        width: 100% !important;
    }

    .order-export-actions .btn {
        width: 100% !important;
        box-sizing: border-box;
        text-align: center;
        justify-content: center;
    }


    /* =========================
       TABEL PESANAN
       ========================= */

    .orders-list .table-wrap {
        overflow: visible;
    }

    .orders-list table {
        min-width: 0;
    }

    .orders-list thead {
        display: none;
    }

    .orders-list tbody,
    .orders-list tr,
    .orders-list td {
        display: block;
        width: 100%;
    }

    .orders-list tr {
        padding: 12px 0;
        border-bottom: 1px solid var(--line);
    }

    .orders-list tr:last-child {
        border-bottom: 0;
    }

    .orders-list td {
        display: grid;
        grid-template-columns: 88px minmax(0, 1fr);
        gap: 10px;
        padding: 7px 0;
        border: 0;
        white-space: normal;
        text-align: left;
        align-items: start;
    }

    .orders-list td::before {
        content: attr(data-label);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--muted);
        padding-top: 2px;
    }

    .orders-list td form {
        width: 100%;
    }

    .orders-list td .btn {
        width: 100%;
    }

    .orders-list td[colspan] {
        display: block;
    }

    .orders-list td[colspan]::before {
        display: none;
    }

}

</style>


<div class="pagination">
    {{ $orders->links() }}
</div>


{{-- Modal detail pesanan; tidak memerlukan route atau perubahan database. --}}
<div
    class="order-detail-modal"
    id="orderDetailModal"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-labelledby="orderDetailTitle"
>
    <div class="order-detail-dialog">
        <div class="order-detail-header">
            <div>
                <h2 id="orderDetailTitle">Detail Pesanan</h2>
                <p>Kode: <strong id="detailOrderCode">—</strong></p>
            </div>
            <button type="button" class="order-detail-close" data-close-order-detail aria-label="Tutup detail">&times;</button>
        </div>

        <div class="order-detail-summary">
            <div class="order-detail-item"><span>Nama pemesan</span><strong id="detailBuyerName">—</strong></div>
            <div class="order-detail-item"><span>Email</span><strong id="detailBuyerEmail">—</strong></div>
            <div class="order-detail-item"><span>Nomor HP</span><strong id="detailBuyerPhone">—</strong></div>
            <div class="order-detail-item"><span>Tipe tiket</span><strong id="detailTicketType">—</strong></div>
            <div class="order-detail-item"><span>Jumlah tiket</span><strong id="detailQuantity">—</strong></div>
            <div class="order-detail-item"><span>Total pembayaran</span><strong id="detailTotal">—</strong></div>
            <div class="order-detail-item"><span>Status pembayaran</span><strong id="detailPaymentStatus">—</strong></div>
            <div class="order-detail-item"><span>Metode pembayaran</span><strong id="detailPaymentMethod">—</strong></div>
            <div class="order-detail-item"><span>Status pesanan</span><strong id="detailOrderStatus">—</strong></div>
            <div class="order-detail-item"><span>Tanggal pesanan</span><strong id="detailCreatedAt">—</strong></div>
        </div>

        <div class="order-detail-participants">
            <h3>Data Peserta</h3>
            <div class="order-detail-table-wrap">
                <table class="order-detail-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Jenis kelamin</th>
                            <th>Sesi</th>
                            <th>Zona</th>
                            <th>Nomor HP</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody id="detailParticipantsBody">
                        <tr><td colspan="7">Data peserta belum tersedia.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="order-detail-footer">
            <button type="button" class="btn darkbtn" data-close-order-detail>Tutup</button>
        </div>
    </div>
</div>

<style>
    .order-detail-trigger {
        background: #1d4ed8;
        color: #fff;
        white-space: nowrap;
    }

    .order-detail-trigger:hover {
        background: #1e40af;
    }

    .order-detail-modal {
        position: fixed;
        inset: 0;
        z-index: 10000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(15, 23, 42, .68);
    }

    .order-detail-modal.is-open {
        display: flex;
    }

    .order-detail-dialog {
        width: min(100%, 980px);
        max-height: 92vh;
        overflow: auto;
        padding: 24px;
        border-radius: 16px;
        background: #fff;
        color: #172033;
        box-shadow: 0 24px 80px rgba(0, 0, 0, .28);
    }

    .order-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .order-detail-header h2 {
        margin: 0 0 6px;
        font-size: 22px;
        line-height: 1.3;
    }

    .order-detail-header p {
        margin: 0;
        color: #64748b;
        overflow-wrap: anywhere;
    }

    .order-detail-close {
        flex: 0 0 auto;
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 9px;
        background: #f1f5f9;
        color: #334155;
        font-size: 26px;
        line-height: 1;
        cursor: pointer;
    }

    .order-detail-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .order-detail-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #f8fafc;
    }

    .order-detail-item span {
        color: #64748b;
        font-size: 12px;
    }

    .order-detail-item strong {
        overflow-wrap: anywhere;
        font-size: 14px;
    }

    .order-detail-participants {
        margin-top: 24px;
    }

    .order-detail-participants h3 {
        margin: 0 0 12px;
        font-size: 17px;
    }

    .order-detail-table-wrap {
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
    }

    .order-detail-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
    }

    .order-detail-table th,
    .order-detail-table td {
        padding: 11px 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        vertical-align: top;
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .order-detail-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
    }

    .order-detail-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .order-detail-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .order-detail-modal {
            padding: 8px;
        }

        .order-detail-dialog {
            max-height: 95vh;
            padding: 16px;
            border-radius: 12px;
        }

        .order-detail-header h2 {
            font-size: 19px;
        }

        .order-detail-summary {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('orderDetailModal');
        const participantsBody = document.getElementById('detailParticipantsBody');
        let lastTrigger = null;

        if (!modal || !participantsBody) return;

        const setText = function (id, value) {
            const element = document.getElementById(id);
            if (element) element.textContent = value || '—';
        };

        const addCell = function (row, value) {
            const cell = document.createElement('td');
            cell.textContent = value === null || value === undefined || value === '' ? '—' : String(value);
            row.appendChild(cell);
        };

        const closeModal = function () {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (lastTrigger) lastTrigger.focus();
        };

        document.querySelectorAll('.order-detail-trigger').forEach(function (button) {
            button.addEventListener('click', function () {
                lastTrigger = button;

                setText('detailOrderCode', button.dataset.orderCode);
                setText('detailBuyerName', button.dataset.buyerName);
                setText('detailBuyerEmail', button.dataset.buyerEmail);
                setText('detailBuyerPhone', button.dataset.buyerPhone);
                setText('detailTicketType', button.dataset.ticketType);
                setText('detailQuantity', button.dataset.quantity);
                setText('detailTotal', button.dataset.total);
                setText('detailPaymentStatus', button.dataset.paymentStatus);
                setText('detailPaymentMethod', button.dataset.paymentMethod);
                setText('detailOrderStatus', button.dataset.orderStatus);
                setText('detailCreatedAt', button.dataset.createdAt);

                participantsBody.replaceChildren();
                let participants = [];
                try {
                    participants = JSON.parse(button.dataset.participants || '[]');
                } catch (error) {
                    participants = [];
                }

                if (!Array.isArray(participants) || participants.length === 0) {
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');
                    cell.colSpan = 7;
                    cell.textContent = 'Data peserta belum tersedia.';
                    row.appendChild(cell);
                    participantsBody.appendChild(row);
                } else {
                    participants.forEach(function (participant, index) {
                        const row = document.createElement('tr');
                        addCell(row, index + 1);
                        addCell(row, participant.name);
                        addCell(row, participant.gender);
                        addCell(row, participant.session);
                        addCell(row, participant.zone);
                        addCell(row, participant.phone);
                        addCell(row, participant.email);
                        participantsBody.appendChild(row);
                    });
                }

                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                const closeButton = modal.querySelector('.order-detail-close');
                if (closeButton) closeButton.focus();
            });
        });

        modal.querySelectorAll('[data-close-order-detail]').forEach(function (button) {
            button.addEventListener('click', closeModal);
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeModal();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });
    });
</script>

@endsection