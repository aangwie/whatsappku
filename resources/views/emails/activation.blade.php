<x-mail::message>
    # Aktivasi Akun WhatsAppKu

    Halo {{ $user->name }},

    Terima kasih telah mendaftar di WhatsAppKu. Silakan klik tombol di bawah ini untuk mengaktifkan akun Anda.

    <x-mail::button :url="route('activate', $user->activation_token)">
        Aktifkan Akun
    </x-mail::button>

    Jika tombol di atas tidak berfungsi, Anda dapat menyalin dan menempelkan tautan berikut ke browser Anda:
    {{ route('activate', $user->activation_token) }}

    Terima kasih,<br>
    {{ config('app.name') }}
</x-mail::message>