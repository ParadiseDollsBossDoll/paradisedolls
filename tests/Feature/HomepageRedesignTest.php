<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Support\MarketingContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_original_live_photos_and_reference_heading_treatments_are_used(): void
    {
        $this->assertSame('images/home/creator-hero.png', MarketingContent::value('home.hero.image'));
        $this->assertSame('images/home/creator-journey.jpg', MarketingContent::value('home.intro.image'));
        $this->get('/')->assertOk()->assertSee('creator-hero.png')
            ->assertSee('creator-lifestyle.png')->assertSee('creator-studio.png')->assertSee('creator-community.png')
            ->assertSee('bdc-heading-script', false)->assertSee('bdc-heading-brand', false)
            ->assertSee('bdc-section-eyebrow', false);
    }

    public function test_reference_sections_include_the_complete_overview_and_card_sets(): void
    {
        $this->assertCount(5, MarketingContent::items('home.system.cards'));
        $this->assertCount(6, MarketingContent::items('home.grounded.cards'));
        $this->assertCount(4, MarketingContent::items('home.overview.steps'));
        $this->get('/')->assertOk()->assertSee('Multiple Ways to Earn Online')
            ->assertSee('Alternative Content Creation')->assertSee('150+')
            ->assertSee('A Simple, Personalised Journey')->assertSee('Get Seen by More People')
            ->assertSee('Your Boundaries Come First')->assertSee('Start the Free Course');
    }

    public function test_reference_defaults_do_not_replace_saved_cards_or_unescape_headings(): void
    {
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['home' => [
            'system' => ['cards' => [['title' => 'Custom <card>', 'body' => 'Approved custom description']]],
            'grounded' => ['title' => 'Feel <script>alert(1)</script> Be Yourself.'],
        ]]);

        $this->assertCount(1, MarketingContent::items('home.system.cards'));
        $this->get('/')->assertOk()->assertSee('Custom &lt;card&gt;', false)
            ->assertSee('Feel &lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('Get Seen by More People');
    }

    public function test_homepage_has_a_decorative_hero_ribbon_and_current_navigation(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('bdc-hero-wave', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('aria-controls="marketing-mobile-menu"', false)
            ->assertSee('aria-controls="marketing-explore-menu"', false);
    }

    public function test_opening_screen_keeps_support_strip_inside_the_hero_frame(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/class="bdc-opening-screen".*?class="bdc-banner".*?class="bdc-support-strip".*?<\/div>\s*<\/div>\s*<section id="company-overview"/s', $html);
    }

    public function test_placeholder_title_has_readable_heading_and_original_application(): void
    {
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['home' => ['hero' => ['title' => '.']]]);
        $this->get('/')->assertOk()->assertSee('Build Your Online Business')
            ->assertSee('name="terms_accepted"', false)
            ->assertSee('name="photos[]"', false)
            ->assertSee('action="'.route('apply.store').'"', false);
    }

    public function test_saved_copy_is_retained_and_escaped(): void
    {
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['home' => ['hero' => ['title' => 'Custom <title>']]]);
        $this->get('/')->assertOk()->assertSee('Custom &lt;title&gt;', false);
    }

    public function test_saved_hero_photo_keeps_its_own_image_and_default_crop(): void
    {
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['home' => ['hero' => ['image' => 'images/16.jpeg']]]);
        $this->get('/')->assertOk()->assertSee('src="'.asset('images/16.jpeg').'"', false)
            ->assertDontSee('bdc-original-hero', false);
    }

    public function test_saved_secondary_hero_action_is_retained(): void
    {
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['home' => ['hero' => [
            'secondary_label' => 'Discover our story',
            'secondary_url' => '/our-story',
        ]]]);

        $this->get('/')->assertOk()->assertSee('Discover our story')
            ->assertSee('href="/our-story" class="bdc-secondary"', false);
    }

    public function test_approved_reference_copy_renders_without_replacing_agreements_or_reviews(): void
    {
        $reference = require database_path('content/homepage-reference.php');
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['home' => $reference]);
        $this->get('/')->assertOk()->assertSee('FOR NEW &amp; EXPERIENCED', false)
            ->assertSee('Next Adventure.')->assertSee('Fancy Becoming a')->assertSee('Doll?')
            ->assertSee('Step-by-Step Guides')->assertSee('Build Your Confidence')
            ->assertSee('name="age_confirmed"', false)
            ->assertSee('name="terms_accepted"', false)
            ->assertSee('Boss Doll Creators application agreement');
    }
}
