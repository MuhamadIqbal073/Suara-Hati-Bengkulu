<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\TicketType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    private const CART_KEY = 'ticket_cart';

    public function cart(Request $request)
    {
        $cart = array_values($request->session()->get(self::CART_KEY, []));
        if ($request->expectsJson()) {
            return response()->json(['cart' => $cart, 'count' => count($cart), 'total' => collect($cart)->sum('unit_price')]);
        }
        return view('cart', compact('cart'));
    }

    public function addToCart(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'name' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
            'session' => ['required', 'in:Sesi 1,Sesi 2'],
        ]);

        $ticketType = TicketType::findOrFail($validated['ticket_type_id']);
        $cart = $request->session()->get(self::CART_KEY, []);
        $cart[] = [
            'id' => (string) Str::uuid(),
            'ticket_type_id' => $ticketType->id,
            'ticket_type_name' => $ticketType->name,
            'unit_price' => (int) $ticketType->price,
            'name' => trim($validated['name']),
            'gender' => $validated['gender'],
            'zone' => $validated['gender'],
            'phone' => trim($validated['phone']),
            'email' => strtolower(trim($validated['email'])),
            'session' => $validated['session'],
        ];

        $request->session()->put(self::CART_KEY, $cart);

        return response()->json([
            'message' => 'Tiket berhasil ditambahkan ke keranjang.',
            'cart' => $cart,
            'count' => count($cart),
            'total' => collect($cart)->sum('unit_price'),
        ]);
    }

    public function removeFromCart(Request $request, string $id): JsonResponse
    {
        $cart = collect($request->session()->get(self::CART_KEY, []))
            ->reject(fn ($item) => ($item['id'] ?? '') === $id)
            ->values()->all();

        $request->session()->put(self::CART_KEY, $cart);

        return response()->json([
            'cart' => $cart,
            'count' => count($cart),
            'total' => collect($cart)->sum('unit_price'),
        ]);
    }

    public function checkoutCart(Request $request): JsonResponse
    {
        $cart = array_values($request->session()->get(self::CART_KEY, []));
        if (!$cart) {
            return response()->json(['message' => 'Keranjang masih kosong.'], 422);
        }

        $order = DB::transaction(function () use ($cart) {
            $grouped = collect($cart)->groupBy('ticket_type_id');
            if ($grouped->count() !== 1) {
                abort(422, 'Tipe tiket dalam satu pesanan harus sama.');
            }

            $first = $cart[0];
            $ticketType = TicketType::query()->lockForUpdate()->findOrFail($first['ticket_type_id']);
            $quantity = count($cart);
            $unitPrice = (int) $ticketType->price;
            $participants = array_map(fn ($item) => [
                'name' => $item['name'],
                'gender' => $item['gender'],
                'zone' => $item['zone'],
                'phone' => $item['phone'],
                'session' => $item['session'],
                'email' => $item['email'] ?? null,
            ], $cart);

            $ticketType->increment('sold', $quantity);

            $order = Order::create([
                'order_code' => 'SHB-' . strtoupper(Str::random(8)),
                'ticket_type_id' => $ticketType->id,
                'name' => $participants[0]['name'],
                'phone' => $participants[0]['phone'],
                'email' => $participants[0]['email'] ?? null,
                'gender' => $participants[0]['gender'],
                'participants' => $participants,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $unitPrice * $quantity,
                'status' => 'pending',
                'expires_at' => now()->addMinutes(5),
            ]);

            Payment::create([
                'order_id' => $order->id,
                'method' => 'QRIS',
                'amount' => $order->total_price,
                'status' => 'pending',
            ]);

            return $order;
        });

        $request->session()->forget(self::CART_KEY);

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'redirect' => route('payments.show', $order),
        ], 201);
    }

    public function show(Order $order)
    {
        $order->load('ticketType.event', 'payment', 'tickets');
        return view('order', compact('order'));
    }
}
