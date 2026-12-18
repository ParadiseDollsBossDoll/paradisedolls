<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use App\Support\MarketingContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Retains the legacy test path while checking its replacement and saved-data preservation.
class DollAfterDarkEditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_replaces_the_retired_page_with_academy(): void
    {
        $this->assertArrayNotHasKey('doll_after_dark', MarketingContent::pages());
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.site-editor.edit', ['page' => 'academy']))
            ->assertOk()->assertSee('name="content[academy][introduction]"', false)
            ->assertSee('name="image_files[academy][hero__image]"', false)
            ->assertDontSee('Doll After Dark');
        $this->get(route('doll-after-dark'))->assertRedirect(route('academy.preview'));
    }

    public function test_saved_academy_content_and_image_render_without_overwriting_home_or_legacy_data(): void
    {
        Storage::fake('public');
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['home' => ['hero' => ['title' => 'Keep home']], 'doll_after_dark' => ['hero' => ['title' => 'Retained archive']]]);
        $input = [];
        foreach (MarketingContent::pages()['academy']['fields'] as $field) {
            $input[MarketingContent::fieldId($field['key'])] = $field['default'];
        }
        $input['introduction'] = 'Updated Academy introduction';
        $input['why__body'] = 'Updated Academy mission';
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->put(route('admin.site-editor.update'), [
                '_page' => 'academy', 'content' => ['academy' => $input],
                'image_files' => ['academy' => ['hero__image' => UploadedFile::fake()->createWithContent('hero.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aD1sAAAAASUVORK5CYII='))]],
            ])->assertSessionHasNoErrors()->assertRedirect(route('admin.site-editor.edit', ['page' => 'academy']));
        $settings = SiteSetting::get(MarketingContent::SETTINGS_KEY, []);
        $this->assertSame('Keep home', data_get($settings, 'home.hero.title'));
        $this->assertSame('Retained archive', data_get($settings, 'doll_after_dark.hero.title'));
        $image = data_get($settings, 'academy.hero.image');
        Storage::disk('public')->assertExists($image);
        $this->get('/academy')->assertOk()->assertSee('Updated Academy introduction')->assertSee('Updated Academy mission')->assertSee('/storage/'.$image, false)->assertDontSee('Retained archive');
    }

    public function test_non_admin_cannot_edit_and_saved_content_is_escaped(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'model']))
            ->put(route('admin.site-editor.update'), ['_page' => 'academy'])->assertForbidden();
        SiteSetting::set(MarketingContent::SETTINGS_KEY, ['academy' => ['introduction' => '<script>alert(1)</script>', 'why' => ['body' => '<img src=x onerror=alert(1)>']]]);
        $this->get('/academy')->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
    }
}
