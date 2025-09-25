<?php

namespace App\Http\Resources\Payment;

use App\Models\Payment\Payment;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'payment_date' => $this->created_at->format('m-d-Y'),
            'reason' => $this->getReason($this->resource),
            'event' => $this->getEvent($this->resource),
            'performances' => $this->performances,
            'status' => $this->status,
        ];
    }

    /**
     * @param Payment $payment
     * @return string
     */
    private function getReason(Payment $payment)
    {
        switch ($payment->payment_type) {

            case Payment::CART_PAYMENT:
                return 'Cart payment';

            case Payment::RESERVATION:
                return 'Reservation slots payment';

            default:
                return 'none';
        }
    }

    /**
     * @param Payment $payment
     * @return null
     */
    private function getEvent(Payment $payment)
    {
        if (!$payment->performances->isEmpty()) {
            return $payment->performances()->first()->event;
        }

        if (!$payment->reservations->isEmpty()) {
            return $payment->reservations()->first()->event;
        }
        return null;
    }
}
