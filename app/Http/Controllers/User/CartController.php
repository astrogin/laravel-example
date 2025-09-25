<?php

namespace App\Http\Controllers\User;

use App\Events\CartPayment;
use App\Events\PaymentCreate;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\Cart\PaymentRequest;
use App\Http\Resources\Cart\CartResource;
use App\Models\Payment\Payment;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $cart = Auth::user()->studio->cart()->firstOrFail();

        return view('pages.profile.user.cart.cart', ['cart' => new CartResource($cart)]);
    }

    /**
     * @param PaymentRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function pay(PaymentRequest $request)
    {
        $studio = Auth::user()->studio;

        $description = __('payment.cart', [
            'studio' => $studio->name,
            'performance_ids' => $studio->cart->performances()->get()->pluck('id')
        ]);

        $payment = $studio->payments()->create([
            'system_type' => $request->cart['payment']['system_type'],
            'payment_type' => Payment::CART_PAYMENT,
            'amount' => $studio->cart->total,
            'status' => Payment::NEW,
            'description' => $description
        ]);

        event(new PaymentCreate($request->cart['payment'], $payment));
        event(new CartPayment($studio->cart, $payment));

        return back()->withInput();
    }
}
