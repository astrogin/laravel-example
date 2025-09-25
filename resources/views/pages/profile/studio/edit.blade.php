@extends('pages.profile.main')

@section('profile.page')
    <div class="text-center">
        <h3>Edit Studio</h3>
    </div>
    <div>
        <studio-edit-form :studio="{{ $studio }}" route="{{ $route }}" />
    </div>
@endsection
