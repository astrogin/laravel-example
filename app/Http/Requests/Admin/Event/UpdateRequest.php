<?php

namespace App\Http\Requests\Admin\Event;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
            'event.id' => 'required',
            'event.location_name' => 'required|max:255|min:1',

            'event_address' => 'required|array',
            'event_address.lat' => 'required|max:255',
            'event_address.lng' => 'required|max:255',
            'event_address.full_address' => 'required|max:255',
            'event_address.address' => 'required|max:255',
            'event_address.country' => 'required|max:255',
            'event_address.city' => 'required|max:255',
            'event_address.zip' => 'required|max:255',

            'event.manager.name' => 'required|max:255|min:1',
            'event.manager.email' => 'required|string|email|max:255',
            'event.manager.phone' => 'required|max:255|min:1',

            'event.start_date' => 'required|max:255|min:1',
            'event.end_date' => 'required|max:255|min:1',

            'event.student_solos_count' => 'required|numeric|max:999999|min:0',
            'event.max_performances_count' => 'required|numeric|max:999999|min:0',
        ];
    }
}
