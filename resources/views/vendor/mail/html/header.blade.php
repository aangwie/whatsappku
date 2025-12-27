@props(['url'])
<tr>
    <td class="header">
        @php
            $appName = config('app.name');
        @endphp
        <a href="{{ $url }}" style="display: inline-block;">
            @if (isset($logoCid) && $logoCid)
                <img src="{{ $logoCid }}" class="logo" alt="{{ $appName }}" style="max-height: 75px; width: auto;">
            @else
                {{ $appName }}
            @endif
        </a>
    </td>
</tr>