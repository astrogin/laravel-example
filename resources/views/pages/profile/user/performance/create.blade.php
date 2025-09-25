@extends('pages.profile.main')

@section('profile.page')
    <div>
        <performance-create-form :performance="{{ json_encode($performance) }}" />
    </div>
@endsection
