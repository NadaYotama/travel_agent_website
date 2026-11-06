<?php

use App\Http\Controllers\User;
use Illuminate\Support\Facades\Route;

Route::get('/beranda', [User\HomeController::class, 'index'])->name('home');

Route::get('/paket/{package:slug}/pesan', [User\BookingController::class, 'create'])->name('bookings.create');
Route::post('/paket/{package:slug}/pesan', [User\BookingController::class, 'store'])->name('bookings.store');
Route::get('/pesanan', [User\BookingController::class, 'index'])->name('bookings.index');
Route::get('/pesanan/{booking:code}/invoice', [User\BookingController::class, 'invoice'])->name('bookings.invoice');
Route::get('/pesanan/{booking:code}', [User\BookingController::class, 'show'])->name('bookings.show');
Route::post('/pesanan/{booking:code}/batal', [User\BookingController::class, 'cancel'])->name('bookings.cancel');
Route::get('/pesanan/{booking:code}/ulasan', [User\ReviewController::class, 'create'])->name('reviews.create');
Route::post('/pesanan/{booking:code}/ulasan', [User\ReviewController::class, 'store'])->name('reviews.store');

Route::get('/pesanan/{booking:code}/pembayaran', [User\PaymentController::class, 'create'])->name('payments.create');
Route::post('/pesanan/{booking:code}/pembayaran/midtrans', [User\PaymentController::class, 'createMidtransPayment'])->name('payments.midtrans');
Route::get('/pembayaran/{payment}/bukti-refund', [User\PaymentController::class, 'refundProof'])->name('payments.refund-proof');
