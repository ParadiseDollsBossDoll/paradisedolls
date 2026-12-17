<x-layouts.marketing
    :transparentNav="false"
    :title="__('Boss Doll Creators Webcam Model Agency & Online Model Jobs')"
    :description="__('Boss Doll Creators is a luxury webcam model agency for women seeking online model jobs, webcam jobs, remote training, multistreaming support, and private onboarding.')"
    :keywords="['Boss Doll Creators', 'webcam jobs', 'webcam agency', 'model agency', 'online model jobs', 'webcam model agency']"
>
    @php
        $heroImg = marketing_image('home.hero.image');
        $workspaceImg = marketing_image('home.intro.image');
        $heroParagraphs = marketing_paragraphs('home.hero.body');
        $lifestyleCards = marketing_items('home.lifestyle.cards');
        $founderCards = marketing_items('home.founder.cards');
        $systemCards = marketing_items('home.system.cards');
        $groundedCards = marketing_items('home.grounded.cards');
    @endphp

    <div class="bdc-home">
    <div class="bdc-opening-screen">
    <section class="bdc-banner">
        <div class="pd-home-hero-media">
            <picture>
                <img src="{{ $heroImg }}" alt="" @class(['pd-home-hero-image', 'bdc-original-hero' => marketing_content('home.hero.image') === 'images/home/creator-hero.png']) aria-hidden="true">
            </picture>
            <div class="pd-home-hero-overlay" aria-hidden="true"></div>
        </div>

        <div class="pd-home-hero-content mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl text-white">
                @php
                    $heroTitle = trim((string) marketing_content('home.hero.title'));
                @endphp
                @if ($heroTitle !== '' && $heroTitle !== '.' && $heroTitle !== 'Welcome to Boss Doll Creators')
                    <x-home-heading :title="$heroTitle" accent="Starts Here." :level="1" :script="true" :underline="true" class="bdc-banner-title" />
                @else
                    <h1 class="bdc-banner-title">{{ __('Build Your Online Business') }}<br><span>{{ __('with Boss Doll Creators') }} ♡</span></h1>
                @endif
                <p class="bdc-banner-body">
                    @foreach ($heroParagraphs as $paragraph)
                        {{ $paragraph }}@if (! $loop->last)<br><br>@endif
                    @endforeach
                </p>
                <div class="pd-home-hero-actions mt-10 flex flex-wrap gap-3">
                    <a href="{{ marketing_link('home.hero.primary_url', '#apply') }}" class="pd-cta-primary px-9 py-3.5">{{ marketing_content('home.hero.primary_label') }}</a>
                    <a href="{{ marketing_link('home.hero.secondary_url', route('multistreaming')) }}" class="bdc-secondary">{{ marketing_content('home.hero.secondary_label') }}</a>
                </div>
                <div class="mt-4">
                    <x-marketing-contact-link label="Contact Us on WhatsApp" data-business-contact="hero" class="bdc-secondary" />
                </div>
            </div>
        </div>
        <x-home-wave class="bdc-hero-wave" />
    </section>

    <div class="bdc-support-strip" aria-label="{{ __('Creator support') }}">
        <span><x-home-icon name="diamond" />{{ __('Personalised Placement') }}</span>
        <span><x-home-icon name="cap" />{{ __('Full Training') }}</span>
        <span><x-home-icon name="group" />{{ __('Dedicated Support') }}</span>
        <span><x-home-icon name="chart" />{{ __('Multi-Platform Opportunities') }}</span>
    </div>

    </div>

    <x-home-company-overview />

    <section id="bdc-intro" class="bdc-intro bg-white py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-14 px-4 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:px-8">
            <div>
                <p data-home-motion="rise" class="mb-4 text-[0.7rem] uppercase tracking-[0.3em] text-boss-rose">{{ marketing_content('home.intro.eyebrow') }}</p>
                <x-home-heading :title="marketing_content('home.intro.title')" accent="CREATORS" :underline="true" data-home-motion="glide" data-home-order="1" />
                <p data-home-motion="rise" data-home-order="2" class="mt-6 max-w-2xl text-[0.96rem] leading-relaxed text-boss-dark/62">
                    {{ marketing_content('home.intro.body') }}
                </p>

                <div class="mt-10 grid gap-4 md:grid-cols-2">
                    <div data-home-motion="stack" data-home-order="3" class="border border-boss-pink/60 bg-boss-muted p-6">
                        <h3 class="font-display text-[1.25rem] text-boss-dark">{{ marketing_content('home.intro.agency_title') }}</h3>
                        <ul class="mt-5 space-y-3 text-[0.86rem] text-boss-dark/62">
                            @foreach (marketing_items('home.intro.agency_items') as $item)
                                <li class="flex gap-3"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-boss-rose"></span>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div data-home-motion="stack" data-home-order="4" class="border border-boss-pink/60 bg-boss-muted p-6">
                        <h3 class="font-display text-[1.25rem] text-boss-dark">{{ marketing_content('home.intro.learn_title') }}</h3>
                        <ul class="mt-5 space-y-3 text-[0.86rem] text-boss-dark/62">
                            @foreach (marketing_items('home.intro.learn_items') as $item)
                                <li class="flex gap-3"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-boss-rose"></span>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div data-home-motion="image" data-home-order="1" class="relative">
                <div class="aspect-[4/5] overflow-hidden">
                    <img src="{{ $workspaceImg }}" alt="" class="h-full w-full object-cover">
                </div>
                <div class="absolute -bottom-7 -left-4 bg-boss-pink px-7 py-5 shadow-luxe sm:-left-7">
                    <x-home-icon name="group" />
                    <p class="font-display leading-none text-boss-dark">{{ marketing_content('home.intro.badge_title') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section id="lifestyle" class="bdc-lifestyle bdc-ribbon-section bg-boss-cream py-24">
        <x-home-wave class="bdc-section-wave" />
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-home-motion="glide" class="mb-12 max-w-3xl">
                <p class="bdc-section-eyebrow mb-4 text-[0.7rem] uppercase tracking-[0.3em] text-boss-rose">{{ marketing_content('home.lifestyle.eyebrow') }}</p>
                <x-home-heading :title="marketing_content('home.lifestyle.title')" accent="Next Adventure." :underline="true" />
                @if (marketing_content('home.lifestyle.body') !== '')<p class="bdc-mission-body">{{ marketing_content('home.lifestyle.body') }}</p>@endif
            </div>

            <div class="grid gap-5 lg:grid-cols-3">
                @foreach ($lifestyleCards as $card)
                    <div data-home-motion="stack" data-home-order="{{ $loop->iteration }}" class="group overflow-hidden bg-white shadow-luxe">
                        <div class="aspect-[4/3] overflow-hidden">
                            <img src="{{ \App\Support\MarketingContent::imageUrl($card['image'] ?? '') }}" alt="" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <div class="p-6">
                            <span class="bdc-lifestyle-icon"><x-home-icon :name="['home', 'screen', 'group'][$loop->index % 3]" /></span>
                            <h3 class="font-display text-[1.35rem] text-boss-dark">{{ $card['title'] ?? '' }}</h3>
                            <p class="mt-3 text-[0.86rem] leading-relaxed text-boss-dark/58">{{ $card['body'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="founder" class="bdc-founder bg-boss-dark py-24 text-boss-ivory">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-14 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
            <div data-home-motion="glide" class="bdc-founder-introduction">
                <p class="bdc-section-eyebrow mb-4 text-[0.7rem] uppercase tracking-[0.3em] text-boss-gold">{{ marketing_content('home.founder.eyebrow') }}</p>
                <x-home-heading :title="marketing_content('home.founder.title')" accent="Boss Doll Creators" />
                <p class="mt-6 text-[0.92rem] leading-relaxed text-boss-ivory/55">
                    {{ marketing_content('home.founder.body') }}
                </p>
                <a href="{{ marketing_link('home.founder.link_url', route('our-story')) }}" class="pd-cta-primary mt-8">{{ marketing_content('home.founder.link_label') }} <span aria-hidden="true">→</span></a>
            </div>

            <div class="bdc-founder-cards grid gap-4 md:grid-cols-2">
                @foreach ($founderCards as $item)
                    <div data-home-motion="stack" data-home-order="{{ $loop->iteration }}" class="border border-white/[0.07] bg-boss-panel p-6">
                        <x-home-icon :name="['rocket', 'group', 'target', 'shield'][$loop->index % 4]" />
                        <h3 class="font-display text-[1.15rem] text-boss-gold-light">{{ $item['title'] ?? '' }}</h3>
                        <p class="mt-3 text-[0.84rem] leading-relaxed text-boss-ivory/48">{{ $item['body'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="multistreaming" class="bdc-system bdc-ribbon-section bg-white py-24">
        <x-home-wave class="bdc-section-wave" />
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-12 grid gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:items-end">
                <div data-home-motion="glide">
                    <p class="bdc-section-eyebrow mb-4 text-[0.7rem] uppercase tracking-[0.3em] text-boss-rose">{{ marketing_content('home.system.eyebrow') }}</p>
                    <x-home-heading :title="marketing_content('home.system.title')" accent="the Most of It." :underline="true" />
                </div>
                <p data-home-motion="rise" data-home-order="1" class="text-[0.95rem] leading-relaxed text-boss-dark/60">
                    {{ marketing_content('home.system.body') }}
                </p>
            </div>

            <div class="bdc-system-cards grid gap-4 md:grid-cols-3">
                @foreach ($systemCards as $item)
                    <div data-home-motion="stack" data-home-order="{{ $loop->iteration + 1 }}" class="border border-boss-pink/60 bg-boss-muted p-7">
                        <x-home-icon :name="['eye', 'coins', 'video', 'group', 'chart'][$loop->index % 5]" />
                        <h3 class="mt-4 font-display text-[1.35rem] text-boss-dark">{{ $item['title'] ?? '' }}</h3>
                        <p class="mt-3 text-[0.86rem] leading-relaxed text-boss-dark/58">{{ $item['body'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
            <p data-home-motion="fade" data-home-order="4" class="bdc-package-note">{{ __('Chatter support is available with selected management packages.') }}</p>
        </div>
    </section>

    <section id="academy" class="bdc-blueprint bg-boss-muted py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 px-4 sm:px-6 lg:grid-cols-[1fr_1fr] lg:px-8">
            <div data-home-motion="glide">
                <p class="bdc-section-eyebrow mb-4 text-[0.7rem] uppercase tracking-[0.3em] text-boss-rose">{{ marketing_content('home.blueprint.eyebrow') }}</p>
                <x-home-heading :title="marketing_content('home.blueprint.title')" />
                <span class="bdc-free-label">{{ __('Free Online Course for Creators') }}</span>
                <p class="mt-6 text-[0.95rem] leading-relaxed text-boss-dark/62">
                    {{ marketing_content('home.blueprint.body') }}
                </p>
                <a class="pd-cta-primary px-6 py-3" href="{{ route('login') }}">{{ __('Start the Free Course') }} &rarr;</a>
            </div>

            <div data-home-motion="image" data-home-order="1" class="bdc-course-panel">
                <img src="{{ asset('images/brand/boss-doll-creators-course-laptop.png') }}" alt="{{ __('Boss Doll Creators logo on a course laptop beside a pink mug and notebook') }}" width="1536" height="1024" loading="lazy" decoding="async" class="bdc-course-artwork">
            </div>
            <div class="bdc-course-steps">
                <div class="bdc-course-benefits">
                    @foreach (marketing_items('home.blueprint.benefits') as $step)
                        <div data-home-motion="rise" data-home-order="{{ $loop->index + 2 }}" class="flex gap-4 border p-4">
                            <x-home-icon :name="['screen', 'cap', 'play', 'star'][$loop->index % 4]" />
                            <div><h3>{{ $step['title'] ?? '' }}</h3><p>{{ $step['body'] ?? '' }}</p></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="values" class="bdc-values bdc-ribbon-section bg-boss-pink py-20">
        <x-home-wave class="bdc-section-wave" />
        <div class="mx-auto max-w-5xl px-4 text-center">
            <p data-home-motion="rise" class="bdc-section-eyebrow mb-4 text-[0.7rem] uppercase tracking-[0.3em] text-boss-gold">{{ marketing_content('home.grounded.eyebrow') }}</p>
            <x-home-heading :title="marketing_content('home.grounded.title')" accent="Be Yourself." data-home-motion="rise" data-home-order="1" />
            <div class="mt-10 grid gap-4 md:grid-cols-3">
                @foreach ($groundedCards as $item)
                    <div data-home-motion="stack" data-home-order="{{ $loop->iteration + 1 }}" class="bg-white p-6 text-left shadow-luxe">
                        <x-home-icon :name="['shield', 'chat', 'diamond', 'question', 'heart', 'group'][$loop->index % 6]" />
                        <h3 class="font-display text-[1.2rem] text-boss-dark">{{ $item['title'] ?? '' }}</h3>
                        <p class="mt-3 text-[0.84rem] leading-relaxed text-boss-dark/58">{{ $item['body'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if (collect(marketing_items('success_stories.review_photos'))->contains(fn ($photo) => !empty($photo['image'])))
    <section id="reviews" class="bdc-reviews bg-[#f3f3f5] py-24">
        <x-home-wave class="bdc-reviews-wave-top" />
        <x-home-wave class="bdc-reviews-wave-bottom" />
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="bdc-review-heading flex flex-col justify-between gap-5 md:flex-row md:items-end">
                <div data-home-motion="glide" class="max-w-3xl">
                    <p class="bdc-review-eyebrow">{{ __('Success Stories') }}</p>
                    <h2 class="font-display leading-tight text-boss-dark">{{ marketing_content('home.testimonials.title') }}</h2>
                </div>
                <a data-home-motion="rise" data-home-order="1" href="{{ route('success-stories') }}" class="pd-cta-primary">{{ marketing_content('home.testimonials.link_label') }} <span aria-hidden="true">→</span></a>
            </div>

            <div data-home-motion="rise" data-home-order="2">
                <x-review-photo-gallery :scrolling="true" :compact="true" />
            </div>
        </div>
    </section>
    @endif

    @include('partials.mentorship-application')
    </div>
</x-layouts.marketing>
