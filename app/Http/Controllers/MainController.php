<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApartmentResource;
use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Services\ApartmentFilterService;
use App\Services\ApartmentSortService;
use Illuminate\Http\Request;

class MainController
{
    public function index
    (
        ApartmentFilterService $filterService,
        ApartmentSortService $sortService,
    )
    {
        $perPage = request()->get('per_page', 3);
        $sort = request()->get('sort');

        $query = Apartment::with('images')
            ->where('is_active', '1');
        $filterData = request()->only([
            'price_from', 'price_to',
            'room_from', 'room_to',
            'area_from', 'area_to',
            'date_from', 'date_to',
            'floor_from', 'floor_to',
            'guest_from', 'guest_to',
        ]);

        $filterService->apply($query, $filterData);

        $sortService->apply($query, $sort);

        $apartments = $query->paginate($perPage);

        return ApartmentResource::collection($apartments);
    }

    public function show
    (
       $slug,
    )
    {
        $apartment = Apartment::where('slug', $slug)->firstOrFail();

        $bookings = ApartmentBooking::where('apartment_id', $apartment->id)
            ->whereIn('status', ['pending', 'paid'])
            ->get(['rent_from', 'rent_to']);

        return response()->json([
            'apartment' => new ApartmentResource($apartment),
            'bookings'  => $bookings,
        ]);
    }
}
