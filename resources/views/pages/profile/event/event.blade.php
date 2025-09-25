@extends('pages.profile.main')

@section('profile.page')
    @if(Auth::user() && Auth::user()->isAdmin())
        <a class="btn btn-primary mb-2" href="{{ route('admin.events.create') }}">Add Event</a>
    @endif
    @component('components.search')
        {{ route('admin.events.search') }}
    @endcomponent
    <div>
        <events :events="{{ json_encode($events->items())  }}" />
    </div>
    {{ $events->links() }}
@endsection