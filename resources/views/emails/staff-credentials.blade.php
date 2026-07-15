@component('mail::message')
    # Welcome to {{ config('app.name') }}

    Your login account has been created. Please use the credentials below to log in.

    @component('mail::panel')
        **Username:** {{ $credentials['username'] }}<br>
        **Email:** {{ $credentials['email'] }}<br>
        **Password:** {{ $credentials['password'] }}
    @endcomponent

    @component('mail::button', ['url' => $credentials['url'], 'color' => 'primary'])
        Log In Here
    @endcomponent

    If you did not expect this email, please contact HR.

    Thanks,<br>
    {{ config('app.name') }} HR Team
@endcomponent
