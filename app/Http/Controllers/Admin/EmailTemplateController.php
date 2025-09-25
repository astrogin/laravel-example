<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\EmailTemplate\StoreRequest;
use App\Http\Requests\Admin\EmailTemplate\UpdateRequest;
use App\Models\EmailTemplate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmailTemplateController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $templates = EmailTemplate::paginate();

        return view('pages.profile.admin.email-templates.list', ['templates' => $templates]);
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        return view('pages.profile.admin.email-templates.create');
    }

    /**
     * @param StoreRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreRequest $request)
    {
        $newTemplate = $request->only(
            'name',
            'subject',
            'description',
            'sender_name',
            'sender_address',
            'bcc_address',
            'recipient_addresses',
            'template'
        );

        EmailTemplate::create($newTemplate);

        return back()->withInput()->with('success', 'Template created');
    }

    /**
     * @param EmailTemplate $template
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(EmailTemplate $template)
    {
        return view('pages.profile.admin.email-templates.edit', ['template' => $template]);
    }

    /**
     * @param UpdateRequest $request
     * @param EmailTemplate $template
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateRequest $request, EmailTemplate $template)
    {
        $newTemplate = $request->only(
            'name',
            'subject',
            'description',
            'sender_name',
            'sender_address',
            'bcc_address',
            'recipient_addresses',
            'template'
        );

        $template->update($newTemplate);

        return back()->withInput()->with('success', 'Template updated');
    }

    /**
     * @param EmailTemplate $template
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(EmailTemplate $template)
    {
        $template->delete();

        return back()->withInput()->with('success', 'Template deleted');
    }
}
