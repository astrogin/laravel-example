@extends('pages.profile.main')

@section('profile.page')
    <div class="text-center">
        <h3>Create Studio</h3>
    </div>
    <div>
        <studio-create-form route="{{ $route }}"/>
    </div>
@endsection