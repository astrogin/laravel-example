<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="wrapper text-center" id="app">
    <div>
        <init
                @if(Auth::user())
                user="{{ Auth::user()->load('roles')}}"
                @endif
                csrf="{{ csrf_token() }}"
                :errors="{{ $errors }}"
                :old-input="{{ json_encode(old()) }}"
        />
    </div>
    <div>
        <alert :session="{{ json_encode(session()->all()) }}" :errors="{{ $errors }}" />
    </div>
    @component('components.header')
    @endcomponent
    <div class="main-nav text-center col-md-10 d-inline-block">
        <div class="d-inline-block">
            @component('components.top-nav')
            @endcomponent
            @component('components.social')
            @endcomponent
        </div>
    </div>
    @yield('content')
    <div class="">
        @component('components.footer')
        @endcomponent
    </div>
    {{ session()->forget(['error', 'success']) }}
</div>
</body>
</html>
