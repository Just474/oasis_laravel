<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApartmentBooking extends Model
{
    protected $fillable = [
        'rent_from',
        'rent_to',
        'amount',
        'status',
        'payment_id',
        'apartment_id',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function apartment()
    {
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }

//    public function review()
//    {
//        return $this->hasOne(Review::class); // один отзыв на бронь
//    }
}
