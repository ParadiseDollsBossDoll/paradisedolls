@props(['scrolling' => false])
@php($photos = collect(marketing_items('success_stories.review_photos'))->filter(fn ($photo) => !empty($photo['image'])))
<div @class(['pd-review-marquee' => $scrolling]) @if($scrolling) x-data="{ paused: false }" :class="{ 'is-paused': paused }" @endif>
    @if($scrolling)
        <div class="pd-review-controls">
            <button type="button" data-review-pause aria-controls="review-carousel-track" aria-pressed="false" :aria-pressed="paused.toString()" @click="paused = !paused">
                <span x-show="!paused">{{ __('Pause reviews') }}</span>
                <span x-show="paused" x-cloak>{{ __('Resume reviews') }}</span>
            </button>
        </div>
    @endif
    <div @class(['pd-review-viewport' => $scrolling])>
    <div @class(['pd-review-gallery' => !$scrolling, 'pd-review-moving-track' => $scrolling]) @if($scrolling) id="review-carousel-track" @endif>
    @foreach (range(1, $scrolling ? 2 : 1) as $copy)
    <div @class(['pd-review-group' => $scrolling, 'contents' => !$scrolling]) @if($copy > 1) aria-hidden="true" inert @endif>
    @foreach ($photos as $photo)
        <a href="{{ \App\Support\MarketingContent::imageUrl($photo['image']) }}" target="_blank" rel="noopener" class="pd-review-photo" aria-label="{{ __('Open full-size review: :name', ['name' => $photo['title'] ?? '']) }}">
            <img src="{{ \App\Support\MarketingContent::imageUrl($photo['image']) }}" alt="{{ __('Review from :name', ['name' => $photo['title'] ?? '']) }}" loading="lazy" decoding="async">
        </a>
    @endforeach
    </div>
    @endforeach
    </div>
    </div>
</div>
