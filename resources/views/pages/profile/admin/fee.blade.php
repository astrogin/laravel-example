@extends('pages.profile.admin.home')

@section('home.page.content')
    <div>
        <cost-form :costs="{{ json_encode($costs) }}" />
    </div>
@endsection
