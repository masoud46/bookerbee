<x-mail::message>

<x-mail::hello :name="ucfirst($firstname)" />

{{ __("You are receiving this email because we received a password reset request for your account.") }}

{{ __("Please click the button below to reset your password.") }}

<x-mail::button :url="LaravelLocalization::getLocalizedURL(app()->getLocale(), route('password.reset', ['token' => $token . '?email=' . urlencode($email)]))">
{{ __('Reset Password') }}
</x-mail::button>

<i>{{ __("This password reset link will expire in :count minutes.", ['count' => $timeout]) }}</i>

{{ __("If you did not request a password reset, no further action is required.") }}


<x-mail::no-reply />

</x-mail::message>
