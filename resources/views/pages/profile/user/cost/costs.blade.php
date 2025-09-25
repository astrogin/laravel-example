@extends('pages.profile.main')

@section('profile.page')
    <div>
        <costs :costs="{{ json_encode($costs) }}" />
    </div>
@endsection