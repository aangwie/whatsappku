@props(['url'])
<tr>
    <td class="header">
        @php
            $customLogo = \App\Models\Setting::getValue('favicon');
            $appName = config('app.name');
        @endphp
        <a href="{{ $url }}" style="display: inline-block;">
            @if ($customLogo && strpos($customLogo, 'data:image') === 0)
                <img src="{{ $customLogo }}" class="logo" alt="{{ $appName }}" style="max-height: 75px; width: auto;">
            @else
                {{ $appName }}
            @endif
        </a>
    </td>
</tr>