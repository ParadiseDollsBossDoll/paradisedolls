@props(['scrolling' => false, 'compact' => false])
@php
    $photos = collect(marketing_items('success_stories.review_photos'))->filter(fn ($photo) => !empty($photo['image']));
    $excerpts = $compact ? require database_path('content/review-excerpts.php') : [];
@endphp
<div @class(['pd-review-marquee' => $scrolling, 'pd-review-compact' => $compact])>
    <div @class(['pd-review-viewport' => $scrolling])>
    <div @class(['pd-review-gallery' => !$scrolling, 'pd-review-moving-track' => $scrolling]) @if($scrolling) id="review-carousel-track" @endif>
    @foreach (range(1, $scrolling ? 2 : 1) as $copy)
    <div @class(['pd-review-group' => $scrolling, 'contents' => !$scrolling]) @if($copy > 1) aria-hidden="true" inert @endif>
    @foreach ($photos as $photo)
        @php
            $excerpt = $excerpts[$photo['image']] ?? null;
            $identity = explode(' - ', $photo['title'] ?? '', 2);
        @endphp
        <a href="{{ \App\Support\MarketingContent::imageUrl($photo['image']) }}" target="_blank" rel="noopener" @class(['pd-review-photo', 'pd-review-card' => $compact]) aria-label="{{ __('Open full-size review: :name', ['name' => $photo['title'] ?? '']) }}">
            @if ($compact && $excerpt)
                <x-brand-logo class="pd-review-card-logo" alt="" />
                <span class="pd-review-card-label">{{ __('Our Reviews') }}</span>
                <blockquote><span aria-hidden="true" class="pd-review-quote">“</span><p>{{ $excerpt }}</p></blockquote>
                <span class="pd-review-card-name">{{ $identity[0] }}</span>
                <span class="pd-review-card-role">{{ $identity[1] ?? '' }}</span>
                <span class="pd-review-card-read">{{ __('Read full review') }} <span aria-hidden="true">↗</span></span>
            @else
            <img src="{{ \App\Support\MarketingContent::imageUrl($photo['image']) }}" alt="{{ __('Review from :name', ['name' => $photo['title'] ?? '']) }}" loading="lazy" decoding="async">
            @endif
        </a>
    @endforeach
    </div>
    @endforeach
    </div>
    </div>
</div>
