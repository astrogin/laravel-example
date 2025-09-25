@extends('pages.profile.main')

@section('profile.page')
    @component('components.search')
        {{ route('admin.students.search') }}
    @endcomponent
    <div>
        <families :families="{{ json_encode($families->items()) }}" />
    </div>
    <div class="text-right">
        {{ $families->links() }}
    </div>
@endsection
