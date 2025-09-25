@extends('pages.profile.main')

@section('profile.page')
    <div class="text-center">
        <event-edit-form :managers="{{ json_encode($managers) }}" :event="{{ json_encode($event) }}" />
    </div>
@endsection