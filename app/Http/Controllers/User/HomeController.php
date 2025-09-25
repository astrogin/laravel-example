<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $studio = Auth::user()->studio;
        $pdf = [];
        Content::where('type', Content::ENTRY_FEES_PDF)
            ->orWhere('type', Content::CANADIAN_EXCHANGE_PDF)
            ->orWhere('type', Content::GOLDEN_TICKET_PDF)->get()->map(function ($content) use (&$pdf) {
                $pdf[$content->type] = $content->description;
            });

        return view('pages.profile.user.home', ['studio' => $studio, 'pdf' => $pdf]);
    }
}
