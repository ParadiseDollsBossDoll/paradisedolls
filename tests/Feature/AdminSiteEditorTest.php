<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use App\Support\MarketingContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSiteEditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_our_story_mission_mentions_kayla_and_her_team_guiding_members(): void
    {
        $this->get(route('our-story'))
            ->assertOk()
            ->assertSeeText('With me and my team guiding you')
            ->assertDontSeeText('With me guiding you');
    }

    public function test_admin_can_open_main_site_editor(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.site-editor.edit'))
            ->assertOk()
            ->assertSee('Site Editor')
            ->assertSee('Home')
            ->assertSee('Shared Navbar/Footer');
    }

    public function test_non_admin_cannot_open_main_site_editor(): void
    {
        $model = User::factory()->create(['role' => 'model']);

        $this->actingAs($model)
            ->get(route('admin.site-editor.edit'))
            ->assertForbidden();
    }

    public function test_admin_can_update_home_hero_copy_and_public_home_uses_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $titleField = MarketingContent::fieldId('hero.title');
        $bodyField = MarketingContent::fieldId('hero.body');

        $this->actingAs($admin)
            ->put(route('admin.site-editor.update'), [
                '_page' => 'home',
                'content' => [
                    'home' => [
                        $titleField => 'Kayla can edit this headline',
                        $bodyField => "First editable paragraph.\n\nSecond editable paragraph.",
                    ],
                ],
            ])
            ->assertRedirect(route('admin.site-editor.edit', ['page' => 'home']));

        $settings = SiteSetting::get(MarketingContent::SETTINGS_KEY, []);

        $this->assertSame('Kayla can edit this headline', data_get($settings, 'home.hero.title'));
        $this->assertSame(['First editable paragraph.', 'Second editable paragraph.'], data_get($settings, 'home.hero.body'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kayla can edit this headline')
            ->assertSee('First editable paragraph.');
    }

    public function test_home_hero_keeps_saved_content_and_uses_responsive_image_layout(): void
    {
        SiteSetting::set(MarketingContent::SETTINGS_KEY, [
            'home' => [
                'hero' => [
                    'image' => 'marketing/site-editor/client-home-hero.webp',
                    'title' => 'Client managed headline',
                    'body' => ['Client managed paragraph.'],
                ],
            ],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Client managed headline')
            ->assertSee('Client managed paragraph.')
            ->assertSee('/storage/marketing/site-editor/client-home-hero.webp', false)
            ->assertSee('pd-home-hero', false)
            ->assertSee('pd-home-hero-media', false)
            ->assertSee('pd-home-hero-image', false)
            ->assertSee('pd-home-hero-content', false);
    }

    public function test_explicitly_saved_legacy_hero_is_not_replaced_with_the_intro_photo(): void
    {
        SiteSetting::set(MarketingContent::SETTINGS_KEY, [
            'home' => ['hero' => ['image' => 'images/home/boss-doll-lounge-extended.png']],
        ]);

        $this->get(route('home'))->assertOk()
            ->assertSee('src="'.asset('images/home/boss-doll-lounge-extended.png').'" alt="" class="pd-home-hero-image"', false)
            ->assertDontSee('bdc-original-hero', false)
            ->assertDontSee('media="(max-width: 767px)"', false);
    }

    public function test_home_hero_hides_the_site_editor_title_placeholder(): void
    {
        SiteSetting::set(MarketingContent::SETTINGS_KEY, [
            'home' => [
                'hero' => [
                    'title' => '.',
                    'body' => ['Client managed paragraph.'],
                ],
            ],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Build Your Online Business')
            ->assertDontSee('>.<', false)
            ->assertSee('Client managed paragraph.');
    }

    public function test_public_footer_has_social_media_links(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://www.tiktok.com/@paradisedollsstreaming', false)
            ->assertSee('https://snapchat.com/t/XDWG3Kkz', false)
            ->assertSee('https://www.instagram.com/barbiebossdoll/', false)
            ->assertSee('https://api.whatsapp.com/send?phone=447346924436', false)
            ->assertSee('https://t.me/paradisedolls26', false)
            ->assertSee('https://www.facebook.com/share/19BBXuqjvS/?mibextid=wwXIfr', false)
            ->assertSee('Open TikTok')
            ->assertSee('Open Snapchat')
            ->assertSee('Open Instagram')
            ->assertSee('Open WhatsApp')
            ->assertSee('Open Telegram')
            ->assertSee('Open Facebook');
    }

    public function test_admin_can_upload_marketing_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $imageField = MarketingContent::fieldId('hero.image');

        $this->actingAs($admin)
            ->put(route('admin.site-editor.update'), [
                '_page' => 'home',
                'content' => [
                    'home' => [
                        $imageField => '',
                    ],
                ],
                'image_files' => [
                    'home' => [
                        $imageField => $this->fakePng('hero.png'),
                    ],
                ],
            ])
            ->assertRedirect(route('admin.site-editor.edit', ['page' => 'home']));

        $path = data_get(SiteSetting::get(MarketingContent::SETTINGS_KEY, []), 'home.hero.image');

        $this->assertIsString($path);
        $this->assertStringStartsWith('marketing/site-editor/', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_invalid_link_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $urlField = MarketingContent::fieldId('hero.primary_url');

        $this->actingAs($admin)
            ->from(route('admin.site-editor.edit', ['page' => 'home']))
            ->put(route('admin.site-editor.update'), [
                '_page' => 'home',
                'content' => [
                    'home' => [
                        $urlField => 'javascript:alert(1)',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.site-editor.edit', ['page' => 'home']))
            ->assertSessionHasErrors([
                "content.home.{$urlField}",
            ]);
    }

    public function test_invalid_image_upload_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $imageField = MarketingContent::fieldId('hero.image');

        $this->actingAs($admin)
            ->from(route('admin.site-editor.edit', ['page' => 'home']))
            ->put(route('admin.site-editor.update'), [
                '_page' => 'home',
                'content' => [
                    'home' => [
                        $imageField => '',
                    ],
                ],
                'image_files' => [
                    'home' => [
                        $imageField => UploadedFile::fake()->createWithContent('bad.txt', 'not an image'),
                    ],
                ],
            ])
            ->assertRedirect(route('admin.site-editor.edit', ['page' => 'home']))
            ->assertSessionHasErrors([
                "image_files.home.{$imageField}",
            ]);
    }

    public function test_review_editor_offers_additional_upload_rows(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.site-editor.edit', ['page' => 'success_stories']))
            ->assertOk()->assertSee('Add Review')->assertSee('addedReviews', false)
            ->assertSee('Drop review photos here')->assertSee('Choose photos')
            ->assertSee('multiple accept=".jpg,.jpeg,.png,.webp"', false);

        $this->get(route('admin.site-editor.edit', ['page' => 'home']))
            ->assertOk()->assertDontSee('Add Review')->assertDontSee('Choose photos');
    }

    public function test_admin_can_publish_five_review_photos_in_one_save(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $reviews = MarketingContent::items('success_stories.review_photos');
        $existing = $reviews;
        $files = [];
        for ($number = 1; $number <= 5; $number++) {
            $index = count($reviews);
            $reviews[] = ['image' => '', 'title' => "New review {$number}"];
            $files[$index] = ['image' => $this->fakePng("review-{$number}.png")];
        }
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['home' => ['hero' => ['title' => 'Keep homepage']]]);
        $this->actingAs($admin)->put(route('admin.site-editor.update'), [
            '_page' => 'success_stories',
            'content' => ['success_stories' => [
                'hero__title' => 'Keep review headline',
                'review_photos' => $reviews,
            ]],
            'card_image_files' => ['success_stories' => ['review_photos' => $files]],
        ])->assertSessionHasNoErrors()->assertRedirect();

        $saved = MarketingContent::items('success_stories.review_photos');
        $this->assertCount(count($existing) + 5, $saved);
        $this->assertSame($existing, array_slice($saved, 0, count($existing)));
        $this->assertSame('Keep homepage', MarketingContent::text('home.hero.title'));
        $this->assertSame('Keep review headline', MarketingContent::text('success_stories.hero.title'));
        foreach (array_slice($saved, count($existing)) as $photo) {
            Storage::disk('public')->assertExists($photo['image']);
            foreach (['home', 'success-stories'] as $route) {
                $this->get(route($route))->assertOk()->assertSee($photo['image'], false)->assertSee($photo['title']);
            }
        }
    }

    public function test_invalid_batch_keeps_all_draft_titles_and_does_not_publish(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $reviews = MarketingContent::items('success_stories.review_photos');
        $original = $reviews;
        for ($number = 1; $number <= 5; $number++) {
            $reviews[] = ['image' => '', 'title' => "Draft review {$number}"];
        }
        $last = count($reviews) - 1;
        $editor = route('admin.site-editor.edit', ['page' => 'success_stories']);
        $this->actingAs($admin)->from($editor)->put(route('admin.site-editor.update'), [
            '_page' => 'success_stories',
            'content' => ['success_stories' => ['review_photos' => $reviews]],
            'card_image_files' => ['success_stories' => ['review_photos' => [
                $last => ['image' => UploadedFile::fake()->createWithContent('invalid.txt', 'not an image')],
            ]]],
        ])->assertRedirect($editor)->assertSessionHasErrors("card_image_files.success_stories.review_photos.{$last}.image");
        $this->assertSame($original, MarketingContent::items('success_stories.review_photos'));
        $this->get($editor)->assertOk()->assertSee('Draft review 5')->assertSee('Card 14');
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    private function fakePng(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII=')
        );
    }
}
