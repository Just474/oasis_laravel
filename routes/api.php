<?php

use App\Http\Controllers\ApartmentBookingController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CallRequestController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PaymentController;
use App\Models\CallRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json(['status' => 'ok']);
});



Route::post('register', [AuthController::class, 'register'])->name('register');
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::get('/apartments', [MainController::class, 'index']);
Route::get('/faqs',[FaqController::class,'index']);
Route::get('/faqs/{faq}',[FaqController::class,'show']);
ROute::get('/apartments/{slug}', [MainController::class, 'show']);
Route::get('/apartments/{slug}/bookings', [ApartmentBookingController::class, 'getBookings']);

Route::get('/apartments-map', [ApartmentController::class, 'apartmentsMap'])->name('apartments.index');


//ОПЛАТА
Route::get('/payment/callback',[PaymentController::class, 'callback'])->name('payment.callback');
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

Route::post('/callback-requests', [CallRequestController::class, 'store']);

Route::get('email/verify/{id}/{hash}', [EmailController::class, 'emailVerificationRequest'])->middleware('signed')->name('verification.verify');
Route::get('/email/verify', [EmailController::class,'verify'])->name('verification.notice');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/email/verification-notification', [EmailController::class, 'verificationSend'])->name('verification.send');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/user', [AuthController::class, 'user'])->name('user');
    Route::get('/user/bookings', [ApartmentBookingController::class, 'getUserBookings']);
    Route::post('/booking',[ApartmentBookingController::class, 'booking'])->name('booking');
    Route::post('/user/bookings/{id}/cancel', [ApartmentBookingController::class, 'cancelByUser'])->middleware('verified');


//    Admin
    Route::middleware('admin')->group(function () {
        Route::get('/callback-requests', [CallRequestController::class, 'index']);
        Route::patch('/callback-requests/{callRequest}/status',[CallRequestController::class, 'updateStatus']);
//        Часто задаваемые вопросы
        Route::post('/admin/faqs/', [FaqController::class, 'store']);
        Route::put('/admin/faqs/{faq}', [FaqController::class, 'update']);
        Route::delete('/admin/faqs/{faq}', [FaqController::class, 'destroy']);

        Route::get('/admin/bookings', [ApartmentBookingController::class, 'allBookings']);
        Route::post('/admin/booking', [ApartmentBookingController::class, 'adminBooking']);
        Route::delete('/admin/booking/{booking}', [ApartmentBookingController::class, 'destroy']);
        Route::post('/admin/bookings/{id}/cancel', [ApartmentBookingController::class, 'cancel']);


        Route::get('/admin/apartments', [ApartmentController::class, 'index'])->name('apartments.index');
        Route::post('/admin/apartments/', [ApartmentController::class, 'store'])->name('apartments.store');
//        Route::post('/admin/apartments/', [ApartmentController::class, 'update'])->name('apartments.update');
        Route::patch('/admin/apartments/{id}', [ApartmentController::class, 'update'])->name('apartments.update');
        Route::delete('/admin/apartments/{id}', [ApartmentController::class, 'delete'])->name('apartments.delete');
        Route::get('/admin/apartments/{id}', [ApartmentController::class, 'show'])->name('apartments.show');
        Route::delete('/admin/image/{id}', [ImageController::class, 'delete'])->name('image.delete');
    });
});


