<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ReleaseFormUpdateRequest;
use App\Models\Content;
use App\Http\Controllers\Controller;

class ContentController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $content = Content::where('type', Content::RELEASE_FORM)->first();

        return view('pages.profile.admin.manage-content', ['content' => $content]);
    }

    /**
     * @param ReleaseFormUpdateRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ReleaseFormUpdateRequest $request)
    {
        $content = Content::where('type', Content::RELEASE_FORM)->firstOrFail();

        $content->description = $request->description;
        $content->save();

        return back()->withInput()->with('success', 'Release form updated');
    }
}
