<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoogleDomainIndexingTest extends TestCase
{
    use RefreshDatabase;

    private const PATHS = ['', '/our-story', '/work-from-home', '/work-from-paradise', '/perks', '/multistreaming', '/success-stories', '/doll-after-dark'];

    public function test_sitemap_contains_only_the_new_domain_public_canonical_pages(): void
    {
        $xml = simplexml_load_file(public_path('sitemap.xml'));
        $this->assertNotFalse($xml);
        $urls = [];
        foreach ($xml->url as $entry) {
            $urls[] = (string) $entry->loc;
        }
        $this->assertSame(array_map(fn ($path) => 'https://bossdollcreators.com'.($path ?: '/'), self::PATHS), $urls);
        $this->assertCount(0, $xml->xpath('//*[local-name()="lastmod"]'));
    }

    public function test_robots_advertises_the_new_domain_sitemap_without_blocking_public_pages(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Sitemap: https://bossdollcreators.com/sitemap.xml', $robots);
        $this->assertStringNotContainsString('getrichwithparadisedolls', $robots);
        $this->assertDoesNotMatchRegularExpression('/^Disallow:\s*\/\s*$/m', $robots);
    }

    public function test_every_sitemap_page_is_successful_and_self_canonical_without_noindex(): void
    {
        config(['app.url' => 'https://bossdollcreators.com']);
        foreach (self::PATHS as $path) {
            $response = $this->get('https://bossdollcreators.com'.($path ?: '/'))->assertOk();
            $response->assertSee('rel="canonical" href="https://bossdollcreators.com'.$path.'"', false);
            $this->assertStringNotContainsString('noindex', strtolower((string) $response->headers->get('X-Robots-Tag')));
            $this->assertDoesNotMatchRegularExpression('/<meta\b[^>]*name=["\x27]robots["\x27][^>]*content=["\x27][^"\x27]*noindex/i', $response->getContent());
        }
    }
}
