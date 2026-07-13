<?php

namespace App\Services;

class ApartmentFilterService
{
    public function apply
    (
        $query,
        $filters
    )
    {
        // Цена
        if (isset($filters['price_from']) && $filters['price_from'] !== '') {
            $query->where('price', '>=', $filters['price_from']);
        }
        if (isset($filters['price_to']) && $filters['price_to'] !== '') {
            $query->where('price', '<=', $filters['price_to']);
        }

        if (isset($filters['room_from']) && $filters['room_from'] !== '') {
            $query->where('room', '>=', $filters['room_from']);
        }
        if (isset($filters['room_to']) && $filters['room_to'] !== '') {
            $query->where('room', '<=', $filters['room_to']);
        }

        if (isset($filters['area_from']) && $filters['area_from'] !== '') {
            $query->where('area', '>=', $filters['area_from']);
        }
        if (isset($filters['area_to']) && $filters['area_to'] !== '') {
            $query->where('area', '<=', $filters['area_to']);
        }

        if (isset($filters['floor_from']) && $filters['floor_from'] !== '') {
            $query->where('floor', '>=', $filters['floor_from']);
        }
        if (isset($filters['floor_to']) && $filters['floor_to'] !== '') {
            $query->where('floor', '<=', $filters['floor_to']);
        }

        if (isset($filters['guest_from']) && $filters['guest_from'] !== '') {
            $query->where('guest', '>=', $filters['guest_from']);
        }
        if (isset($filters['guest_to']) && $filters['guest_to'] !== '') {
            $query->where('guest', '<=', $filters['guest_to']);
        }

        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        if ($dateFrom && $dateTo) {
            $query->whereDoesntHave('bookings', function ($bookingQuery) use ($dateFrom, $dateTo) {
                $bookingQuery
                    ->where('rent_from', '<', $dateTo)
                    ->where('rent_to', '>', $dateFrom)
                    ->whereIn('status', ['pending', 'paid']);
            });
        }
    }
}
