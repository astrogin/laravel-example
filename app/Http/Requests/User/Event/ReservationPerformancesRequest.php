<?php

namespace App\Http\Requests\User\Event;

use App\Models\Event\Event;
use App\Rules\Event\CheckFreeReservation;
use Illuminate\Foundation\Http\FormRequest;

class ReservationPerformancesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'payment.performance_count' => ['required', new CheckFreeReservation()],
            'payment.first_name' => 'required|max:255|min:1',
            'payment.last_name' => 'required|max:255|min:1',
            'payment.card_number' => 'required|max:16|min:13',
            'payment.card_name' => 'required|max:255|min:1',
            'payment.exp_date' => 'required|max:255|min:1',
            'payment.cvv_code' => 'required|min:3|max:4',

            'payment.address' => 'required|array',
            'payment.address.full_address' => 'required|string|min:1|max:65535',
            'payment.address.address' => 'required|string|min:1|max:65535',
            'payment.address.country' => 'required|string|min:1|max:255',
            'payment.address.city' => 'required|string|min:1|max:255',
            'payment.address.zip' => 'required|string|min:1|max:255',
            'payment.address.lat' => 'required|string|min:1|max:255',
            'payment.address.lng' => 'required|string|min:1|max:255',
        ];
    }
}
