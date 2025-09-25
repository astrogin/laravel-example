<?php

namespace App\Http\Requests\User\Cart;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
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
            //credit card
            'cart.payment.first_name' => 'required|max:255|min:1',
            'cart.payment.last_name' => 'required|max:255|min:1',
            'cart.payment.card_number' => 'required_if:cart.payment.system_type,credit_card|max:16|min:13',
            'cart.payment.card_name' => 'required_if:cart.payment.system_type,credit_card|max:255|min:1',
            'cart.payment.exp_date' => 'required_if:cart.payment.system_type,credit_card|max:255|min:1',
            'cart.payment.cvv_code' => 'required_if:cart.payment.system_type,credit_card|min:3|max:4',

            'cart.payment.address' => 'required|array',
            'cart.payment.address.full_address' => 'required|string|min:1|max:65535',
            'cart.payment.address.address' => 'required|string|min:1|max:65535',
            'cart.payment.address.country' => 'required|string|min:1|max:255',
            'cart.payment.address.city' => 'required|string|min:1|max:255',
            'cart.payment.address.zip' => 'required|string|min:1|max:255',
            'cart.payment.address.lat' => 'required|string|min:1|max:255',
            'cart.payment.address.lng' => 'required|string|min:1|max:255',

            //e-check
            'cart.payment.bank_name' => 'required_if:cart.payment.system_type,credit_card|max:255|min:1',
            'cart.payment.routing_number' => 'required_if:cart.payment.system_type,credit_card|max:255|min:1',
            'cart.payment.account_number' => 'required_if:cart.payment.system_type,credit_card|max:255|min:1',
            'cart.payment.account_name' => 'required_if:cart.payment.system_type,credit_card|max:255|min:1',
            'cart.payment.check_date' => 'required_if:cart.payment.system_type,credit_card|max:255|min:1',
            'cart.payment.check_number' => 'required_if:cart.payment.system_type,credit_card|max:255|min:1',
        ];
    }
}
