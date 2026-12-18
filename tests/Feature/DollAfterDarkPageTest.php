<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DollAfterDarkPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_page_redirects_to_academy_with_shared_navigation_and_full_application(): void
    {
        $this->get('/doll-after-dark')->assertRedirect(route('academy.preview'));
        $this->get('/academy')->assertOk()
            ->assertSee('data-pd-marketing-navbar', false)
            ->assertSee('BOSS DOLL ACADEMY')
            ->assertDontSee('Doll After Dark')
            ->assertSee('action="'.route('apply.store').'"', false)
            ->assertSee('Apply for Mentorship')
            ->assertSee('action="'.route('academy.register').'"', false)
            ->assertSee('action="'.route('academy.contact').'"', false)
            ->assertDontSee('JOIN THE COURSE WAITLIST')
            ->assertDontSee('Show layout notes')
            ->assertDontSee('PRIVATE PAGE CONCEPT');
    }
}
