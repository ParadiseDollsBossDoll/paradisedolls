<x-layouts.marketing :transparentNav="false" title="Boss Doll Academy — Private Preview" description="Free online creator training with Boss Doll Academy.">
    <div class="bdc-academy">
        <aside class="academy-preview-note" aria-label="Preview status">Private preview · Referral registration is not yet available. Existing photos are interim.</aside>
        <section class="academy-hero">
            <img class="academy-hero-photo" src="{{ marketing_image('home.hero.image') }}" alt="" fetchpriority="high">
            <div class="academy-wrap academy-hero-copy">
                <p class="academy-eyebrow">FREE ONLINE CREATOR TRAINING</p>
                <h1>BOSS DOLL ACADEMY</h1>
                <p class="academy-script">Step into your Boss Doll era. ♡</p>
                <h2>Stop paying to learn how to earn.</h2>
                <p>Free online creator training. Discover feet content, Goddess and Femdom branding, faceless creation and AI.</p>
                <strong class="academy-fees">£0 COURSE FEES</strong>
                <a class="pd-cta-primary" href="#academy-pathways">Start Your Free Course →</a>
            </div>
            <x-home-wave class="academy-wave" />
        </section>

        <section class="academy-section academy-light">
            <div class="academy-wrap">
                <header class="academy-heading">
                    <p class="academy-eyebrow">THE BOSS DOLL ACADEMY</p>
                    <h2>How the Academy Works</h2>
                    <p>A simple, flexible learning path to give you the knowledge, tools and confidence to create and earn online.</p>
                </header>
                <div class="academy-grid academy-three">
                    @foreach ([
                        ['cap', 'Choose Your Pathway', 'Independent Creator for self-paced training, or Boss Doll Creators Mentorship for support from our team.'],
                        ['screen', 'Access Your Free Training', 'Unlock step-by-step modules, guides, scripts and proven strategies.'],
                        ['chart', 'Create & Earn', 'Put your skills into action, grow your brand and build real, long-term income.'],
                    ] as [$icon, $title, $body])
                        <article class="academy-step">
                            <x-home-icon :name="$icon" />
                            <p class="academy-eyebrow">0{{ $loop->iteration }}</p>
                            <h3>{{ $title }}</h3><p>{{ $body }}</p>
                        </article>
                    @endforeach
                </div>
                <div class="academy-centered"><a class="pd-cta-primary" href="#academy-pathways">Start Your Free Course →</a></div>
            </div>
        </section>

        <section class="academy-section">
            <div class="academy-wrap academy-split">
                <img class="academy-photo" src="{{ asset('images/home/creator-journey.jpg') }}" alt="Creator working on her online business" loading="lazy">
                <div>
                    <p class="academy-eyebrow">OUR MISSION</p><h2>Why Boss Doll Academy</h2>
                    <p>We created the Academy to give women a real, honest and free way to learn, build confidence and start earning online without the expensive price tags or gatekeeping.</p>
                    <a class="pd-cta-primary" href="#academy-pathways">Start Your Free Course →</a>
                </div>
            </div>
        </section>

        <section class="academy-section academy-dark">
            <div class="academy-wrap academy-split">
                <div>
                    <p class="academy-eyebrow">YOUR LIFE. YOUR WAY.</p>
                    <h2>The Art of Being Spoiled.</h2>
                    <p class="academy-script">Step into your inner Goddess.</p>
                    <article class="academy-inset"><x-home-icon name="crown" /><h3>Your Identity. Your Boundaries.</h3>
                        <p>Explore confident personal branding, creative content and online privacy. Build a creator identity that feels authentically yours.</p>
                    </article>
                </div>
                <img class="academy-photo" src="{{ asset('images/home/creator-lifestyle.png') }}" alt="A flexible creator lifestyle" loading="lazy">
            </div>
        </section>

        <section class="academy-section academy-light">
            <div class="academy-wrap academy-split">
                <img class="academy-photo" src="{{ asset('images/home/creator-community.png') }}" alt="Women supporting each other" loading="lazy">
                <div><p class="academy-eyebrow">BUILT FROM EXPERIENCE</p><h2>Real Knowledge. Real Experience.</h2>
                    <h3>Why We Created the Academy</h3>
                    <p>We created the Academy to give women a real, honest and free way to learn, build confidence and start earning online without the expensive price tags or gatekeeping.</p>
                </div>
            </div>
        </section>

        <section class="academy-section">
            <div class="academy-wrap">
                <header class="academy-heading"><h2>Discover Your Possibilities</h2><p>Choose the skills that suit you and start learning today with our free Boss Doll Academy.</p></header>
                <div class="academy-grid academy-three">
                    @foreach ([
                        ['creator-lifestyle.png', 'Feet, Goddess & Femdom', 'Step into your inner Goddess. Discover feet content, Femdom branding and the art of being spoiled.'],
                        ['creator-studio.png', 'Faceless Content Creation', 'Create and grow your brand without ever showing your face.'],
                        ['creator-hero.png', 'AI & Digital Content Creation', 'Create your very own digital Doll. Discover how to build AI personalities, create digital content and develop your own online twin.'],
                    ] as [$image, $title, $body])
                        <article class="academy-training"><img src="{{ asset('images/home/'.$image) }}" alt="" loading="lazy"><div><h3>{{ $title }}</h3><p>{{ $body }}</p></div></article>
                    @endforeach
                </div>
                <div class="academy-centered"><a class="pd-cta-primary" href="#academy-pathways">Start Your Free Training →</a></div>
            </div>
        </section>

        <section class="academy-section academy-dark">
            <div class="academy-wrap academy-readable">
                <p class="academy-script">So, what’s the catch, Doll?</p><h2>Free Means Free.</h2>
                <p>We believe education should open doors, not empty your bank account. That’s why we’ve created a referral-funded Academy.</p>
                <p>Your earnings remain yours. Our referral commission is paid directly by the platform and is not deducted from your earnings. You receive exactly the same payout percentage as you would if you registered without our referral link.</p>
                <p><strong>No additional commission deductions. No hidden course fees. No expensive training packages.</strong></p>
                <h3>How to unlock your free training</h3>
                <ol class="academy-unlock-steps">
                    <li><strong>Register for free.</strong> Create your account using our designated referral link and complete your verification.</li>
                    <li><strong>Tell us you’re ready.</strong> Return to our website and submit your chosen creator username and contact details.</li>
                    <li><strong>Start your Boss Doll era.</strong> Once our team confirms your registration, we’ll provide access to your free Academy training.</li>
                </ol>
                <div class="academy-actions">
                    <button class="pd-cta-primary" type="button" disabled data-referral-pending aria-describedby="academy-referral-status">Register for Free →</button>
                    <a class="academy-secondary" href="#academy-register">Unlock My Free Training →</a>
                </div>
                <p id="academy-referral-status" class="academy-status">Referral registration will be available when the link is confirmed.</p>
            </div>
        </section>

        <section id="academy-register" class="academy-section academy-light">
            <div class="academy-wrap academy-readable">
                <header class="academy-heading"><h2>Unlock My Free Training</h2><p>Already registered? This short form will let our team match your creator account to your registration.</p></header>
                <p class="academy-status">Form preview only — submissions are not open yet. Team confirmation is required before training access is granted.</p>
                <fieldset disabled class="academy-registration">
                    <legend class="sr-only">Independent creator registration preview</legend>
                    <label for="academy-full-name">Full name *<input id="academy-full-name" type="text" autocomplete="name" class="pd-input-light"></label>
                    <label for="academy-username">Registered creator username *<input id="academy-username" type="text" class="pd-input-light"></label>
                    <label for="academy-email">Email address *<input id="academy-email" type="email" autocomplete="email" class="pd-input-light"></label>
                    <label for="academy-whatsapp">WhatsApp number (optional)<input id="academy-whatsapp" type="tel" autocomplete="tel" class="pd-input-light"></label>
                    <p>Privacy notice: your details will be used to review your registration and contact you about Academy access. No details are collected by this preview.</p>
                    <button class="pd-cta-primary" type="button" disabled>Submit for Verification →</button>
                </fieldset>
            </div>
        </section>

        <section id="academy-pathways" class="academy-section academy-light">
            <div class="academy-wrap">
                <header class="academy-heading"><h2>Choose Your Own Path, Doll.</h2><p class="academy-script">Your Journey. Your Choice.</p></header>
                <div class="academy-grid academy-two">
                    <article class="academy-pathway"><x-home-icon name="cap" /><p class="academy-eyebrow">01</p><h3>Independent Creator</h3><strong>Your brand. Your business. Your rules.</strong>
                        <p>Access our free Academy training, learn at your own pace and build your creator business independently. Stay in control of your content, your decisions and your earnings.</p>
                        <button class="pd-cta-primary" type="button" disabled data-referral-pending aria-describedby="academy-referral-status">Start My Independent Journey →</button>
                    </article>
                    <article class="academy-pathway"><x-home-icon name="crown" /><p class="academy-eyebrow">02</p><h3>Boss Doll Creators Mentorship</h3><strong>You don’t have to do it alone.</strong>
                        <p>Join our mentorship programme and benefit from personalised guidance, ongoing support and industry expertise, with a dedicated team to help you develop your creator business.</p>
                        <a class="pd-cta-primary" href="#apply">Apply for Mentorship →</a>
                    </article>
                </div>
                <div class="academy-centered"><h3>Two different paths. One powerful vision.</h3><p class="academy-script">Your success, on your terms.</p></div>
            </div>
        </section>

        @include('partials.mentorship-application')
        <div class="academy-closing academy-dark"><p class="academy-script">Walk like a Goddess. Think like a Boss.</p></div>
    </div>
</x-layouts.marketing>
