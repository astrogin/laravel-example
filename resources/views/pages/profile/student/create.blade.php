@extends('pages.profile.main')

@section('profile.page')
    <div class="text-center">
        <student-create-form
                @isset($studio)
                :studio="{{ $studio }}"
                @endisset
                :classifications="{{ $classifications }}"
        />
    </div>
@endsection