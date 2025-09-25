@extends('pages.profile.main')

@section('profile.page')
    <div>
        <family-edit-form
                :family="{{ $family }}"
                :students="{{ json_encode($students) }}"
                :classifications="{{ json_encode($classifications) }}"
        />
    </div>
@endsection
