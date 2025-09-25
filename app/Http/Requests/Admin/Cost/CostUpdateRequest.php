<?php

namespace App\Http\Requests\Admin\Cost;

use Illuminate\Foundation\Http\FormRequest;

class CostUpdateRequest extends FormRequest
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
            'regional.divisions.solo' => 'required|array',
            'regional.divisions.solo.full_price.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.solo.early_bird.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.solo.early_bird_plus.amount' => 'required|numeric|max:999999.99|min:0.00',

            'regional.divisions.duet_trio' => 'required|array',
            'regional.divisions.duet_trio.full_price.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.duet_trio.early_bird.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.duet_trio.early_bird_plus.amount' => 'required|numeric|max:999999.99|min:0.00',

            'regional.divisions.small_group' => 'required|array',
            'regional.divisions.small_group.full_price.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.small_group.early_bird.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.small_group.early_bird_plus.amount' => 'required|numeric|max:999999.99|min:0.00',

            'regional.divisions.large_group' => 'required|array',
            'regional.divisions.large_group.full_price.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.large_group.early_bird.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.large_group.early_bird_plus.amount' => 'required|numeric|max:999999.99|min:0.00',

            'regional.divisions.line' => 'required|array',
            'regional.divisions.line.full_price.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.line.early_bird.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.line.early_bird_plus.amount' => 'required|numeric|max:999999.99|min:0.00',

            'regional.divisions.mega_line' => 'required|array',
            'regional.divisions.mega_line.full_price.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.mega_line.early_bird.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.divisions.mega_line.early_bird_plus.amount' => 'required|numeric|max:999999.99|min:0.00',

            'regional.media' => 'required|array',
            'regional.media.media_fee_student.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.media.media_fee_2nd_sibling.amount' => 'required|numeric|max:999999.99|min:0.00',
            'regional.media.media_fee_add_sibling.amount' => 'required|numeric|max:999999.99|min:0.00',


            'final.divisions.solo' => 'required|array',
            'final.divisions.solo.full_price.amount' => 'required|numeric|max:999999.99|min:0.00',
            'final.divisions.solo.early_bird.amount' => 'required|numeric|max:999999.99|min:0.00',
            'final.divisions.solo.early_bird_plus.amount' => 'required|numeric|max:999999.99|min:0.00',
        ];
    }
}
