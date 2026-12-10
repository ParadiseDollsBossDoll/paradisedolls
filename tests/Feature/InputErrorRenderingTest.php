<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class InputErrorRenderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_nested_upload_errors_render_as_escaped_text(): void
    {
        $html = Blade::render('<x-input-error :messages="$messages" />', [
            'messages' => [
                'photos.0' => ['First photo is invalid.'],
                'photos.1' => ['<script>alert(1)</script>'],
            ],
        ]);

        $this->assertStringContainsString('First photo is invalid.', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertSame(2, substr_count($html, '<li>'));
    }

    public function test_flat_and_empty_errors_keep_existing_behavior(): void
    {
        $html = Blade::render('<x-input-error :messages="$messages" />', ['messages' => ['Required.']]);
        $this->assertStringContainsString('<li>Required.</li>', $html);
        $empty = Blade::render('<x-input-error :messages="$messages" />', ['messages' => []]);
        $this->assertStringNotContainsString('<ul', $empty);
    }

    public function test_invalid_application_photo_returns_validation_feedback_not_a_server_error(): void
    {
        $this->from(route('home'))->post(route('apply.store'), [
            'name' => 'Validation Test',
            'email' => 'validation@example.test',
            'experience_level' => 'beginner',
            'age_confirmed' => '1',
            'terms_accepted' => '1',
            'photos' => [UploadedFile::fake()->create('invalid.txt', 1, 'text/plain')],
        ])->assertRedirect(route('home'))->assertSessionHasErrors('photos.0');

        $message = session('errors')->first('photos.0');
        $this->get(route('home'))->assertOk()->assertSee($message);
        $this->assertDatabaseCount('model_applications', 0);
    }
}
