<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApartmentBookingController
{

    public function allBookings(Request $request){
        $page = $request->get('page');

        $bookings = ApartmentBooking::with('user')->with('apartment')->orderBy('created_at','desc')->paginate(10);

        return response()->json($bookings);
    }

    public function getBookings($slug)
    {
        $apartment = Apartment::where('slug', $slug)->firstOrFail();

        $bookings = ApartmentBooking::where('apartment_id', $apartment->id)
            ->whereIn('status', ['pending', 'paid'])
            ->get(['rent_from', 'rent_to']);

        return response()->json($bookings);
    }

    public function adminBooking(Request $request)
    {
        $validatedData = $request->validate([
            'slug'      => 'required|string|exists:apartments,slug',
            'rent_from' => 'required|date|before_or_equal:rent_to',
            'rent_to'   => 'required|date|after_or_equal:rent_from',
        ]);

        $apartment = Apartment::where('slug', $validatedData['slug'])->firstOrFail();

        $exists = ApartmentBooking::where('apartment_id', $apartment->id)
            ->whereIn('status', ['pending', 'paid'])
            ->where(function ($query) use ($validatedData) {
                $query->where('rent_from', '<', $validatedData['rent_to'])
                    ->where('rent_to', '>', $validatedData['rent_from']);
            })
            ->exists();


        if ($exists) {
            return response()->json(['message' => 'Эти даты уже заняты'], 422);
        }

        $days = Carbon::parse($validatedData['rent_from'])
            ->diffInDays(Carbon::parse($validatedData['rent_to']));

        $amount = $days * $apartment->price;

        $booking = ApartmentBooking::create([
            'user_id'    => Auth::id(),
            'apartment_id' => $apartment->id,
            'rent_from'  => $validatedData['rent_from'],
            'rent_to'    => $validatedData['rent_to'],
            'amount'     => $amount,
            'status'     => 'pending',
        ]);

        return response()->json($booking);

    }

    public function booking
    (
        Request $request,
        PaymentService $paymentService
    )
    {
        $validatedData = $request->validate([
            'slug'      => 'required|string|exists:apartments,slug',
            'rent_from' => 'required|date|before_or_equal:rent_to',
            'rent_to'   => 'required|date|after_or_equal:rent_from',
        ]);

        $apartment = Apartment::where('slug', $validatedData['slug'])->firstOrFail();

        $exists = ApartmentBooking::where('apartment_id', $apartment->id)
            ->whereIn('status', ['pending', 'paid'])
            ->where(function ($query) use ($validatedData) {
                $query->where('rent_from', '<', $validatedData['rent_to'])
                    ->where('rent_to', '>', $validatedData['rent_from']);
            })
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Эти даты уже заняты'], 422);
        }

        $days = Carbon::parse($validatedData['rent_from'])
            ->diffInDays(Carbon::parse($validatedData['rent_to']));

        $amount = $days * $apartment->price;

        $booking = ApartmentBooking::create([
            'user_id'    => Auth::id(),
            'apartment_id' => $apartment->id,
            'rent_from'  => $validatedData['rent_from'],
            'rent_to'    => $validatedData['rent_to'],
            'amount'     => $amount,
            'status'     => 'pending',
        ]);

        $payment = $paymentService->createPayment(
            $amount,
            "Booking #{$booking->id}"
        );

        $booking->update(['payment_id' => $payment['id']]);

        return response()->json([
            'payment_url' => $payment['url'],
            'booking_id'  => $booking->id,
            'payment_id'  => $payment['id'],
        ]);
    }

    public function getUserBookings
    (
        Request $request,
    )
    {
        $bookings = ApartmentBooking::with('apartment')
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $bookings->each(function ($booking) {
            if ($booking->apartment) {
                $booking->apartment->makeHidden(['id']);
            }
        });

        return response()->json(
            $bookings->makeHidden(['id','apartment_id','user_id'])
        );
    }

    public function cancelByUser
    (
        Request $request,
        $id,
        PaymentService $paymentService
    )
    {
        $booking = ApartmentBooking::where('payment_id', $id)
            ->where('user_id', auth()->id()) // только свои брони
            ->firstOrFail();

        if ($booking->status !== 'paid') {
            return response()->json(['message' => 'Бронирование не оплачено'], 422);
        }

        try {
            $paymentService->refundPayment($booking->payment_id, $booking->amount);
            $booking->update(['status' => 'cancelled']);

            return response()->json(['message' => 'Бронирование успешно отменено']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function cancel
    (
        Request $request,
        $id,
        PaymentService $paymentService
    )
    {
        $booking = ApartmentBooking::findOrFail($id);

        if ($booking->status !== 'paid') {
            return response()->json(['message' => 'Бронирование не оплачено'], 422);
        }

        try {
            $refund = $paymentService->refundPayment(
                $booking->payment_id,
                $booking->amount
            );

            $booking->update(['status' => 'cancelled']);

            return response()->json([
                'message' => 'Бронирование отменено',
                'refund'  => $refund->getId(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }


    public function destroy(
        ApartmentBooking $apartmentBooking,
    )
    {
        $apartmentBooking->delete();
        return response()->noContent();
    }
}
