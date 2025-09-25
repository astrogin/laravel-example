@extends('pages.profile.main')

@section('profile.page')
    <div class="text-center">
        <div class="col-md-8 d-inline-block text-left">
            <h3 class="d-inline-block">(Administrator) {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h3>
            <div class="d-inline-block ml-2 float-right">
                <b-btn v-b-modal.change_password variant="btn-sm btn-outline-primary">Change password</b-btn>
                <b-modal id="change_password"
                         title="Change password">
                    <form id="change_password_form">
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" placeholder="Password">
                        </div>
                        <div class="form-group">
                            <label for="re_password">Re-enter Password</label>
                            <input type="password" class="form-control" id="re_password"
                                   placeholder="Re-enter Password">
                        </div>
                    </form>
                    <div slot="modal-ok">
                        <button type="submit" class="btn btn-sm btn-primary" form="change_password_form">Submit</button>
                    </div>
                </b-modal>
            </div>
        </div>
        <ul class="nav mt-3">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.create') }}">Add administrator</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.email.templates') }}">Manage email templates</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.list') }}">Admin Accounts</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Purge Last Year's data</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.fee') }}">Set new year and Fees</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Show M arketing Feedback</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.home.manage.content') }}">Manage Content</a>
            </li>
        </ul>
        <div class="mt-5">
            @yield('home.page.content')
        </div>
    </div>
@endsection
