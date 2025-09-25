@extends('pages.profile.main')

@section('profile.page')
    <div>
        <performance-edit-form :performance="{{ json_encode($performance) }}" />
    </div>
@endsection
