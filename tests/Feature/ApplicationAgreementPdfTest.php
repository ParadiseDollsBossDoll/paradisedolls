<?php

namespace Tests\Feature;

use App\Models\ModelApplication;
use App\Models\ModelProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationAgreementPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_an_accepted_application_agreement_as_a_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $application = ModelApplication::create([
            'name' => 'Contract Model',
            'email' => 'contract@example.com',
            'experience_level' => 'beginner',
            'age_confirmed' => true,
            'terms_accepted_at' => now(),
            'terms_version' => ModelApplication::TERMS_VERSION,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.applications.agreement.download', $application))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertDownload('boss-doll-creators-application-agreement-'.$application->id.'-contract-model.pdf');
    }

    public function test_an_application_submission_stores_the_agreement_snapshot_that_was_accepted(): void
    {
        $this->post(route('apply.store'), [
            'name' => 'Snapshot Model',
            'email' => 'snapshot@example.com',
            'phone_country' => 'PH',
            'phone_number' => '912 345 6789',
            'experience_level' => 'beginner',
            'age_confirmed' => '1',
            'terms_accepted' => '1',
        ])->assertRedirect(route('home').'#apply');

        $application = ModelApplication::firstOrFail();

        $this->assertIsString($application->terms_snapshot);
        $this->assertStringContainsString('Boss Doll Creators application agreement', $application->terms_snapshot);
        $this->assertStringContainsString('Electronic Acceptance', $application->terms_snapshot);
    }

    public function test_admin_cannot_download_an_agreement_that_was_not_accepted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $application = ModelApplication::create([
            'name' => 'Unaccepted Model',
            'email' => 'unaccepted@example.com',
            'experience_level' => 'beginner',
            'age_confirmed' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.applications.agreement.download', $application))
            ->assertNotFound();
    }

    public function test_agreement_version_is_displayed_as_a_readable_date(): void
    {
        $application = new ModelApplication([
            'terms_version' => '2026-07-03',
        ]);

        $this->assertSame('3 July 2026', $application->termsVersionLabel());
    }

    public function test_agreement_uses_the_models_legal_name_when_available(): void
    {
        $application = ModelApplication::create([
            'name' => 'Application Name',
            'email' => 'legal-name@example.com',
            'experience_level' => 'beginner',
            'age_confirmed' => true,
        ]);
        $member = User::factory()->create(['role' => 'model']);

        ModelProfile::create([
            'user_id' => $member->id,
            'model_application_id' => $application->id,
            'legal_name' => 'Legal Full Name',
        ]);

        $this->assertSame('Legal Full Name', $application->agreementApplicantName());
    }

    public function test_admin_model_and_onboarding_profiles_link_to_an_accepted_agreement(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $application = ModelApplication::create([
            'name' => 'Profile Contract Model',
            'email' => 'profile-contract@example.com',
            'experience_level' => 'beginner',
            'age_confirmed' => true,
            'terms_accepted_at' => now(),
            'terms_version' => ModelApplication::TERMS_VERSION,
        ]);
        $member = User::factory()->create([
            'name' => $application->name,
            'email' => $application->email,
            'role' => 'model',
        ]);
        $profile = ModelProfile::create([
            'user_id' => $member->id,
            'model_application_id' => $application->id,
        ]);
        $agreementUrl = route('admin.applications.agreement.download', $application);

        $this->actingAs($admin)
            ->get(route('admin.onboarding.show', $profile))
            ->assertOk()
            ->assertSee($agreementUrl, false);

        $this->actingAs($admin)
            ->get(route('admin.models.progress', ['member' => $member->id]))
            ->assertOk()
            ->assertSee($agreementUrl, false);
    }
}
