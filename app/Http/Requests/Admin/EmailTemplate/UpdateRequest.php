<?php

namespace App\Http\Requests\Admin\EmailTemplate;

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
            'name' => 'required|string|min:1|max:255',
            'subject' => 'string|min:1|max:255',
            'description' => 'string|min:1|max:255',
            'sender_name' => 'string|min:1|max:255',
            'sender_address' => 'string|min:1|max:255',
            'bcc_address' => 'string|min:1|max:255',
            'recipient_addresses' => 'array',
            'recipient_addresses.*.name' => 'max:65535',
            'template' => 'required|string|min:1|max:16777215',
        ];
    }
}
