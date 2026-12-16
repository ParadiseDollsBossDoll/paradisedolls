<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Support\MarketingContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketingContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_contact_is_available_in_hero_desktop_mobile_and_footer(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        foreach (['hero', 'desktop', 'mobile', 'footer'] as $placement) {
            $this->assertMatchesRegularExpression('/<a\s+[^>]*href="https:\/\/wa\.me\/447346924436\?s=p"[^>]*data-business-contact="'.$placement.'"[^>]*>/s', $html);
        }
        $this->assertStringContainsString('Contact Us on WhatsApp', $html);
        $this->assertStringContainsString('action="'.route('apply.store').'"', $html);
    }

    public function test_saved_whatsapp_setting_is_shared_by_every_contact_action(): void
    {
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['shared' => ['footer' => ['whatsapp_url' => 'https://wa.me/441234567890']]]);
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertSame(5, substr_count($html, 'href="https://wa.me/441234567890"'));
        $this->assertStringNotContainsString('href="https://wa.me/447346924436?s=p"', $html);
    }

    public function test_invalid_saved_contact_url_uses_safe_confirmed_fallback(): void
    {
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['shared' => ['footer' => ['whatsapp_url' => 'javascript:alert(1)']]]);
        $this->assertSame('https://wa.me/447346924436?s=p', marketing_contact_url());
        $this->get('/')->assertOk()->assertDontSee('javascript:alert(1)', false);
    }
}
