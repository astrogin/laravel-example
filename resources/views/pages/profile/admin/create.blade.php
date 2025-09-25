@extends('pages.profile.admin.home')

@section('home.page.content')
    <div class="text-center">
        <h2>Create Administrator</h2>
        <div class="col-md-6 d-inline-block mt-3">
            <form action="{{ route('admin.store') }}" method="post">
                @csrf
                <div class="form-group">
                    <label class="col-sm-4 col-form-label d-inline-block text-right" for="first_name">
                        First name
                    </label>
                    <div class="col-sm-7 d-inline-block">
                        <input type="text" class="form-control" id="first_name" name="first_name"
                               placeholder="Enter first name">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-4 col-form-label d-inline-block text-right" for="last_name">Last name</label>
                    <div class="col-sm-7 d-inline-block">
                        <input type="text" class="form-control" id="last_name" name="last_name"
                               placeholder="Enter last name">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-4 col-form-label d-inline-block text-right" for="username">Email
                        address</label>
                    <div class="col-sm-7 d-inline-block">
                        <input type="email" class="form-control" id="username" name="username"
                               placeholder="Enter email">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-4 col-form-label d-inline-block text-right" for="username_confirmation">
                        Confirm Email address
                    </label>
                    <div class="col-sm-7 d-inline-block">
                        <input type="email" class="form-control" id="username_confirmation"
                               name="username_confirmation" placeholder="Confirm email">
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Submit</button>
            </form>
        </div>
    </div>
@endsection