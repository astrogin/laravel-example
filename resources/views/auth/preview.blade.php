@extends('layouts.app')

@section('content')
    <div class="col-md-10 text-left d-inline-block white-background pt-4 pb-4">
        <div class="col-md-4">
            <h2>Welcome to StarQuest Online.</h2>
            <div>
                If you are a studio owner, and have not registered, please click "Register" to enter your studio
                information, otherwise click "Login" to continue to the login page. <br> <br>

                All accounts must be verified as valid dance studios in order to access our online services. <br> <br>

                If you have questions or would like assistance, please call us at (919) 363-2900. <br>
            </div>
            <div class="mt-3">
                <a href="{{ route('register') }}">
                    <img src="https://register.starquestdance.com/img/btn/register.png" alt="Register">
                </a>
                <a href="{{ route('login') }}">
                    <img src="https://register.starquestdance.com/img/btn/login.png" alt="Login">
                </a>
            </div>
        </div>
    </div>
@endsection