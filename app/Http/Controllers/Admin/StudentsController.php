<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Student\SetClassificationRequest;
use App\Http\Requests\Admin\Student\StoreRequest;
use App\Http\Requests\Student\DeleteGroupOfStudentsRequest;
use App\Http\Requests\Student\UpdateRequest;
use App\Models\Student\Student;
use App\Http\Controllers\Controller;
use App\Models\Student\StudentClassification;
use App\Models\Studio\Studio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class StudentsController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $students = Student::with('classification')->paginate();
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
     * @param Studio $studio
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create(Studio $studio)
    {
        $classifications = StudentClassification::all();

        return view('pages.profile.student.create', ['studio' => $studio, 'classifications' => $classifications]);
    }

    /**
     * @param StoreRequest $request
     * @param Studio $studio
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreRequest $request, Studio $studio)
    {
        $studio->students()->create([
            'student_classification_id' => $request->student['student_classification_id'],
            'first_name' => $request->student['first_name'],
            'last_name' => $request->student['last_name'],
            'gender' => $request->student['gender'],
            'birth_date' => $request->student['birth_date'],
        ]);

        return back()->withInput()->with('success', 'Student created');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function search(Request $request)
    {
        $students = Student::with('classification')
            ->orWhere('first_name', 'like', '%' . $request->search . '%')
            ->orWhere('last_name', 'like', '%' . $request->search . '%')
            ->byStudio($request->studio_id)
            ->paginate()->appends(Input::except('page'));

        $classifications = StudentClassification::all();

        return view('pages.profile.student.students', [
            'students' => $students,
            'classifications' => $classifications
        ]);
    }

    /**
     * @param SetClassificationRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setClassification(SetClassificationRequest $request)
    {
        $studentClassification = StudentClassification::findOrFail($request->classification);

        Student::whereIn('id', $request->students)
            ->update(['student_classification_id' => $studentClassification->id]);

        return back()->withInput()->with('success', 'Classification Updated');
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
