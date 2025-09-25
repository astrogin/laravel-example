@extends('layouts.app')

@section('content')
    <div class="col-md-10 text-left d-inline-block white-background pt-4 pb-4">
        <div class="text-center">
            @component('components.profile-menu')
            @endcomponent
        </div>
        @yield('profile.page')
    </div>
@endsection