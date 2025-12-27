@props(['url'])
<tr>
    <td class="header">
        @php
            // Use the current application URL for the link to avoid localhost issues
            $finalUrl = url('/');

            // Get custom logo from settings
            $customLogo = \App\Models\Setting::getValue('favicon');

            // Clean up base64 string (ensure it's a single line with no whitespace)
            if ($customLogo && strpos($customLogo, 'data:image') === 0) {
                $customLogo = preg_replace('/\s+/', '', $customLogo);
            } else {
                $customLogo = null;
            }
        @endphp
        <a href="{{ $finalUrl }}" style="display: inline-block;">
            @if ($customLogo)
                <img src="{{ $customLogo }}" class="logo" alt="{{ config('app.name') }}"
                    style="max-height: 75px; width: auto;">
            @elseif (trim($slot) === 'Laravel')
                <img src="https://laravel.com/img/notification-logo.png" class="logo" alt="Laravel Logo">
            @else
                {{ $slot }}
            @endif
        </a>
    </td>
</tr>