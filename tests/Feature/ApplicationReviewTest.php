<?php

use Shagalni\Shared\Enums\AiAnalysisStatus;
use Shagalni\Shared\Enums\ApplicationStatus;
use Shagalni\Shared\Models\AiAnalysis;
use Shagalni\Shared\Models\Application;
use Shagalni\Shared\Models\JobCategory;
use Shagalni\Shared\Models\User;

it('renders message templates when an approved owner reviews an active application', function () {
    $owner = approvedOwner();
    $applicant = User::factory()->create();
    $category = JobCategory::create([
        'name' => 'Software',
    ]);
    $job = $owner->company->jobVacancies()->create([
        'job_category_id' => $category->id,
        'title' => 'Backend Developer',
        'description' => 'Build backend services.',
        'requirements' => 'PHP experience.',
        'location' => 'Cairo',
        'employment_type' => 'full_time',
        'work_location_type' => 'on_site',
    ]);
    $application = Application::create([
        'job_vacancy_id' => $job->id,
        'company_id' => $owner->company->id,
        'user_id' => $applicant->id,
        'status' => ApplicationStatus::Pending,
        'job_title' => $job->title,
        'company_name' => $owner->company->name,
        'submitted_at' => now(),
    ]);

    $this->actingAs($owner)
        ->get(route('applications.show', $application))
        ->assertOk()
        ->assertSee('data-status="under_review"', false)
        ->assertSee('Your application is currently under review.');
});

it('shows only sequential statuses and rejection for a pending application', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);

    $this->actingAs($owner)
        ->get(route('applications.show', $application))
        ->assertOk()
        ->assertSee('Move to Under Review')
        ->assertSee('Reject')
        ->assertDontSee('Move to Interview')
        ->assertDontSee('Move to Withdrawn');
});

it('shows only message templates that match the currently valid next statuses', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);

    $this->actingAs($owner)
        ->get(route('applications.show', $application))
        ->assertOk()
        ->assertSee('data-status="under_review"', false)
        ->assertSee('data-status="rejected"', false)
        ->assertDontSee('data-status="interview"', false)
        ->assertDontSee('data-status="accepted"', false);
});

it('shows an owner the AI analysis for an application submitted to their company', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);

    AiAnalysis::create([
        'application_id' => $application->id,
        'status' => AiAnalysisStatus::Completed,
        'match_score' => 82,
        'feedback' => 'Strong technical experience and relevant delivery history.',
        'attempts' => 1,
        'analyzed_at' => now(),
    ]);

    $this->actingAs($owner)
        ->get(route('applications.index'))
        ->assertOk()
        ->assertSee('AI match')
        ->assertSee('82% match');

    $this->actingAs($owner)
        ->get(route('applications.show', $application))
        ->assertOk()
        ->assertSee('AI Analysis')
        ->assertSee('Strengths')
        ->assertSee('Areas to improve')
        ->assertSee('82%')
        ->assertSee('Strong technical experience and relevant delivery history.');
});

it('returns only the current analysis status while the owner page polls', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);

    AiAnalysis::create([
        'application_id' => $application->id,
        'status' => AiAnalysisStatus::Processing,
        'attempts' => 1,
    ]);

    $this->actingAs($owner)
        ->getJson(route('applications.ai-analysis', $application))
        ->assertOk()
        ->assertExactJson(['status' => 'processing']);

    $this->actingAs($owner)
        ->get(route('applications.show', $application))
        ->assertOk()
        ->assertSee('Analyzing resume')
        ->assertSee('setInterval')
        ->assertSee('3000')
        ->assertSee('animate-spin');
});

it('returns completed analysis markup when the owner poll detects completion', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);

    AiAnalysis::create([
        'application_id' => $application->id,
        'status' => AiAnalysisStatus::Completed,
        'match_score' => 91,
        'feedback' => 'Excellent relevant experience.',
        'attempts' => 1,
        'analyzed_at' => now(),
    ]);

    $response = $this->actingAs($owner)
        ->getJson(route('applications.ai-analysis', $application))
        ->assertOk()
        ->assertJsonPath('status', 'completed');

    expect($response->json('html'))
        ->toContain('91%')
        ->toContain('Excellent relevant experience.');
});

it('does not expose polled AI analysis to another owner or an admin', function () {
    $owner = approvedOwner();
    $otherOwner = approvedOwner();
    $application = makeApplicationFor($owner);

    AiAnalysis::create([
        'application_id' => $application->id,
        'status' => AiAnalysisStatus::Completed,
        'match_score' => 91,
        'feedback' => 'Private owner feedback.',
        'attempts' => 1,
        'analyzed_at' => now(),
    ]);

    $this->actingAs($otherOwner)
        ->getJson(route('applications.ai-analysis', $application))
        ->assertForbidden();

    $this->actingAs(adminUser())
        ->getJson(route('applications.ai-analysis', $application))
        ->assertForbidden();
});

it('hides AI results when the application job belongs to another company', function () {
    $recordedOwner = approvedOwner();
    $jobOwner = approvedOwner();
    $application = makeApplicationFor($recordedOwner);
    $jobOwnerApplication = makeApplicationFor($jobOwner);
    $application->update(['job_vacancy_id' => $jobOwnerApplication->job_vacancy_id]);

    AiAnalysis::create([
        'application_id' => $application->id,
        'status' => AiAnalysisStatus::Completed,
        'match_score' => 96,
        'feedback' => 'Private job owner feedback.',
        'attempts' => 1,
        'analyzed_at' => now(),
    ]);

    $this->actingAs($recordedOwner)
        ->get(route('applications.show', $application))
        ->assertOk()
        ->assertDontSee('AI Analysis')
        ->assertDontSee('96%')
        ->assertDontSee('Private job owner feedback.');
});

it('validates application list filters and filters by valid status', function () {
    $owner = approvedOwner();
    $pendingApplicant = User::factory()->create(['full_name' => 'Pending Applicant']);
    $acceptedApplicant = User::factory()->create(['full_name' => 'Accepted Applicant']);

    makeApplicationFor($owner, $pendingApplicant, ApplicationStatus::Pending);
    makeApplicationFor($owner, $acceptedApplicant, ApplicationStatus::Accepted);

    $this->actingAs($owner)
        ->get(route('applications.index', ['status' => 'banana']))
        ->assertSessionHasErrors('status');

    $this->actingAs($owner)
        ->get(route('applications.index', ['status' => ApplicationStatus::Accepted->value]))
        ->assertOk()
        ->assertSee('Accepted Applicant')
        ->assertDontSee('Pending Applicant');
});
