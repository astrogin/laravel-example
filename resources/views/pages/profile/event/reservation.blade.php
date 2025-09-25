@extends('pages.profile.main')

@section('profile.page')
    <div>
        <reserve-performances :event="{{ json_encode($event) }}" />
    </div>
@endsection