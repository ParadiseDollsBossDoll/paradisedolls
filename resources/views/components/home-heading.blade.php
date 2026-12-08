@props(['title', 'accent' => '', 'level' => 2, 'script' => false, 'underline' => false])
@php
    $tag = $level === 1 ? 'h1' : 'h2';
    $parts = $accent !== '' && str_contains($title, $accent) ? explode($accent, $title, 2) : null;
@endphp
<{{ $tag }} {{ $attributes->class(['bdc-reference-heading', 'bdc-heading-underlined' => $underline]) }}>
    @if ($parts)
        {{ $parts[0] }}<span @class(['bdc-heading-accent', 'bdc-heading-script' => $script, 'bdc-heading-brand' => $title === 'Why I Started Boss Doll Creators'])>
            @if ($title === 'Why I Started Boss Doll Creators')
                Boss Doll<br>Creators
            @else
                {{ $accent }}
            @endif
            @if (trim($parts[1]) === '')
                <span class="bdc-heading-heart" aria-hidden="true">♡</span>
            @endif
        </span>{{ $parts[1] }}
    @else
        {{ $title }}
    @endif
</{{ $tag }}>
