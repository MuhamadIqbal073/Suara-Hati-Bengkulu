<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\SimplePdf;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->toString();
        $gender = $request->string('gender')->toString();
        $session = $request->string('session')->toString();
        $ticketType = $request->string('ticket_type')->toString();
        $status = $request->string('status')->toString();

        // Statistik dihitung dari seluruh tiket, tidak terpengaruh filter daftar.
        $totalTickets = Ticket::count();
        $usedTickets = Ticket::where('status', 'used')->count();
        $unusedTickets = Ticket::where('status', 'valid')->count();

        $query = Ticket::with('order.ticketType')->latest();
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                  ->orWhere('participant_name', 'like', "%{$search}%")
                  ->orWhereHas('order', function ($sub) use ($search) {
                      $sub->where('order_code', 'like', "%{$search}%")
                          ->orWhere('name', 'like', "%{$search}%");
                  });
            });
        }
        if (in_array($gender, ['Laki-laki', 'Perempuan'], true)) {
            $query->where('gender', $gender);
        }

        if (in_array($session, ['Sesi 1', 'Sesi 2'], true)) {
            $query->where('session', $session);
        }

        if (in_array($ticketType, ['VIP', 'Reguler'], true)) {
            $query->whereHas('order.ticketType', function ($sub) use ($ticketType) {
                $sub->where('name', $ticketType);
            });
        }

        if (in_array($status, ['valid', 'used'], true)) {
            $query->where('status', $status);
        }

        $tickets = $query->paginate(15)->withQueryString();

        return view('admin.tickets.index', compact(
            'tickets',
            'search',
            'gender',
            'session',
            'ticketType',
            'status',
            'totalTickets',
            'usedTickets',
            'unusedTickets'
        ));
    }

    public function exportPdf(Request $request)
    {
        $gender = $request->string('gender')->toString();
        $session = $request->string('session')->toString();
        $ticketType = $request->string('ticket_type')->toString();
        $search = trim($request->string('q')->toString());

        if ($gender !== '' && !in_array($gender, ['Laki-laki', 'Perempuan'], true)) {
            abort(422, 'Gender tidak valid.');
        }

        if ($session !== '' && !in_array($session, ['Sesi 1', 'Sesi 2'], true)) {
            abort(422, 'Sesi tidak valid.');
        }

        if ($ticketType !== '' && !in_array($ticketType, ['VIP', 'Reguler'], true)) {
            abort(422, 'Tipe tiket tidak valid.');
        }

        $query = Ticket::with('order.ticketType')->latest();

        if ($gender !== '') {
            $query->where('gender', $gender);
        }

        if ($session !== '') {
            $query->where('session', $session);
        }

        if ($ticketType !== '') {
            $query->whereHas('order.ticketType', function ($sub) use ($ticketType) {
                $sub->where('name', $ticketType);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                  ->orWhere('participant_name', 'like', "%{$search}%")
                  ->orWhereHas('order', function ($sub) use ($search) {
                      $sub->where('order_code', 'like', "%{$search}%")
                          ->orWhere('name', 'like', "%{$search}%");
                  });
            });
        }

        $tickets = $query->get();
        $pdf = new SimplePdf('landscape');
        $margin = 34;
        $usable = $pdf->width() - ($margin * 2);
        $columns = [
            ['No', 24], ['Kode Tiket', 76], ['Peserta', 128], ['Gender', 68],
            ['Zona', 68], ['Sesi', 62], ['Pesanan', 82], ['Status', 58], ['Check-in', 86],
        ];
        $scale = $usable / array_sum(array_column($columns, 1));
        foreach ($columns as &$column) {
            $column[1] *= $scale;
        }
        unset($column);

        // Sisakan ruang yang cukup untuk judul, header tabel, dan footer halaman.
        $rowsPerPage = 20;
        $totalPages = max(1, (int) ceil(max(1, $tickets->count()) / $rowsPerPage));
        $total = $tickets->count();
        $genderLabel = $gender ?: 'SEMUA GENDER';
        $sessionLabel = $session ?: 'SEMUA SESI';
        $ticketTypeLabel = $ticketType ?: 'SEMUA TIPE';
        $filenameGender = $gender === 'Laki-laki' ? 'laki-laki' : ($gender === 'Perempuan' ? 'perempuan' : 'semua-gender');
        $filenameSession = $session === 'Sesi 1' ? 'sesi-1' : ($session === 'Sesi 2' ? 'sesi-2' : 'semua-sesi');
        $filenameTicketType = $ticketType === 'VIP' ? 'vip' : ($ticketType === 'Reguler' ? 'reguler' : 'semua-tipe');

        for ($page = 1; $page <= $totalPages; $page++) {
            $commands = [];
            $y = $pdf->height() - 38;

            SimplePdf::textColor($commands, 0.55, 0.39, 0.08);
            SimplePdf::text($commands, $margin, $y, 'DATA TIKET & CHECK-IN - SUARA HATI BENGKULU', 16, true);
            SimplePdf::textColor($commands, 0.30, 0.34, 0.40);
            SimplePdf::text(
                $commands,
                $margin,
                $y - 17,
                'Gender: ' . $genderLabel
                    . ' | Sesi: ' . $sessionLabel
                    . ' | Tipe: ' . $ticketTypeLabel
                    . ' | Dicetak: ' . now()->format('d/m/Y H:i')
                    . ' WIB | Total: ' . $total . ' tiket',
                8
            );
            SimplePdf::text($commands, $pdf->width() - $margin - 70, $y, "Halaman {$page}/{$totalPages}", 8, true);

            $y -= 34;
            $headerH = 24;
            $x = $margin;
            SimplePdf::fillColor($commands, 0.95, 0.89, 0.70);
            SimplePdf::rect($commands, $margin, $y - $headerH, $usable, $headerH, true);
            SimplePdf::textColor($commands, 0.08, 0.13, 0.20);
            foreach ($columns as [$label, $width]) {
                SimplePdf::text($commands, $x + 4, $y - 15, $label, 6.8, true);
                $x += $width;
            }

            $rowH = 22;
            $start = ($page - 1) * $rowsPerPage;
            // values() mereset key koleksi agar nomor urut tidak meloncat pada halaman berikutnya.
            $pageTickets = $tickets->slice($start, $rowsPerPage)->values();
            $y -= $headerH;

            if ($pageTickets->isEmpty()) {
                SimplePdf::rect($commands, $margin, $y - $rowH, $usable, $rowH, false);
                SimplePdf::text($commands, $margin + 7, $y - 14, 'Belum ada tiket untuk filter ini.', 8);
            } else {
                foreach ($pageTickets as $index => $ticket) {
                    $rowY = $y - $rowH;
                    SimplePdf::fillColor($commands, $index % 2 === 0 ? 1 : 0.98, $index % 2 === 0 ? 1 : 0.98, $index % 2 === 0 ? 1 : 0.98);
                    SimplePdf::rect($commands, $margin, $rowY, $usable, $rowH, true);
                    SimplePdf::textColor($commands, 0.08, 0.13, 0.20);

                    $values = [
                        (string) ($start + $index + 1),
                        $ticket->ticket_code,
                        $ticket->participant_name,
                        $ticket->gender ?? '-',
                        $ticket->zone ?? '-',
                        $ticket->session ?? '-',
                        $ticket->order?->order_code ?? '-',
                        strtoupper($ticket->status),
                        $ticket->checked_in_at?->format('d/m/Y H:i') ?? '-',
                    ];

                    $x = $margin;
                    foreach ($columns as $i => [$label, $width]) {
                        SimplePdf::rect($commands, $x, $rowY, $width, $rowH, false);
                        $maxChars = max(7, (int) floor($width / 4.2));
                        $value = SimplePdf::trunc((string) $values[$i], $maxChars);
                        SimplePdf::text($commands, $x + 4, $rowY + 7, $value, 6.4, $i === 0 || $i === 1 || $i === 2);
                        $x += $width;
                    }
                    $y = $rowY;
                }
            }

            // Filter sudah dicantumkan pada header halaman. Hindari footer teks
            // di koordinat tetap yang dapat bertumpuk dengan baris tabel terakhir.
            $pdf->addPage($commands);
        }

        return $pdf->download(
            'data-tiket-' . $filenameGender . '-' . $filenameSession . '-' . $filenameTicketType . '-'
            . now()->format('Y-m-d-His') . '.pdf'
        );
    }

    public function scan(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255'],
        ]);

        $code = trim($validated['code']);

        $ticket = Ticket::with('order.ticketType.event')
            ->where(function ($query) use ($code) {
                $query->where('ticket_code', $code)
                    ->orWhere('qr_token', $code);
            })
            ->first();

        if (!$ticket) {
            return response()->json([
                'ok' => false,
                'message' => 'QR/tiket tidak ditemukan.'
            ], 404);
        }

        if ($ticket->order->status !== 'paid') {
            return response()->json([
                'ok' => false,
                'message' => 'Tiket belum sah karena pembayaran belum diverifikasi.'
            ], 422);
        }

        if ($ticket->status === 'used') {
            return response()->json([
                'ok' => false,
                'message' => 'Tiket sudah digunakan pada ' . ($ticket->checked_in_at?->format('d/m/Y H:i') ?? '-')
            ], 422);
        }

        if ($ticket->status !== 'valid') {
            return response()->json([
                'ok' => false,
                'message' => 'Status tiket tidak valid.'
            ], 422);
        }

        DB::transaction(function () use ($ticket) {
            $locked = Ticket::whereKey($ticket->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'valid') {
                abort(422, 'Tiket sudah tidak dapat digunakan.');
            }

            $locked->update([
                'status' => 'used',
                'checked_in_at' => now(),
            ]);
        });

        return response()->json([
            'ok' => true,
            'message' => 'Check-in berhasil.',
            'ticket' => [
                'code' => $ticket->ticket_code,
                'name' => $ticket->participant_name,
                'gender' => $ticket->gender,
                'zone' => $ticket->zone,
                'type' => $ticket->order->ticketType->name ?? '-',
                'checked_in_at' => now()->format('d/m/Y H:i'),
            ],
        ]);
    }

    public function checkIn(Request $request)
    {
        $validated = $request->validate(['ticket_code' => ['required', 'string', 'max:100']]);

        $ticket = Ticket::with('order')->where('ticket_code', trim($validated['ticket_code']))->first();

        if (!$ticket) return back()->with('error', 'Tiket tidak ditemukan.');
        if ($ticket->order->status !== 'paid') return back()->with('error', 'Tiket belum sah karena pembayaran belum diverifikasi.');
        if ($ticket->status === 'used') return back()->with('error', 'Tiket sudah digunakan pada ' . $ticket->checked_in_at?->format('d/m/Y H:i') . '.');
        if ($ticket->status !== 'valid') return back()->with('error', 'Status tiket tidak valid.');

        DB::transaction(function () use ($ticket) {
            $locked = Ticket::whereKey($ticket->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'valid') abort(422, 'Tiket sudah tidak dapat digunakan.');
            $locked->update(['status' => 'used', 'checked_in_at' => now()]);
        });

        return back()->with('success', 'Check-in berhasil untuk ' . $ticket->participant_name . ' (' . ($ticket->zone ?? '-') . ').');
    }
}
