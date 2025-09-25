@extends('pages.profile.admin.home')

@section('home.page.content')
    <div>
        <h2>Create Template</h2>
        <email-template-edit-form :template="{{ $template }}" />
    </div>
@endsection