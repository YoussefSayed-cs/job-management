<?php

use App\Services\AccountAnonymizationService;
use App\Services\ResumeStorageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Shagalni\Shared\Enums\AccountStatus;
use Shagalni\Shared\Enums\UserRole;
use Shagalni\Shared\Models\Application;
use Shagalni\Shared\Models\Company;
use Shagalni\Shared\Models\JobCategory;
use Shagalni\Shared\Models\JobVacancy;
use Shagalni\Shared\Models\Resume;
use Shagalni\Shared\Models\ResumeSnapshot;
use Shagalni\Shared\Models\SavedJob;
use Shagalni\Shared\Models\User;

function dueForAnonymization(array $attributes = []): User
{
    return User::factory()->create(array_merge([
        'role' => UserRole::JobSeeker,
        'deletion_requested_at' => now()->subDays(31),
    ], $attributes));
}

function anonymize(User $user): void
{
    app(AccountAnonymizationService::class)->anonymize($user);
}

function createCompany(User $owner): Company
{
    return Company::unguarded(fn () => Company::create([
        'owner_id' => $owner->id,
        'name' => 'Acme',
        'industry' => 'Software',
        'location' => 'Cairo',
        'registration_status' => 'approved',
    ]));
}

function createJob(?Company $company = null): JobVacancy
{
    if (! $company) {
        $owner = User::factory()->create(['role' => UserRole::CompanyOwner]);
        $company = createCompany($owner);
    }

    $category = JobCategory::unguarded(fn () => JobCategory::create([
        'name' => 'Category '.Str::random(8),
    ]));

    return JobVacancy::unguarded(fn () => JobVacancy::create([
        'company_id' => $company->id,
        'job_category_id' => $category->id,
        'title' => 'Laravel Developer',
        'description' => 'Description',
        'requirements' => 'Requirements',
        'location' => 'Cairo',
        'employment_type' => 'full_time',
        'work_location_type' => 'on_site',
        'status' => 'active',
    ]));
}

test('anonymization replaces the identity but keeps the id and role', function () {
    $user = dueForAnonymization([
        'full_name' => 'Ahmed Ali',
        'email' => 'ahmed@example.com',
        'phone' => '01000000000',
    ]);
    $id = $user->id;

    anonymize($user);
    $user->refresh();

    expect($user->id)->toBe($id)
        ->and($user->role)->toBe(UserRole::JobSeeker)
        ->and($user->full_name)->not->toBe('Ahmed Ali')
        ->and($user->email)->toBe("anonymized-{$id}@anonymized.invalid")
        ->and($user->phone)->toBe('')
        ->and($user->profile_picture)->toBeNull()
        ->and($user->email_verified_at)->toBeNull()
        ->and($user->status)->toBe(AccountStatus::Deactivated)
        ->and($user->anonymized_at)->not->toBeNull()
        ->and(Hash::check('password', $user->password))->toBeFalse();
});

test('anonymization clears authentication tokens, two-factor data and database sessions', function () {
    $user = dueForAnonymization();
    $user->forceFill([
        'remember_token' => 'remember-token',
        'two_factor_secret' => 'encrypted-secret',
        'two_factor_recovery_codes' => 'encrypted-recovery-codes',
        'two_factor_confirmed_at' => now(),
    ])->save();

    DB::table('sessions')->insert([
        'id' => 'session-'.$user->id,
        'user_id' => $user->id,
        'payload' => 'session-payload',
        'last_activity' => now()->timestamp,
    ]);

    anonymize($user);
    $user->refresh();

    expect($user->remember_token)->toBeNull()
        ->and($user->two_factor_secret)->toBeNull()
        ->and($user->two_factor_recovery_codes)->toBeNull()
        ->and($user->two_factor_confirmed_at)->toBeNull();

    $this->assertDatabaseMissing('sessions', [
        'id' => 'session-'.$user->id,
        'user_id' => $user->id,
    ]);
});

test('a suspended account becomes deactivated after anonymization', function () {
    $user = dueForAnonymization(['status' => AccountStatus::Suspended]);

    anonymize($user);

    expect($user->refresh()->status)->toBe(AccountStatus::Deactivated);
});

