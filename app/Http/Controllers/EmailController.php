<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class EmailController
{
    public function emailVerificationRequest
    (
        Request $request,
    )
    {
        $user = \App\Models\User::findOrFail($request->id);

        if (! hash_equals(sha1($user->email), $request->hash)) {
            return response()->json(['error' => 'Invalid hash'], 403);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return response()->json(['message' => 'Email verified']);
    }

    public function verificationSend
    (
        Request $request,
    )
    {
        $request->user()->sendEmailVerificationNotification();

        return response()->json('Ссылка для подверждения отправлена');
    }
}