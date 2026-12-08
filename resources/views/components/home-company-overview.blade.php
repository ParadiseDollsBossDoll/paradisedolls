<section id="company-overview" class="bdc-overview">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="bdc-overview-intro">
            <div data-home-motion="glide">
                <p class="bdc-eyebrow">{{ marketing_content('home.overview.eyebrow') }}</p>
                <x-home-heading :title="marketing_content('home.overview.title')" />
                <p>{{ marketing_content('home.overview.body') }}</p>
            </div>
            <ul data-home-motion="rise" data-home-order="1">
                @foreach (marketing_items('home.overview.opportunities') as $opportunity)
                    <li><span class="bdc-check" aria-hidden="true">✓</span>{{ $opportunity }}</li>
                @endforeach
            </ul>
        </div>
        <div class="bdc-overview-process">
            <img src="{{ marketing_image('home.intro.image') }}" alt="" loading="lazy" decoding="async">
            <div data-home-motion="rise"><p class="bdc-eyebrow">{{ marketing_content('home.overview.process_eyebrow') }}</p><h3>{{ marketing_content('home.overview.process_title') }}</h3></div>
            <ol>
                @foreach (marketing_items('home.overview.steps') as $step)
                    <li data-home-motion="stack" data-home-order="{{ $loop->iteration }}">
                        <span class="bdc-process-icon"><x-home-icon :name="['clipboard', 'target', 'screen', 'rocket'][$loop->index % 4]" /></span>
                        <h4>{{ $loop->iteration }}. {{ $step['title'] ?? '' }}</h4><p>{{ $step['body'] ?? '' }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
        <div class="bdc-overview-stats">
            <h3>{{ __('Why Boss Doll?') }}</h3>
            @foreach (marketing_items('home.overview.stats') as $stat)
                <div data-home-motion="rise" data-home-order="{{ $loop->index }}"><x-home-icon :name="['crown', 'group', 'screen'][$loop->index % 3]" /><strong>{{ $stat['title'] ?? '' }}</strong><span>{{ $stat['body'] ?? '' }}</span></div>
            @endforeach
        </div>
        <div class="bdc-overview-slogan">
            <div><p>{{ marketing_content('home.overview.slogan_intro') }}</p><h3>{{ marketing_content('home.overview.slogan') }} <span aria-hidden="true">♡</span></h3></div>
            <a class="pd-cta-primary" href="{{ marketing_link('home.hero.primary_url', '#apply') }}">{{ marketing_content('home.hero.primary_label') }} <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>
