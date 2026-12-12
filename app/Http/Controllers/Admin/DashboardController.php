<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\TicketType;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'orders' => Order::count(),
            'paid' => Order::where('status', 'paid')->count(),
            'waiting' => Payment::where('status', 'waiting_verification')->count(),
            'revenue' => Order::where('status', 'paid')->sum('total_price'),
            'tickets' => Order::where('status', 'paid')->sum('quantity'),
            'used' => Ticket::where('status', 'used')->count(),
            'male' => Ticket::where('gender', 'Laki-laki')->count(),
            'female' => Ticket::where('gender', 'Perempuan')->count(),
        ];

        $ticketTypes = TicketType::with('event')->get();

        // Untuk ringkasan tipe tiket, gunakan jumlah tiket dari order yang
        // benar-benar sudah dibayar (paid), bukan kolom ticket_types.sold.
        // Dengan begitu angkanya konsisten dengan statistik "Tiket Terjual".
        $paidByTicketType = Order::query()
            ->where('status', 'paid')
            ->selectRaw('ticket_type_id, SUM(quantity) as total_paid')
            ->groupBy('ticket_type_id')
            ->pluck('total_paid', 'ticket_type_id');

        $ticketTypes->each(function ($ticketType) use ($paidByTicketType) {
            $ticketType->setAttribute(
                'sold',
                (int) ($paidByTicketType[$ticketType->id] ?? 0)
            );
        });

        $recentOrders = Order::with('ticketType')->latest()->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'ticketTypes', 'recentOrders'));
    }
}
