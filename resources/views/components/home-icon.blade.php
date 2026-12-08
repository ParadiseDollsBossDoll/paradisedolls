@props(['name' => 'heart'])
@php
    // Small native SVG set for the reference artwork. Names never become unescaped markup.
    $paths = [
        'heart' => ['M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z'],
        'shield' => ['M12 2 3 6v6c0 5 9 10 9 10s9-5 9-10V6L12 2Z', 'm8 12 3 3 5-6'],
        'home' => ['m2 11 10-9 10 9', 'M5 9v12h5v-7h4v7h5V9'],
        'screen' => ['M3 3h18v13H3V3Z', 'M1 20h22M9 16v4m6-4v4'],
        'group' => ['M9 7a3 3 0 1 0-6 0 3 3 0 0 0 6 0Zm12 0a3 3 0 1 0-6 0 3 3 0 0 0 6 0Z', 'M1 20v-4a5 5 0 0 1 9-3m13 7v-4a5 5 0 0 0-9-3', 'M15 12a3 3 0 1 0-6 0 3 3 0 0 0 6 0Zm-9 10v-3a6 6 0 0 1 12 0v3H6Z'],
        'rocket' => ['M14 3c3-1 7-1 7-1s0 4-1 7l-9 9-5-5 8-10Z', 'm6 13-4 1 1-5 5-2m3 11-1 4 5-1 2-5M5 18l-3 4', 'M17 5a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z'],
        'target' => ['M20 11a9 9 0 1 1-7-8M17 11a6 6 0 1 1-6-4', 'm12 12 9-9m-5 0h5v5'],
        'eye' => ['M1 12S5 5 12 5s11 7 11 7-4 7-11 7S1 12 1 12Z', 'M15 12a3 3 0 1 0-6 0 3 3 0 0 0 6 0Z'],
        'coins' => ['M14 2c5 0 8 2 8 4s-3 4-8 4-8-2-8-4 3-4 8-4Z', 'M6 6v5c0 2 3 4 8 4s8-2 8-4V6M6 11v5c0 2 3 4 8 4s8-2 8-4v-5M2 10v9c0 2 3 3 6 3'],
        'video' => ['M2 8h16v13H2V8Z', 'm8 11 5 3.5L8 18v-7ZM18 2a6 6 0 0 1 5 5M17 5a3 3 0 0 1 3 3'],
        'chart' => ['M2 15h4v7H2v-7Zm8-6h4v13h-4V9Zm8-5h4v18h-4V4Z', 'm2 9 6-5 5 1 8-4'],
        'diamond' => ['m1 8 5-6h12l5 6-11 14L1 8Zm0 0h22M6 2l6 20 6-20M6 8l6-6 6 6'],
        'cap' => ['m1 8 11-5 11 5-11 5L1 8Zm4 2v7l7 4 7-4v-7m4-2v9'],
        'play' => ['M22 12a10 10 0 1 0-20 0 10 10 0 0 0 20 0Z', 'm9 7 7 5-7 5V7Z'],
        'star' => ['m12 2 3 6 7 1-5 5 1 8-6-4-6 4 1-8-5-5 7-1 3-6Z'],
        'chat' => ['M14 11c0-4-3-7-7-7S0 7 0 11c0 2 1 4 3 5l-1 4 5-2c4 0 7-3 7-7Z', 'M14 5c5 0 9 3 9 7 0 2-1 4-3 5l1 4-5-2h-3'],
        'question' => ['M22 12a10 10 0 1 0-20 0 10 10 0 0 0 20 0Z', 'M8 8a4 4 0 0 1 8 0c0 3-4 3-4 6m0 3v1'],
        'clipboard' => ['M8 4H4v18h16V4h-4M8 2h8v5H8V2Zm0 9h8m-8 4h8m-8 4h5'],
        'crown' => ['m2 6 4 5 6-8 6 8 4-5-3 15H5L2 6Z'],
    ];
@endphp
<svg {{ $attributes->class(['bdc-line-icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @foreach ($paths[$name] ?? $paths['heart'] as $path)<path d="{{ $path }}" />@endforeach
</svg>
