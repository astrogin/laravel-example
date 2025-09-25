<?php

namespace App\Http\Requests\Student;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFamilyRequest extends FormRequest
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
            'family.name' => 'required|string|max:255|min:1',
            'family.id' => 'required|numeric|exists:student_families,id',

            'family.students' => 'required|array',
            'family.students.0.first_name' => 'required|string|min:1|max:255',
            'family.students.0.last_name' => 'required|string|min:1|max:255',
            'family.students.0.birth_date' => 'required',
            'family.students.0.student_classification_id' => 'required|exists:student_classifications,id',
            'family.students.0.gender' => ['required', Rule::in(array_values(User::GENDER))],

            'family.students.*.first_name' => 'string|min:1|max:255',
            'family.students.*.last_name' => 'string|min:1|max:255',
            'family.students.*.birth_date' => 'string',
            'family.students.*.student_classification_id' => 'exists:student_classifications,id',
            'family.students.*.gender' => [Rule::in(array_values(User::GENDER))],
        ];
    }
}
