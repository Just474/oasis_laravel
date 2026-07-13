<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;

class ApartmentSortService
{
    public function apply
    (
        $query,
        ?string $sort
    )
    {
        return match ($sort) {
            'cheap' => $query->orderBy('price', 'asc'),
            'expensive' => $query->orderBy('price', 'desc'),
            default => $query->orderBy('id', 'desc'),
        };
    }
}
