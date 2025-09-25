@extends('pages.profile.main')

@section('profile.page')
    <div>
        <payments :payments="{{ json_encode($payments->items()) }}"/>
    </div>
    <div class="text-right">
        {{ $payments->links() }}
    </div>
@endsection