<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\TicketType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Membatalkan pesanan yang melewati batas waktu pembayaran dan mengembalikan kuota tiket.';

    public function handle(): int
    {
        $expiredOrderIds = Order::query()
            ->where('status', 'pending')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->pluck('id');

        if ($expiredOrderIds->isEmpty()) {
            $this->info('Tidak ada pesanan yang perlu di-expire.');

            return self::SUCCESS;
        }

        $expiredCount = 0;

        foreach ($expiredOrderIds as $orderId) {
            DB::transaction(function () use ($orderId, &$expiredCount) {
                $order = Order::query()
                    ->with('payment')
                    ->lockForUpdate()
                    ->find($orderId);

                if (!$order) {
                    return;
                }

                // Jangan expire pesanan yang sudah dibayar atau sudah
                // memiliki bukti pembayaran yang sedang diverifikasi.
                if (
                    $order->status !== 'pending'
                    || !$order->expires_at
                    || now()->lt($order->expires_at)
                    || $order->payment?->status === 'waiting_verification'
                    || $order->payment?->status === 'paid'
                ) {
                    return;
                }

                $ticketType = TicketType::query()
                    ->lockForUpdate()
                    ->find($order->ticket_type_id);

                if ($ticketType) {
                    $ticketType->update([
                        'sold' => max(
                            0,
                            (int) $ticketType->sold - (int) $order->quantity
                        ),
                    ]);
                }

                $order->update([
                    'status' => 'expired',
                ]);

                $expiredCount++;
            });
        }

        $this->info("Berhasil expire {$expiredCount} pesanan.");

        return self::SUCCESS;
    }
}
