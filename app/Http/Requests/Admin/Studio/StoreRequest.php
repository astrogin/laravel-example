<?php

namespace App\Http\Requests\Admin\Studio;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'studio_name' => 'required|string|min:1|max:255',
            'studio_email' => 'required|email|min:1|max:255',

            'studio_locked' => 'required|boolean',
            'payment_locked' => 'required|boolean',
            'music_locked' => 'required|boolean',

            'staff' => 'required|array',
            'staff.0.position' => 'required|string|min:1|max:255',
            'staff.0.announce' => 'required|string|min:1|max:255',
            'staff.0.first_name' => 'required|string|min:1|max:255',
            'staff.0.last_name' => 'required|string|min:1|max:255',
            'staff.0.email' => 'required|email|min:1|max:255',

            'main_studio_address' => 'required|array',
            'main_studio_address.full_address' => 'required|string|min:1|max:65535',
            'main_studio_address.address' => 'required|string|min:1|max:65535',
            'main_studio_address.country' => 'required|string|min:1|max:255',
            'main_studio_address.city' => 'required|string|min:1|max:255',
            'main_studio_address.zip' => 'required|string|min:1|max:255',
            'main_studio_address.lat' => 'required|string|min:1|max:255',
            'main_studio_address.lng' => 'required|string|min:1|max:255',

            'same_address_as_studio' => 'string|min:1|max:255',

            'teacher_packet_address' => 'array',
            'teacher_packet_address.full_address' => 'required_with:teacher_packet_address|string|min:1|max:65535',
            'teacher_packet_address.address' => 'required_with:teacher_packet_address|string|min:1|max:65535',
            'teacher_packet_address.country' => 'required_with:teacher_packet_address|string|min:1|max:255',
            'teacher_packet_address.city' => 'required_with:teacher_packet_address|string|min:1|max:255',
            'teacher_packet_address.zip' => 'required_with:teacher_packet_address|string|min:1|max:255',
            'teacher_packet_address.lat' => 'required_with:teacher_packet_address|string|min:1|max:255',
            'teacher_packet_address.lng' => 'required_with:teacher_packet_address|string|min:1|max:255',

            'contacts' => 'required|array',
            'contacts.0.position' => 'required|string|min:1|max:255',
            'contacts.0.type' => 'required|string|min:1|max:255',
            'contacts.0.phone' => 'required|string|min:1|max:255',
            'contacts.0.note' => 'string|min:1|max:255',

            'contacts.1.position' => 'required|string|min:1|max:255',
            'contacts.1.type' => 'required|string|min:1|max:255',
            'contacts.1.phone' => 'required|string|min:1|max:255',
            'contacts.1.note' => 'string|min:1|max:255',

            'voucher' => 'array',
            'voucher.description.id' => 'required_with:voucher|string|min:1|max:255',
            'voucher.amount' => 'required_with:voucher|string|min:1|max:255',
            'voucher.expired_date' => 'required_with:voucher|string|min:1|max:255',

            'rebate' => 'array',
            'rebate.description.minimum_to_apply' => 'required_with:rebate|string|min:1|max:255',
            'rebate.amount' => 'required_with:rebate|string|min:1|max:255',
            'rebate.expired_date' => 'required_with:rebate|string|min:1|max:255',

            'free_entry' => 'array',
            'free_entry.expired_date' => 'required_with:free_entry|string|min:1|max:255',

            'media_fee_opt_in' => 'string|min:1|max:255',

            'certificates' => 'array',
            'certificates.*.description' => 'required_with:certificates|min:1|max:255',
            'certificates.*.amount' => 'required_with:certificates|string|min:1|max:255',
            'certificates.*.expired_date' => 'required_with:certificates|string|min:1|max:255'
        ];
    }
}
