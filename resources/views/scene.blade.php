@php
    $rods = $code ? [150 => [2, 3], 490 => [4, 2]] : [130 => [3, 4], 206 => [5, 2], 282 => [1, 6], 358 => [4, 3], 434 => [6, 1], 510 => [2, 5]];
    $golden = $code ? 490 : 358;
@endphp

<svg class="sk-panel" viewBox="0 0 600 640" preserveAspectRatio="xMidYMid slice" fill="none">
    <defs>
        <linearGradient id="ab-board" x2="0" y2="1">
            <stop stop-color="var(--board)" />
            <stop offset="1" stop-color="var(--board-foot)" />
        </linearGradient>
    </defs>
    <path d="M0 0H600V640H0Z" fill="url(#ab-board)" />
    <path d="M92 78V562M508 78V562" stroke="var(--rod)" stroke-width="10" stroke-linecap="round" />

    @foreach ($rods as $y => [$left, $right])
        <path d="M92 {{ $y }}H508" stroke="var(--rod)" stroke-width="3" />

        @for ($bead = 0; $bead < $left; $bead++)
            <rect
                x="{{ 104 + $bead * 36 }}"
                y="{{ $y - 25 }}"
                width="32"
                height="50"
                rx="15"
                fill="var({{ $y === $golden && $bead === $left - 1 ? '--bead-3' : '--bead' }})"
            />
        @endfor

        @for ($bead = 0; $bead < $right; $bead++)
            <rect x="{{ 464 - $bead * 36 }}" y="{{ $y - 25 }}" width="32" height="50" rx="15" fill="var(--bead-2)" />
        @endfor
    @endforeach

    @if ($code)
        <text x="300" y="402" text-anchor="middle" font-size="228" font-weight="600" letter-spacing="-6" fill="#fff">
            {{ $code }}
        </text>
    @endif
</svg>
