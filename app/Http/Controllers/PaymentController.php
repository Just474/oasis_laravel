<?php

namespace App\Http\Controllers;

use App\Models\ApartmentBooking;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function isValidSignature($body, $signature)
    {
        $secret = config('services.yookassa.secret_key');

        $hash = base64_encode(hash_hmac('sha256', $body, $secret, true));

        return hash_equals($hash, $signature);
    }

    public function callback(Request $request)
    {
        return redirect('https://oasis-abakan.duckdns.org/profile')->with(['ok' => true, 'message' => 'Оплата завершена']);
    }


    public function webhook(Request $request, PaymentService $paymentService)
    {
        \Log::info('=== WEBHOOK START ===');

        try {

            $data = $request->json()->all();

            \Log::info('WEBHOOK DATA', $data);

            if (!isset($data['object']['id'])) {
                \Log::warning('PAYMENT ID NOT FOUND');

                return response()->json([
                    'success' => true
                ]);
            }

            $paymentId = $data['object']['id'];

            \Log::info('PAYMENT ID: ' . $paymentId);

            $booking = ApartmentBooking::where('payment_id', $paymentId)->first();

            if (!$booking) {
                \Log::warning('BOOKING NOT FOUND', [
                    'payment_id' => $paymentId
                ]);

                return response()->json([
                    'success' => true
                ]);
            }

            $payment = $paymentService->getPaymentInfo($paymentId);

            $status = $payment->getStatus();

            \Log::info('PAYMENT STATUS', [
                'payment_id' => $paymentId,
                'status' => $status
            ]);

            switch ($status) {

                case 'succeeded':

                    if ($booking->status !== 'paid') {

                        $booking->update([
                            'status' => 'paid'
                        ]);

                        \Log::info('BOOKING PAID', [
                            'booking_id' => $booking->id
                        ]);
                    }

                    break;

                case 'canceled':

                    $booking->update([
                        'status' => 'failed'
                    ]);

                    \Log::info('BOOKING FAILED', [
                        'booking_id' => $booking->id
                    ]);

                    break;

                case 'pending':

                    \Log::info('PAYMENT PENDING', [
                        'booking_id' => $booking->id
                    ]);

                    break;
            }

            return response()->json([
                'success' => true
            ]);

        } catch (\Throwable $e) {

            \Log::error('WEBHOOK ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false
            ], 500);
        }
    }
}

