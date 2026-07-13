<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallRequest extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'comment',
        'preferred_time',
        'status',
        'called_at',
    ];

    protected $casts = [
        'called_at' => 'datetime',
    ];

    public function getPreferredTimeLabelAttribute(): ?string
    {
        return match ($this->preferred_time) {
            'morning'   => '9:00 – 12:00',
            'afternoon' => '12:00 – 17:00',
            'evening'   => '17:00 – 21:00',
            default     => null,
        };
    }

}
