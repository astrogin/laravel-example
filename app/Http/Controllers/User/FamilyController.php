<?php

namespace App\Http\Controllers\User;

use App\Events\FamilyCreate;
use App\Events\FamilyUpdate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreFamilyRequest;
use App\Http\Requests\Student\UpdateFamilyRequest;
use App\Models\Student\Student;
use App\Models\Student\StudentClassification;
use App\Models\Student\StudentFamily;
use Illuminate\Support\Facades\Auth;

class FamilyController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $familyIds = Auth::user()->studio->students()->whereNotNull('family_id')->pluck('family_id')->unique();

        $families = StudentFamily::whereIn('id', $familyIds)->paginate();

        return view('pages.profile.student.family.families', ['families' => $families]);
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        $students = Auth::user()->studio->students;
        $classifications = StudentClassification::all();

        return view('pages.profile.student.family.create',
            ['students' => $students, 'classifications' => $classifications]);
    }

    /**
     * @param StoreFamilyRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreFamilyRequest $request)
    {
        $studio = Auth::user()->studio;

        $family = StudentFamily::create(['name' => $request->family['name']]);

        event(new FamilyCreate($request, $family, $studio));

        return back()->withInput()->with('success', 'Family Created');
    }

    /**
     * @param StudentFamily $family
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(StudentFamily $family)
    {
        $students = Auth::user()->studio->students;
        $classifications = StudentClassification::all();
        $family = $family->load('students');

        return view('pages.profile.student.family.edit',
            ['students' => $students, 'classifications' => $classifications, 'family' => $family]);
    }

    /**
     * @param UpdateFamilyRequest $request
     * @param StudentFamily $family
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateFamilyRequest $request, StudentFamily $family)
    {
        $studio = Auth::user()->studio;

        $family->name = $request->family['name'];
        $family->save();

        event(new FamilyUpdate($request, $family, $studio));

        return back()->withInput()->with('success', 'Family Updated');
    }

    /**
     * @param StudentFamily $family
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(StudentFamily $family)
    {
        Student::where('family_id', $family->id)->update(['family_id' => null]);
        $family->delete();

        return back()->withInput()->with('success', 'Family Deleted');
    }
}
