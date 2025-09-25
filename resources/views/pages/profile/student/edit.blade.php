@extends('pages.profile.main')

@section('profile.page')
    <div class="text-center">
        <student-edit-form
                :student="{{ $student }}"
                :classifications="{{ $classifications }}"
        />
    </div>
@endsection