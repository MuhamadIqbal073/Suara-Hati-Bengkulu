<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function checkout(Order $order)
    {
        $order->load('ticketType.event', 'payment');
        return view('payment', compact('order'));
    }

    public function submit(Request $request, Order $order)
    {
        $validated = $request->validate([
            'method' => ['required', 'in:QRIS,Transfer Bank'],
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'proof.required' => 'Bukti pembayaran wajib diunggah.',
            'proof.image' => 'File bukti harus berupa gambar.',
            'proof.mimes' => 'Format yang diperbolehkan: JPG, JPEG, PNG, WEBP.',
            'proof.max' => 'Ukuran bukti pembayaran maksimal 5 MB.',
        ]);

        if ($order->status === 'paid') {
            return back()->with('error', 'Pesanan ini sudah dibayar dan diverifikasi.');
        }

        $payment = $order->payment;
        if ($payment?->status === 'waiting_verification') {
            return back()->with('error', 'Bukti pembayaran sebelumnya masih menunggu verifikasi admin.');
        }

        $path = $request->file('proof')->store('payment-proofs', 'public');

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'method' => $validated['method'],
                'amount' => $order->total_price,
                'proof' => $path,
                'status' => 'waiting_verification',
                'note' => null,
                'verified_at' => null,
                'verified_by' => null,
            ]
        );

        return redirect()->route('orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.');
    }
}
