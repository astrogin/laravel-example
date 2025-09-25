<?php

namespace App\Http\Requests\Student;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'student.id' => 'required',
            'student.first_name' => 'required|string|min:1|max:255',
            'student.last_name' => 'required|string|min:1|max:255',
            'student.student_classification_id' => 'required|exists:student_classifications,id',
            'student.gender' => ['required', Rule::in(array_values(User::GENDER))],
            'student.birth_date' => 'required'
        ];
    }
}
