<?php

namespace App\Http\Controllers\User;

use App\Http\Requests\Student\DeleteGroupOfStudentsRequest;
use App\Http\Requests\Student\UpdateRequest;
use App\Http\Requests\User\Student\StoreRequest;
use App\Models\Student\Student;
use App\Models\Student\StudentClassification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $students = Auth::user()->studio()->firstOrFail()
            ->students()->with('classification')->paginate();

        $classifications = StudentClassification::all();


        return view('pages.profile.student.students', [
            'students' => $students,
            'classifications' => $classifications
        ]);
    }

    /**
     * @param Student $student
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show(Student $student)
    {
        $classifications = StudentClassification::all();

        return view('pages.profile.student.edit', [
            'student' => $student,
            'classifications' => $classifications
        ]);
    }

    /**
     * @param UpdateRequest $request
     * @param Student $student
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateRequest $request, Student $student)
    {
        $student->update([
            'student_classification_id' => $request->student['student_classification_id'],
            'first_name' => $request->student['first_name'],
            'last_name' => $request->student['last_name'],
            'gender' => $request->student['gender'],
            'birth_date' => $request->student['birth_date'],
        ]);

        return back()->withInput()->with('success', 'Student Updated');
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        $classifications = StudentClassification::all();

        return view('pages.profile.student.create', ['classifications' => $classifications]);
    }

    /**
     * @param StoreRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreRequest $request)
    {
        $studio = Auth::user()->studio()->firstOrFail();

        Student::create([
            'studio_id' => $studio->id,
            'student_classification_id' => $request->student['student_classification_id'],
            'first_name' => $request->student['first_name'],
            'last_name' => $request->student['last_name'],
            'gender' => $request->student['gender'],
            'birth_date' => $request->student['birth_date'],
        ]);

        return back()->withInput()->with('success', 'Students Created');
    }

    /**
     * @param DeleteGroupOfStudentsRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(DeleteGroupOfStudentsRequest $request)
    {
        Student::whereIn('id', $request->students)->delete();

        return back()->withInput()->with('success', 'Students deleted');
    }
}
