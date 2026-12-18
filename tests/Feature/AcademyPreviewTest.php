<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademyPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_preview_has_ordered_sections_and_referral_registration(): void
    {
        config(['academy.published' => false]);
        $response = $this->get('/academy');
        $response->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $response->assertDontSee('Academy preview · Final logo and replacement photos');
        $html = $response->getContent();
        $position = -1;
        foreach (['BOSS DOLL ACADEMY', 'How the Academy Works', 'Why Boss Doll Academy', 'The Art of Being Spoiled.', 'Real Knowledge. Real Experience.', 'Discover Your Possibilities', 'Free Means Free.', 'id="academy-register"', 'Choose Your Own Path, Doll.', 'id="apply"'] as $section) {
            $next = strpos($html, $section);
            $this->assertNotFalse($next, $section);
            $this->assertGreaterThan($position, $next, $section);
            $position = $next;
        }
        $response->assertSee('data-academy-referral', false)
            ->assertSee('action="'.route('academy.register').'"', false)
            ->assertSee('Team confirmation is required before training access is granted.')
            ->assertDontSee('LoyalFans');
        $this->assertSame(2, substr_count($html, 'data-academy-referral'));
        $this->assertSame(1, substr_count($html, 'data-application-form'));
        foreach (['name', 'email', 'experience_level', 'photos[]', 'age_confirmed', 'terms_accepted'] as $field) {
            $response->assertSee('name="'.$field.'"', false);
        }
        $response->assertSee('action="'.route('apply.store').'"', false);
    }

    public function test_production_preview_is_private_even_for_ordinary_members(): void
    {
        config(['academy.published' => false]);
        $this->app->detectEnvironment(fn () => 'production');
        $this->get('/academy')->assertNotFound();
        $this->actingAs(User::factory()->create(['role' => 'model']))->get('/academy')->assertNotFound();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/academy')->assertOk();
    }

    public function test_default_publication_exposes_academy_navigation_without_retired_branding(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        $this->assertTrue(config('academy.published'));
        $response = $this->get('/academy')->assertOk()->assertSee('Boss Doll Creators Presents Boss Doll Academy.')->assertDontSee('Doll After Dark');
        $this->assertFalse($response->headers->has('X-Robots-Tag'));
        $this->get('/')->assertOk()->assertSee('href="'.route('academy.preview').'"', false)->assertDontSee('Doll After Dark');
    }

    public function test_homepage_keeps_its_form_and_does_not_advertise_private_preview_in_production(): void
    {
        config(['academy.published' => false]);
        $this->app->detectEnvironment(fn () => 'production');
        $response = $this->get('/')->assertOk();
        $response->assertSee('data-application-form', false)->assertDontSee('href="'.route('academy.preview').'"', false)->assertDontSee('Doll After Dark');
        $this->assertSame(1, substr_count($response->getContent(), 'data-application-form'));
    }
}
