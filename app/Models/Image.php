<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'path',
        'thumb_path',
        'apartment_id',
    ];


    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function apartment()
    {
        return $this->belongsTo(Apartment::class);
    }
}
