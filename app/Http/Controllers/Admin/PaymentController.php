<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Ticket;
use App\Mail\TicketIssuedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();
        $query = Payment::with(['order.ticketType', 'verifier'])->latest();
        if (in_array($status, ['pending', 'waiting_verification', 'paid', 'rejected'], true)) {
            $query->where('status', $status);
        }
        $payments = $query->paginate(12)->withQueryString();
        return view('admin.payments.index', compact('payments', 'status'));
    }

    public function approve(Request $request, Payment $payment)
    {
        $validated = $request->validate(['note' => ['nullable', 'string', 'max:1000']]);

        $approved = false;
        $order = null;

        DB::transaction(function () use ($payment, $validated, &$approved, &$order) {
            $payment->load('order');
            $order = $payment->order;

            if ($payment->status === 'paid') {
                return;
            }

            // Pembayaran hanya boleh diterima setelah peserta mengirim bukti
            // dan status pembayaran masuk ke tahap menunggu verifikasi.
            // Validasi ini tetap dilakukan di backend agar tidak bisa dilewati
            // hanya dengan memanggil endpoint approve secara langsung.
            if ($payment->status !== 'waiting_verification') {
                abort(422, 'Pembayaran belum memiliki bukti pembayaran yang menunggu verifikasi.');
            }

            if (blank($payment->proof)) {
                abort(422, 'Pembayaran tidak dapat diterima karena bukti pembayaran belum diunggah.');
            }

            if (!Storage::disk('public')->exists($payment->proof)) {
                abort(422, 'File bukti pembayaran tidak ditemukan. Minta peserta mengunggah ulang bukti pembayaran.');
            }

            if ($payment->amount !== $order->total_price) {
                abort(422, 'Nominal pembayaran tidak sesuai dengan total pesanan.');
            }

            $payment->update([
                'status' => 'paid',
                'note' => $validated['note'] ?? null,
                'verified_at' => now(),
                'verified_by' => session('admin_id'),
            ]);

            $order->update(['status' => 'paid']);

            $participants = $order->participants ?: array_fill(0, $order->quantity, [
                'name' => $order->name,
                'gender' => $order->gender,
                'zone' => $order->gender,
            ]);

            $existingTickets = $order->tickets()->orderBy('id')->get();
            foreach ($participants as $index => $participant) {
                $data = [
                    'participant_name' => $participant['name'] ?? $order->name,
                    'gender' => $participant['gender'] ?? $order->gender,
                    'zone' => $participant['zone'] ?? ($participant['gender'] ?? $order->gender),
                    'participant_phone' => $participant['phone'] ?? $order->phone,
                    'session' => $participant['session'] ?? null,
                    'status' => 'valid',
                ];

                if (isset($existingTickets[$index])) {
                    $existingTickets[$index]->update($data);
                    continue;
                }

                Ticket::create(array_merge($data, [
                    'order_id' => $order->id,
                    'ticket_code' => 'TKT-' . strtoupper(Str::random(10)),
                    'qr_token' => hash('sha256', $order->order_code . '|' . Str::uuid() . '|' . Str::random(20)),
                ]));
            }

            $approved = true;
        });

        if ($approved && $order) {
            $emailSent = false;

            if (filled($order->email)) {
                try {
                    $order->load(['ticketType.event', 'payment', 'tickets']);
                    Mail::to($order->email)->send(new TicketIssuedMail($order));
                    $emailSent = true;
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            if ($emailSent) {
                return back()->with('success', 'Pembayaran diterima, tiket dibuat, dan email tiket berhasil dikirim ke ' . $order->email . '.');
            }

            return back()->with('success', 'Pembayaran diterima dan tiket berhasil dibuat. Email belum terkirim; periksa konfigurasi SMTP pada .env.');
        }

        return back()->with('success', 'Pembayaran sudah diverifikasi sebelumnya.');
    }

    public function resendTicket(Payment $payment)
    {
        $payment->load(['order.ticketType.event', 'order.payment', 'order.tickets']);
        $order = $payment->order;

        if ($payment->status !== 'paid' || $order->status !== 'paid') {
            return back()->with('error', 'Tiket hanya dapat dikirim ulang untuk pembayaran yang sudah lunas.');
        }

        if ($order->tickets->isEmpty()) {
            return back()->with('error', 'Pesanan ini belum memiliki tiket.');
        }

        if (blank($order->email)) {
            return back()->with('error', 'Pesanan ini tidak memiliki alamat email peserta.');
        }

        try {
            Mail::to($order->email)->send(new TicketIssuedMail($order));
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Email tiket gagal dikirim ulang. Periksa konfigurasi SMTP.');
        }

        return back()->with('success', 'Email tiket berhasil dikirim ulang ke ' . $order->email . '.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $validated = $request->validate(['note' => ['required', 'string', 'max:1000']]);

        if ($payment->status !== 'waiting_verification') {
            return back()->with('error', 'Pembayaran ini belum berada pada tahap verifikasi.');
        }

        if (blank($payment->proof)) {
            return back()->with('error', 'Tidak ada bukti pembayaran yang dapat ditolak.');
        }

        $payment->update([
            'status' => 'rejected',
            'note' => $validated['note'],
            'verified_at' => now(),
            'verified_by' => session('admin_id'),
        ]);

        $payment->order->update(['status' => 'pending']);

        return back()->with('success', 'Bukti pembayaran ditolak. Peserta dapat mengunggah bukti baru.');
    }
}
