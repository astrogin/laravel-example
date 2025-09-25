@extends('pages.profile.admin.home')

@section('home.page.content')
    <div>
        <a href="{{ route('admin.email.templates.create') }}" class="btn btn-primary float-left mb-4">
            Create template
        </a>
        <email-template :templates="{{ json_encode($templates->items()) }}" />
    </div>
    <div class="text-right">
        {{ $templates->links() }}
    </div>
@endsection