<?php

namespace App\Http\Requests\User\Performance;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'performance.name' => 'required|min:1|max:255',

            'performance.students' => 'required|array',
            'performance.students.0.first_name' => 'required|string|min:1|max:255',
            'performance.students.0.last_name' => 'required|string|min:1|max:255',
            'performance.students.0.birth_date' => 'required',
            'performance.students.0.student_classification_id' => 'required|exists:student_classifications,id',
            'performance.students.0.gender' => ['required', Rule::in(array_values(User::GENDER))],

            'performance.students.*.first_name' => 'string|min:1|max:255',
            'performance.students.*.last_name' => 'string|min:1|max:255',
            'performance.students.*.birth_date' => 'string',
            'performance.students.*.student_classification_id' => 'exists:student_classifications,id',
            'performance.students.*.gender' => [Rule::in(array_values(User::GENDER))],

            'performance.division' => 'required|exists:divisions,id',

            'performance.title' => 'array',
            'performance.title.necessary' => 'required_with:performance.title|boolean',
            'performance.title.id' => 'required_with:performance.title|numeric|exists:titles,id',

            'performance.category' => 'required|exists:categories,id',

            'performance.run_time' => 'required|array',
            'performance.run_time.minutes' => 'required|numeric|max:60|min:1',
            'performance.run_time.seconds' => 'required|numeric|max:60|min:1',

            'performance.accommodation' => 'array',
            'performance.accommodation.necessary' => 'required_with:performance.accommodation|boolean',
            'performance.accommodation.can_entry' => 'max:30000|min:0',
            'performance.accommodation.cant_entry' => 'max:30000|min:0',

            'performance.props' => 'array',
            'performance.props.necessary' => 'required_with:performance.props|boolean',
            'performance.props.description' => 'required_with:performance.props|string|max:65535|min:0',
            'performance.props.set_up.minutes' => 'required_with:performance.props|string|max:255|min:1',
            'performance.props.set_up.seconds' => 'required_with:performance.props|string|max:255|min:1',
            'performance.props.down.minutes' => 'required_with:performance.props|string|max:255|min:1',
            'performance.props.down.seconds' => 'required_with:performance.props|string|max:255|min:1',

        ];
    }
}
