@props(['url'])
<tr>
    <td class="header">
        @php
            $finalUrl = (strpos($url, 'localhost') !== false) ? url('/') : $url;
            $customLogo = \App\Models\Setting::getValue('favicon');
            $logoSrc = null;

            if ($customLogo && preg_match('/^data:image\/(\w+);base64,(.+)$/', $customLogo, $matches)) {
                try {
                    $extension = $matches[1];
                    $data = base64_decode($matches[2]);
                    $logoSrc = $message->embedData($data, 'logo.' . $extension);
                } catch (\Exception $e) {
                    $logoSrc = $customLogo; // Fallback to raw base64 if embedding fails
                }
            }
        @endphp
        <a href="{{ $finalUrl }}" style="display: inline-block;">
            @if ($logoSrc)
                <img src="{{ $logoSrc }}" class="logo" alt="{{ config('app.name') }}" style="max-height: 50px;">
            @elseif (trim($slot) === 'Laravel')
                <img src="https://laravel.com/img/notification-logo.png" class="logo" alt="Laravel Logo">
            @else
                {{ $slot }}
            @endif
        </a>
    </td>
</tr>