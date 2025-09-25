@extends('pages.profile.main')

@section('profile.page')
    @component('components.search')
        {{ route('admin.students.search') }}
    @endcomponent
    <div>
        <students
                students="{{ json_encode($students->items()) }}"
                classifications="{{ json_encode($classifications) }}"
        />
    </div>
    <div class="text-right">
        {{ $students->links() }}
    </div>
@endsection
