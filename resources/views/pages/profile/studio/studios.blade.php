@extends('pages.profile.main')

@section('profile.page')
    <a class="btn btn-primary mb-2" href="{{ route('admin.studios.create') }}">Add Studio</a>
    @component('components.search')
        {{ route('admin.studios.search') }}
    @endcomponent
    <div>
        <studios-list studios="{{ json_encode($studios->items()) }}" />
    </div>
    <div class="text-right">
        {{ $studios->links() }}
    </div>
@endsection