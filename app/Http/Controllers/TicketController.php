<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use App\Services\TicketPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class TicketController extends Controller
{
    public function check(Request $request)
    {
        if ($request->boolean('new')) {
            $request->session()->forget('ticket_lookup');

            return view('tickets.check');
        }

        $lookup = $request->session()->get('ticket_lookup');

        if ($lookup) {
            $orders = $this->findOrdersByContact($lookup['email'], $lookup['phone']);

            if ($orders->isNotEmpty()) {
                return view('tickets.result', compact('orders'));
            }
        }

        return view('tickets.check');
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $email = strtolower(trim($validated['email']));
        $phone = $this->normalizePhone($validated['phone']);

        if ($phone === '') {
            return back()->withInput()->with('error', 'Nomor WhatsApp tidak valid.');
        }

        $key = 'ticket-lookup:' . $request->ip() . '|' . sha1($email . '|' . $phone);

        if (RateLimiter::tooManyAttempts($key, 10)) {
            return back()->withInput()->with('error', 'Terlalu banyak percobaan. Silakan coba lagi beberapa saat.');
        }

        RateLimiter::hit($key, 60);

        $orders = $this->findOrdersByContact($email, $phone);

        if ($orders->isEmpty()) {
            return back()->withInput()->with('error', 'Tiket tidak ditemukan. Pastikan email dan nomor WhatsApp sama dengan data saat pemesanan.');
        }

        $request->session()->put('ticket_lookup', [
            'email' => $email,
            'phone' => $phone,
        ]);

        return view('tickets.result', compact('orders'));
    }

    /**
     * Return all orders for an email only after the supplied phone matches
     * the buyer's phone or a participant phone in at least one of those orders.
     */
    private function findOrdersByContact(string $email, string $phone)
    {
        $orders = Order::with(['ticketType.event', 'payment', 'tickets'])
            ->whereRaw('LOWER(email) = ?', [$email])
            ->latest('id')
            ->get();

        if ($phone === '' || $orders->isEmpty()) {
            return $orders->take(0);
        }

        foreach ($orders as $order) {
            if ($this->normalizePhone($order->phone) === $phone) {
                return $orders;
            }

            foreach (($order->participants ?? []) as $participant) {
                if ($this->normalizePhone($participant['phone'] ?? '') === $phone) {
                    return $orders;
                }
            }
        }

        return $orders->take(0);
    }

    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }

        return $digits;
    }

    public function download(Ticket $ticket, TicketPdfService $pdfService)
    {
        $ticket->load(['order.ticketType.event', 'order.payment']);

        if ($ticket->order->status !== 'paid' || $ticket->status === 'cancelled') {
            abort(404);
        }

        return response($pdfService->render($ticket), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="tiket-' . $ticket->ticket_code . '.pdf"',
        ]);
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['order.ticketType.event', 'order.payment']);

        if ($ticket->order->status !== 'paid' || $ticket->status === 'cancelled') {
            abort(404);
        }

        return view('tickets.show', compact('ticket'));
    }
}
