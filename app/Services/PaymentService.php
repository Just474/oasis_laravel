<?php

namespace App\Services;

use YooKassa\Client;

class PaymentService
{
    private function getClient()
    {
        $client = new Client();
        $client->setAuth("1339712", 'test_dSZsIEmh9Z0EvEnFLPtUjuugeG0l3ebeItqmC5pLhVc');

        return $client;
    }

    public function getPaymentInfo($paymentId)
    {
        $client = $this->getClient();
        return $client->getPaymentInfo($paymentId);
    }

    public function createPayment
    (
        $amount,
        $description,
        $currency = 'RUB'
    )
    {
        $client = $this->getClient();

        $payment = $client->createPayment([
            'amount' => [
                'value' => number_format($amount, 2, '.', ''),
                'currency' => $currency
            ],
            'capture' => true ,
            'confirmation' => [
                'type' => 'redirect',
                'return_url' => route('payment.callback'),
            ],
            'description' => $description,
        ]);

        return [
            'id' => $payment->getId(),
            'url' => $payment->getConfirmation()->getConfirmationUrl()
        ];
    }

    public function refundPayment($paymentId, $amount, $currency = 'RUB')
    {
        $client = $this->getClient();

        $refund = $client->createRefund([
            'payment_id' => $paymentId,
            'amount' => [
                'value'    => number_format($amount, 2, '.', ''),
                'currency' => $currency,
            ],
            'description' => 'Отмена бронирования',
        ]);

        return $refund;
    }
}
