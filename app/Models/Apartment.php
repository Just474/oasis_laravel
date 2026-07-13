<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apartment extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'lat',
        'lon',
        'description',
        'price',
        'address',
        'area',
        'floor',
        'room',
        'guest',
        'is_active'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function bookings()
    {
        return $this->hasMany(ApartmentBooking::class, 'apartment_id');
    }

//    public function reviews()
//    {
//        return $this->hasMany(Review::class);
//    }

    public function images(){
        return $this->hasMany(Image::class);
    }


}
