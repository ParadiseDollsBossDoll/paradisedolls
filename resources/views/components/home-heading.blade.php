@props(['title', 'accent' => '', 'level' => 2])
@php
    $tag = $level === 1 ? 'h1' : 'h2';
    $parts = $accent !== '' && str_contains($title, $accent) ? explode($accent, $title, 2) : null;
@endphp
<{{ $tag }} {{ $attributes->class(['bdc-reference-heading']) }}>
    @if ($parts)
        {{ $parts[0] }}<span class="bdc-heading-accent">{{ $accent }}</span>{{ $parts[1] }}
        @if (trim($parts[1]) === '')
            <span class="bdc-heading-heart" aria-hidden="true">♡</span>
        @endif
    @else
        {{ $title }}
    @endif
</{{ $tag }}>
