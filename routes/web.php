<?php

use App\Http\Controllers\EmailController as EmailControllerAlias;
use Illuminate\Support\Facades\Route;

Route::get('/email/verify/{id}/{hash}', [EmailControllerAlias::class, 'emailVerificationRequest'])->middleware('signed')->name('verification.verify');
