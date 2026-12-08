<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Support\MarketingContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageRedesignTest extends TestCase
{
    use RefreshDatabase;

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
        $this->assertMatchesRegularExpression('/class="bdc-opening-screen".*?class="bdc-banner".*?class="bdc-support-strip".*?<\/div>\s*<\/div>\s*<section id="bdc-intro"/s', $html);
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
        $this->get('/')->assertOk()->assertSee('Your Business. Our Expertise.')
            ->assertSee('One Mission')->assertSee('Fancy Becoming a')->assertSee('Doll?')
            ->assertSee('Step-by-Step Guides')->assertSee('Build Your Confidence')
            ->assertSee('name="age_confirmed"', false)
            ->assertSee('name="terms_accepted"', false)
            ->assertSee('Boss Doll Creators application agreement');
    }
}
