@extends('pages.profile.main')

@section('profile.page')
    <div class="text-center">
        <div class="d-inline-block col-md-8">
            <h3 class="d-inline-block align-text-top">Welcome, {{ $studio->name }} Studio!</h3>
            <div class="col-md-3 d-inline-block text-left align-text-top float-right">
                <div class="d-inline-block ml-2 float-right">
                    <b-btn v-b-modal.change_password variant="btn-sm btn-outline-primary">Change password</b-btn>
                    <b-modal id="change_password"
                             @if ($errors->has('password'))
                             :visible="true"
                             @endif
                             title="Change password">
                        <form action="{{ route('user.reset.password') }}" id="change_password_form" method="post">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" name="password"
                                       class="form-control @if ($errors->has('password')) border-danger @endif"
                                       id="password" placeholder="Password">
                                @if ($errors->has('password'))
                                    <small class="form-text text-danger position-absolute">
                                        <p class="mb-0 float-left">{{ $errors->first('password') }}</p>
                                    </small>
                                @endif
                            </div>
                            <div class="form-group">
                                <label for="re_password">Re-enter Password</label>
                                <input type="password" id="re_password"
                                       class="form-control @if ($errors->has('password_confirmation')) border-danger @endif"
                                       name="password_confirmation" placeholder="Re-enter Password">
                                @if ($errors->has('password_confirmation'))
                                    <small class="form-text text-danger position-absolute">
                                        <p class="mb-0 float-left">{{ $errors->first('password_confirmation') }}</p>
                                    </small>
                                @endif
                            </div>
                        </form>
                        <div slot="modal-ok">
                            <button type="submit" class="btn btn-sm btn-primary" form="change_password_form">Submit
                            </button>
                        </div>
                    </b-modal>
                </div>
            </div>
            <div class="col-md-12">
                <a class="col-md-3 d-inline-block align-text-top" href="{{ $pdf['entry_fees_pdf'] }}" target="_blank">
                    <img src="{{ asset('images/Early_Bird_Plus_Logo.png') }}" alt="" width="100" height="100">
                    <p>(click above to view entry fee information)</p>
                </a>
                <a class="col-md-3 d-inline-block align-text-top" href="{{ $pdf['canadian_exchange_pdf'] }}"
                   target="_blank">
                    <img src="{{ asset('images/Canadian_Exchange_Logo.png') }}" alt="" width="100" height="100">
                    <p>(click above to view Canadian exchange information)</p>
                </a>
                <a class="col-md-3 d-inline-block align-text-top" href="{{ $pdf['golden_ticket_pdf'] }}"
                   target="_blank">
                    <img src="{{ asset('images/Golden_Ticket_Logo.png') }}" alt="" width="100" height="100">
                    <p>(click above to view golden ticket information)</p>
                </a>
            </div>
            <div class="d-inline-block col-md-5 mt-5 align-text-top">
                <h4>{{\Carbon\Carbon::now()->year}} Season</h4>
                <a href="">Click here for our Regional Update</a>
                <p>over 70% of Our Events Sell Out Prior to the New Year</p>
                <a href="">Reserve Your Space Now!</a>
            </div>
            <div class="d-inline-block col-md-6 mt-5 border align-text-top">
                <div class="d-inline-block col-md-11 border-bottom">
                    <p class="fz-12"><strong>Best Sequence to register your performances.</strong></p>
                </div>
                <p class="fz-10 mt-1">1. Click to add your students.
                    <a href="{{ route('user.students') }}">Add Student</a>
                </p>
                <p class="fz-10">2. Click to reserve slots for event and add your performances.
                    <a href="{{ route('user.events') }}">Chose Event</a>
                </p>
                <p class="fz-10">3. Click to submit and pay for your entries.
                    <a href="{{ route('user.cart') }}">Submit and Pay</a>
                </p>
            </div>
            <div class="col-md-12 mt-5">
                <h4>Judges' Video Critiques</h4>
                <p><strong>Available Tuesday after your event by 5pm EST!</strong></p>
                <a href="{{ $studio->critiques_file_link }}">Download your video critiques!</a>
            </div>
        </div>
    </div>
@endsection