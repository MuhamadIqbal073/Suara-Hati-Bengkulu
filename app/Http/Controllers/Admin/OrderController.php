<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Services\SimplePdf;

class OrderController extends Controller
{
    private function filteredQuery(Request $request)
    {
        $status = $request->string('status')->toString();
        $search = trim($request->string('q')->toString());

        $query = Order::with(['ticketType.event', 'payment', 'tickets'])->latest();

        if ($status && in_array($status, ['pending', 'paid', 'expired', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $status = $request->string('status')->toString();
        $search = $request->string('q')->toString();
        $orders = $this->filteredQuery($request)->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'search'));
    }

    public function print(Request $request)
    {
        $status = $request->string('status')->toString();
        $search = $request->string('q')->toString();
        $orders = $this->filteredQuery($request)->get();

        return view('admin.orders.print', compact('orders', 'status', 'search'));
    }

    public function export(Request $request)
    {
        $orders = $this->filteredQuery($request)->get();
        $filename = 'data-pesanan-suara-hati-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Kode Pesanan', 'Nama Pemesan', 'Email', 'No. HP', 'Data Peserta / Gender / Zona / Sesi / HP',
                'Tipe Tiket', 'Jumlah', 'Harga Satuan', 'Total', 'Metode Pembayaran',
                'Status Pembayaran', 'Status Pesanan', 'Kode Tiket', 'Dibuat',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_code,
                    $order->name,
                    $order->email,
                    $order->phone,
                    collect($order->participants ?? [])->map(function ($participant) {
                        return ($participant['name'] ?? '-') . ' / ' . ($participant['gender'] ?? '-') . ' / Zona ' . ($participant['zone'] ?? '-') . ' / ' . ($participant['session'] ?? '-') . ' / ' . ($participant['phone'] ?? '-');
                    })->implode('; '),
                    $order->ticketType?->name,
                    $order->quantity,
                    $order->unit_price,
                    $order->total_price,
                    $order->payment?->method,
                    $order->payment?->status,
                    $order->status,
                    $order->tickets->pluck('ticket_code')->implode(', '),
                    $order->created_at?->format('d/m/Y H:i'),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(Request $request)
    {
        $orders = $this->filteredQuery($request)->get();
        $pdf = new SimplePdf('landscape');
        $margin = 34;
        $usable = $pdf->width() - ($margin * 2);
        $columns = [
            ['No', 22], ['Kode', 56], ['Peserta / Email', 112], ['HP', 68],
            ['Tiket', 66], ['Qty', 28], ['Total', 62], ['Metode', 52],
            ['Bayar', 55], ['Order', 55], ['Sesi', 55], ['Kode Tiket', 92], ['Dibuat', 68],
        ];
        $scale = $usable / array_sum(array_column($columns, 1));
        foreach ($columns as &$col) $col[1] *= $scale;
        unset($col);

        $page = 1;
        $index = 0;
        $rowsPerPage = 18;
        $totalPages = max(1, (int) ceil(max(1, $orders->count()) / $rowsPerPage));

        do {
            $commands = [];
            $y = $pdf->height() - 38;
            SimplePdf::textColor($commands, 0.55, 0.39, 0.08);
            SimplePdf::text($commands, $margin, $y, 'DATA PESANAN SUARA HATI BENGKULU', 16, true);
            SimplePdf::textColor($commands, 0.30, 0.34, 0.40);
            SimplePdf::text($commands, $margin, $y - 17, 'Dicetak: ' . now()->format('d/m/Y H:i') . ' WIB', 8);
            SimplePdf::text($commands, $pdf->width() - $margin - 70, $y, "Halaman {$page}/{$totalPages}", 8, true);
            SimplePdf::textColor($commands, 0.08, 0.13, 0.20);
            $y -= 35;

            $x = $margin;
            $headerH = 22;
            foreach ($columns as [$label, $w]) {
                SimplePdf::fillColor($commands, 0.95, 0.89, 0.70);
                SimplePdf::rect($commands, $x, $y - $headerH, $w, $headerH, true);
                SimplePdf::textColor($commands, 0.08, 0.13, 0.20);
                SimplePdf::text($commands, $x + 3, $y - 14, $label, 6.7, true);
                $x += $w;
            }
            SimplePdf::fillColor($commands, 1, 1, 1);
            SimplePdf::textColor($commands, 0.08, 0.13, 0.20);
            $y -= $headerH;

            $slice = $orders->slice($index, $rowsPerPage);
            if ($slice->isEmpty()) {
                SimplePdf::rect($commands, $margin, $y - 28, $usable, 28, false);
                SimplePdf::text($commands, $margin + 8, $y - 18, 'Belum ada pesanan.', 8);
                $y -= 28;
            }

            foreach ($slice as $order) {
                $values = [
                    (string) ($index + 1),
                    $order->order_code,
                    $order->name . ' / ' . $order->email,
                    $order->phone,
                    $order->ticketType?->name ?? '-',
                    (string) $order->quantity,
                    'Rp' . number_format($order->total_price, 0, ',', '.'),
                    $order->payment?->method ?? '-',
                    strtoupper(str_replace('_', ' ', $order->payment?->status ?? 'pending')),
                    strtoupper($order->status),
                    collect($order->participants ?? [])->pluck('session')->filter()->unique()->implode(', ') ?: '-',
                    $order->tickets->pluck('ticket_code')->implode(', ') ?: '-',
                    $order->created_at?->format('d/m/Y H:i') ?? '-',
                ];
                $rowH = 24;
                $x = $margin;
                foreach ($columns as $i => [$label, $w]) {
                    SimplePdf::rect($commands, $x, $y - $rowH, $w, $rowH, false);
                    $max = max(5, (int) floor($w / 4.4));
                    $value = SimplePdf::trunc($values[$i], $max);
                    SimplePdf::text($commands, $x + 3, $y - 15, $value, 6.3, $i === 0 || $i === 1);
                    $x += $w;
                }
                $y -= $rowH;
                $index++;
            }

            SimplePdf::text($commands, $margin, 17, 'Filter: ' . ($request->string('status')->toString() ?: 'SEMUA STATUS') . ($request->string('q')->toString() ? ' | Pencarian: ' . $request->string('q')->toString() : ''), 7);
            $pdf->addPage($commands);
            $page++;
        } while ($index < $orders->count() || ($orders->count() === 0 && $page === 1));

        return $pdf->download('data-pesanan-suara-hati-' . now()->format('Y-m-d-His') . '.pdf');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            $order->load(['ticketType', 'payment']);

            if ($order->payment?->proof) {
                Storage::disk('public')->delete($order->payment->proof);
            }

            $ticketType = $order->ticketType()->lockForUpdate()->first();
            if ($ticketType) {
                $ticketType->decrement('sold', min($order->quantity, $ticketType->sold));
            }

            $order->delete();
        });

        return back()->with('success', 'Data pesanan berhasil dihapus. Kuota tiket telah dikembalikan.');
    }
}
