@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: inline-block;">
            @php
                $customLogo = \App\Models\Setting::getValue('favicon');
            @endphp
            @if ($customLogo)
                <img src="{{ $customLogo }}" class="logo" alt="{{ config('app.name') }}" style="max-height: 50px;">
            @elseif (trim($slot) === 'Laravel')
                <img src="https://laravel.com/img/notification-logo.png" class="logo" alt="Laravel Logo">
            @else
                {{ $slot }}
            @endif
        </a>
    </td>
</tr>