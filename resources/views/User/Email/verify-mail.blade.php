@component('mail::message')
    Please verify your email.If this isn't you who signed in to our website, you don't have to take any action. This link will expire in 1 minute.
    @component('mail::button', ['url' => $url, 'color' => 'primary', 'align' => 'center'])
        Verify Email
    @endcomponent
    Thanks,<br>
    BookStore
@endcomponent