test('anonymization removes the resume, saved jobs, notifications and files', function () {
    Storage::fake('public');

    $user = dueForAnonymization(['profile_picture' => 'avatars/me.jpg']);
    Storage::disk('public')->put('avatars/me.jpg', 'x');

    $resumeStorage = Mockery::mock(ResumeStorageService::class);
    $resumeStorage->shouldReceive('delete')->once()->with('resumes/cv.pdf');
    $this->app->instance(ResumeStorageService::class, $resumeStorage);

    Resume::unguarded(fn () => Resume::create([
        'user_id' => $user->id,
        'file_path' => 'resumes/cv.pdf',
        'original_name' => 'cv.pdf',
        'file_size' => 1000,
        'file_type' => 'pdf',
    ]));

    $job = createJob();
    SavedJob::unguarded(fn () => SavedJob::create([
        'user_id' => $user->id,
        'job_vacancy_id' => $job->id,
    ]));

    DB::table('notifications')->insert([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'notifiable_type' => User::class,
        'notifiable_id' => $user->id,
        'data' => '{}',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    anonymize($user);

    expect(Resume::where('user_id', $user->id)->exists())->toBeFalse()
        ->and(SavedJob::where('user_id', $user->id)->exists())->toBeFalse()
        ->and(DB::table('notifications')->where('notifiable_id', $user->id)->exists())->toBeFalse();

    // Use assertFalse(Storage::disk(...)->exists(...)) if assertMissing is unavailable
    $this->assertFalse(Storage::disk('public')->exists('avatars/me.jpg'));
});

test('resume deletion failure does not prevent anonymization and snapshots remain', function () {
    $user = dueForAnonymization();
    $job = createJob();
    $application = Application::unguarded(fn () => Application::create([
        'job_vacancy_id' => $job->id,
        'company_id' => $job->company_id,
        'user_id' => $user->id,
        'status' => 'pending',
        'job_title' => $job->title,
        'company_name' => 'Acme',
        'submitted_at' => now(),
    ]));

    Resume::unguarded(fn () => Resume::create([
        'user_id' => $user->id,
        'file_path' => 'private/resumes/cv.pdf',
        'original_name' => 'cv.pdf',
        'file_size' => 1000,
        'file_type' => 'pdf',
    ]));
    $snapshot = ResumeSnapshot::create([
        'application_id' => $application->id,
        'file_path' => 'snapshots/cv.pdf',
        'original_name' => 'cv.pdf',
    ]);

    $resumeStorage = Mockery::mock(ResumeStorageService::class);
    $resumeStorage->shouldReceive('delete')
        ->once()
        ->with('private/resumes/cv.pdf')
        ->andThrow(new RuntimeException('Cloudinary credentials must not be logged'));
    $this->app->instance(ResumeStorageService::class, $resumeStorage);

    anonymize($user);

    expect($user->refresh()->anonymized_at)->not->toBeNull()
        ->and(ResumeSnapshot::find($snapshot->id))->not->toBeNull();
});

test('applications of an anonymized job seeker are preserved', function () {
    $seeker = dueForAnonymization();
    $job = createJob();

    $application = Application::unguarded(fn () => Application::create([
        'job_vacancy_id' => $job->id,
        'company_id' => $job->company_id,
        'user_id' => $seeker->id,
        'status' => 'pending',
        'job_title' => $job->title,
        'company_name' => 'Acme',
        'submitted_at' => now(),
    ]));

    anonymize($seeker);

    $application->refresh();
    expect($application->user_id)->toBe($seeker->id)
        ->and($application->job_vacancy_id)->toBe($job->id)
        ->and($application->company_id)->toBe($job->company_id);
});

test('anonymizing a company owner deletes the company and jobs but keeps applications', function () {
    $owner = dueForAnonymization(['role' => UserRole::CompanyOwner]);
    $company = createCompany($owner);
    $job = createJob($company);
    $seeker = User::factory()->create(['role' => UserRole::JobSeeker]);

    $application = Application::unguarded(fn () => Application::create([
        'job_vacancy_id' => $job->id,
        'company_id' => $company->id,
        'user_id' => $seeker->id,
        'status' => 'pending',
        'job_title' => $job->title,
        'company_name' => $company->name,
        'submitted_at' => now(),
    ]));

    anonymize($owner);

    expect(Company::find($company->id))->toBeNull()
        ->and(JobVacancy::find($job->id))->toBeNull();

    $application->refresh();
    expect($application->job_vacancy_id)->toBeNull()
        ->and($application->company_id)->toBeNull()
        ->and($application->job_title)->toBe('Laravel Developer')
        ->and($application->company_name)->toBe('Acme')
        ->and($application->user_id)->toBe($seeker->id);
});

test('an account is not anonymized before the grace period ends', function () {
    $user = dueForAnonymization(['deletion_requested_at' => now()->subDays(10)]);

    expect(fn () => anonymize($user))->toThrow(LogicException::class);
    expect($user->refresh()->anonymized_at)->toBeNull();
});

test('an account without a deletion request is not anonymized', function () {
    $user = dueForAnonymization(['deletion_requested_at' => null]);

    expect(fn () => anonymize($user))->toThrow(LogicException::class);
});

test('the admin account cannot be anonymized', function () {
    $admin = dueForAnonymization(['role' => UserRole::Admin]);

    expect(fn () => anonymize($admin))->toThrow(LogicException::class);
    expect($admin->refresh()->anonymized_at)->toBeNull();
});

test('an already anonymized account cannot be anonymized twice', function () {
    $user = dueForAnonymization();
    anonymize($user);

    expect(fn () => anonymize($user->refresh()))->toThrow(LogicException::class);
});
