@extends('pages.profile.admin.home')

@section('home.page.content')
    <div>
        <h2 class="mb-2">StarQuest Release Form</h2>
        <form action="{{ route('admin.home.manage.content.update') }}" method="post">
            @csrf
            @method('PATCH')
            <div>
                <release-form content="{{ old('description', $content->description) }}" />
            </div>
            <button type="submit" class="btn btn-success mt-3">Send</button>
        </form>
    </div>
@endsection