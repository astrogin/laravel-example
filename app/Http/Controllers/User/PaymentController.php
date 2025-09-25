<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\Payment\PaymentsResource;
use App\Models\Payment\Payment;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $payments = Auth::user()->studio->payments()->where('status', Payment::SUCCESS)->paginate(3);

        return view('pages.profile.user.payment.payments', ['payments' => PaymentsResource::collection($payments)]);
    }
}
