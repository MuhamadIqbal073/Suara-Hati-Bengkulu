<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TicketController;
use App\Models\Event;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $event = Event::with('ticketTypes')->first();
    $ticketType = $event?->ticketTypes->first();

    return view('home', compact('event', 'ticketType'));
})->name('home');

Route::get('/keranjang', [OrderController::class, 'cart'])->name('cart.show');
Route::post('/keranjang/tambah', [OrderController::class, 'addToCart'])->name('cart.add');
Route::delete('/keranjang/{id}', [OrderController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/keranjang/checkout', [OrderController::class, 'checkoutCart'])->name('cart.checkout');
Route::get('/orders/{order:order_code}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/orders/{order:order_code}/payment', [PaymentController::class, 'checkout'])->name('payments.show');
Route::post('/orders/{order:order_code}/payment', [PaymentController::class, 'submit'])->name('payments.submit');

Route::get('/cek-tiket', [TicketController::class, 'check'])->name('tickets.check');
Route::post('/cek-tiket', [TicketController::class, 'search'])->middleware('throttle:10,1')->name('tickets.search');
Route::get('/tiket/{ticket:ticket_code}', [TicketController::class, 'show'])->name('tickets.show');
Route::get('/tiket/{ticket:ticket_code}/download', [TicketController::class, 'download'])->name('tickets.download');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders');
        Route::get('/orders/print', [AdminOrderController::class, 'print'])->name('admin.orders.print');
        Route::get('/orders/export', [AdminOrderController::class, 'export'])->name('admin.orders.export');
        Route::get('/orders/export-pdf', [AdminOrderController::class, 'exportPdf'])->name('admin.orders.export.pdf');
        Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('admin.orders.destroy');
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('admin.payments');
        Route::post('/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('admin.payments.approve');
        Route::post('/payments/{payment}/resend-ticket', [AdminPaymentController::class, 'resendTicket'])->middleware('throttle:10,1')->name('admin.payments.resend-ticket');
        Route::post('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('admin.payments.reject');
        Route::get('/tickets', [AdminTicketController::class, 'index'])->name('admin.tickets');
        Route::get('/tickets/export-pdf', [AdminTicketController::class, 'exportPdf'])->name('admin.tickets.export.pdf');
        Route::post('/tickets/check-in', [AdminTicketController::class, 'checkIn'])->name('admin.tickets.checkin');
        Route::post('/tickets/scan', [AdminTicketController::class, 'scan'])->name('admin.tickets.scan');
    });
});
