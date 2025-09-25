@extends('pages.profile.main')

@section('profile.page')
    <div>
        <family-create-form
                :students="{{ json_encode($students) }}"
                :classifications="{{ json_encode($classifications) }}"
        />
    </div>
@endsection
