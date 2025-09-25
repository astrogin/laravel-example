@extends('pages.profile.main')

@section('profile.page')
    <div>
        <cart :cart="{{ json_encode($cart) }}" />
    </div>
@endsection