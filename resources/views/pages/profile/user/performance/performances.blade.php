@extends('pages.profile.main')

@section('profile.page')
    <div>
        <performances :performances="{{ json_encode($performances->items()) }}" />
    </div>
    <div class="text-right">
        {{ $performances->links() }}
    </div>
@endsection
