@extends('pages.profile.main')

@section('profile.page')
    <div class="text-center">
        <event-create-form :managers="{{ json_encode($managers) }}" />
    </div>
@endsection