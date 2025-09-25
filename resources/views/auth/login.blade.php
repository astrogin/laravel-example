@extends('layouts.app')

@section('content')
    <div class="container login-view white-background p-5 col-md-10">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center justify-content-center default-title">
                <h3 class="default-title">Welcome to StartQuest!</h3>
                <div class="col-md-5 gray_card black-blue-color">Studio Director Login</div>
                <div>
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-group row mt-2">
                            <div class="col-md-10 text-md-right">
                                <div class="d-inline-block col-md-5 text-md-right pr-0">
                                    <label for="username"
                                           class="col-form-label text-md-right">{{ __('Studio E-Mail Username') }}</label>
                                </div>
                                <div class="d-inline-block col-md-5 text-md-left">
                                    <input id="username" type="text"
                                           class="align-middle black-border-small-input
                                       form-control{{ $errors->has('username') ? ' is-invalid' : '' }}"
                                           name="username" value="{{ old('username') }}" required autofocus>

                                    @if ($errors->has('username'))
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('username') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-10 text-md-right">
                                <div class="d-inline-block col-md-5 text-md-right pr-0">
                                    <label for="password"
                                           class="col-form-label text-md-right">{{ __('Password') }}</label>
                                </div>
                                <div class="d-inline-block col-md-5 text-md-left">
                                    <input id="password" type="password"
                                           class="align-middle black-border-small-input
                                       form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                           name="password" required>

                                    @if ($errors->has('password'))
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-4 offset-md-4">
                                <button type="submit"
                                        class="d-inline-block black-purple-background oval-button text-white fz-15">
                                    {{ __('Login') }}
                                </button>
                                <br>
                                <a class="font-weight-light p-2 oval-button text-white fz-12 red-background"
                                   href="{{ route('password.request') }}">
                                    {{ __('Forgot Your Password?') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
