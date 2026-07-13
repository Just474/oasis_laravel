<?php

namespace App\Services;

use App\Models\ApartmentBooking;
use Illuminate\Support\Facades\Auth;

class bookingService
{
    public static function booking
    (
        $validatedData
    )
    {
        Auth::user()->booking()->attach($validatedData['apartment_id'], [
            'rent_from' => $validatedData['rent_from'],
            'rent_to' => $validatedData['rent_to'],
            'amount' => $validatedData['amount'],
            'status' => 'Ожидание оплаты',
        ]);

        return true;
    }


}
