<?php

namespace Tests\Feature;

use App\Mail\AdminActivityAlertMail;
use App\Models\AcademySubmission;
use App\Models\User;
use App\Services\AdminActivityNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AcademySubmissionTest extends TestCase
{
    use RefreshDatabase;

    private function registration(): array
    {
        return ['registration' => ['name' => 'Example Creator', 'creator_username' => 'example_creator', 'email' => 'creator@example.test', 'whatsapp' => '+441234567890', 'privacy_accepted' => '1']];
    }

    public function test_referral_actions_use_the_exact_supplied_url_and_old_page_redirects(): void
    {
        $response = $this->get('/academy')->assertOk();
        $response->assertSee('Boss Doll Creators Presents Boss Doll Academy.')
            ->assertDontSee('Doll After Dark')->assertDontSee('LoyalFans');
        $url = 'https://www.loyalfans.com/register?ref=bqf3Siz7MKEhd4-2BbEC9esuxRP02DZjI6nsyjPWeleng';
        $this->assertSame(2, substr_count($response->getContent(), 'href="'.$url.'"'));
        $this->assertSame(2, substr_count($response->getContent(), 'data-academy-referral'));
        $this->get('/doll-after-dark')->assertRedirect(route('academy.preview'));
    }

    public function test_registration_is_saved_pending_and_notifies_the_confirmed_business_inbox(): void
    {
        Mail::fake();
        config(['paradise.onboarding_email' => 'legacy@example.test']);
        $admin = User::factory()->create(['role' => 'admin']);
        $users = User::count();
        $this->post('/academy/register', $this->registration())
            ->assertRedirect(route('academy.preview').'#academy-register')
            ->assertSessionHas('academy_registration_sent');
        $submission = AcademySubmission::firstOrFail();
        $this->assertSame('registration', $submission->type);
        $this->assertSame('pending', $submission->status);
        $this->assertSame('example_creator', $submission->creator_username);
        $this->assertNotNull($submission->privacy_accepted_at);
        $this->assertSame($users, User::count());
        $this->assertDatabaseCount('course_enrollments', 0);
        $this->assertDatabaseCount('model_applications', 0);
        Mail::assertQueued(AdminActivityAlertMail::class, fn ($mail) => $mail->hasTo('admin@bossdollcreators.com'));
        $this->assertSame(1, $admin->notifications()->count());
    }

    public function test_independent_validation_has_its_own_bag_and_rejects_spam(): void
    {
        Mail::fake();
        $this->from('/academy')->post('/academy/register', ['registration' => ['name' => 'Example']])
            ->assertSessionHasErrors(['registration.email', 'registration.creator_username', 'registration.privacy_accepted'], null, 'academyRegistration');
        $payload = $this->registration();
        $payload['website'] = 'spam';
        $this->from('/academy')->post('/academy/register', $payload)->assertSessionHasErrors(['website'], null, 'academyRegistration');
        $this->assertDatabaseCount('academy_submissions', 0);
        Mail::assertNothingQueued();
    }

    public function test_enquiry_is_distinct_from_registration_and_cannot_set_its_status(): void
    {
        Mail::fake();
        $this->post('/academy/contact', ['enquiry' => ['name' => 'Example Brand', 'email' => 'brand@example.test', 'message' => 'We would like to discuss a campaign.', 'privacy_accepted' => '1', 'status' => 'verified'], 'status' => 'verified'])
            ->assertRedirect(route('academy.preview').'#academy-contact')
            ->assertSessionHas('academy_enquiry_sent');
        $submission = AcademySubmission::firstOrFail();
        $this->assertSame('enquiry', $submission->type);
        $this->assertSame('pending', $submission->status);
        $this->assertNull($submission->creator_username);
        Mail::assertQueued(AdminActivityAlertMail::class, fn ($mail) => $mail->hasTo('admin@bossdollcreators.com'));
    }

    public function test_only_admins_can_review_and_verification_requires_a_recorded_check(): void
    {
        Mail::fake();
        $this->post('/academy/register', $this->registration())->assertSessionHasNoErrors();
        $submission = AcademySubmission::firstOrFail();
        $url = '/admin/academy-submissions/'.$submission->id;
        $this->get('/admin/academy-submissions')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => 'model']))->patch($url, ['status' => 'verified', 'review_notes' => 'Checked'])->assertForbidden();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/academy-submissions')->assertOk()->assertSee('example_creator');
        $this->patch($url, ['status' => 'verified'])->assertSessionHasErrors('review_notes');
        $this->patch($url, ['status' => 'verified', 'review_notes' => 'Matched username to the completed referral registration.'])->assertRedirect();
        $submission->refresh();
        $this->assertSame('verified', $submission->status);
        $this->assertSame($admin->id, $submission->reviewed_by);
        $this->assertNotNull($submission->reviewed_at);
        $this->assertDatabaseCount('course_enrollments', 0);
    }

    public function test_private_preview_also_blocks_public_submissions_in_production(): void
    {
        config(['academy.published' => false]);
        Mail::fake();
        $this->app->detectEnvironment(fn () => 'production');
        $payload = [...$this->registration(), '_token' => 'academy-test-token'];
        $this->withSession(['_token' => 'academy-test-token'])->post('/academy/register', $payload)->assertNotFound();
        $this->post('/academy/contact', ['_token' => 'academy-test-token'])->assertNotFound();
        $this->assertDatabaseCount('academy_submissions', 0);
        Mail::assertNothingQueued();
    }

    public function test_invalid_staff_review_keeps_input_only_on_its_own_record(): void
    {
        Mail::fake();
        $this->post('/academy/register', $this->registration());
        $first = AcademySubmission::firstOrFail();
        $this->post('/academy/register', $this->registration());
        $second = AcademySubmission::latest('id')->firstOrFail();
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $notes = str_repeat('Evidence ', 260);
        $this->from('/admin/academy-submissions')->patch('/admin/academy-submissions/'.$first->id, [
            'submission_id' => (string) $first->id, 'status' => 'verified', 'review_notes' => $notes,
        ])->assertSessionHasErrors('review_notes');
        $html = $this->get('/admin/academy-submissions')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/id="submission-status-'.$first->id.'"[^>]*>\s*<option value="pending"[^>]*>Pending<\/option>\s*<option value="verified"\s+selected/s', $html);
        $this->assertStringContainsString(trim($notes), $html);
        $this->assertMatchesRegularExpression('/id="submission-status-'.$second->id.'"[^>]*>\s*<option value="pending"\s+selected/s', $html);
    }

    public function test_submission_throttling_and_provider_failure_do_not_lose_the_inbox_record(): void
    {
        Mail::fake();
        $this->mock(AdminActivityNotifier::class, function ($mock): void {
            $mock->shouldReceive('notify')->times(5)->andThrow(new \RuntimeException('Simulated notification outage'));
        });
        for ($i = 0; $i < 5; $i++) {
            $this->post('/academy/register', $this->registration())->assertRedirect();
        }
        $this->post('/academy/register', $this->registration())->assertTooManyRequests();
        $this->assertDatabaseCount('academy_submissions', 5);
        $this->assertDatabaseCount('course_enrollments', 0);
    }
}
