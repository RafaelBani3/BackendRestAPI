@component('mail::message')
# Halo, {{ $user->name }}

Silakan klik tombol di bawah ini untuk verifikasi email Anda:

@component('mail::button', ['url' => $url])
Verifikasi Email
@endcomponent

Jika Anda tidak mendaftarkan akun ini, abaikan email ini.

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent
