@component('mail::message')
# Your credentials.

Login: {{ $user->username }}

Password: {{ $password }}

@component('mail::button', ['url' => url('/')])
Go to Login
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
