<?php

use App\Services\ResumeStorageService;
use Cloudinary\Api\Upload\UploadApi;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Shagalni\Shared\Enums\UserRole;
use Shagalni\Shared\Models\ResumeSnapshot;
use Shagalni\Shared\Models\User;

it('streams a PDF snapshot inline through a short lived authenticated raw URL', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);
    $snapshot = ResumeSnapshot::create([
        'application_id' => $application->id,
        'file_path' => 'resume-snapshots/'.$application->id.'.pdf',
        'original_name' => 'Candidate Resume.pdf',
    ]);
    $signedUrl = 'https://cloudinary.example/private-download?signature=fake';
    $uploadApi = Mockery::mock(UploadApi::class);
    $uploadApi->shouldReceive('privateDownloadUrl')
        ->once()
        ->withArgs(fn (string $publicId, string $format, array $options): bool => $publicId === $snapshot->file_path
            && $format === ''
            && $options['resource_type'] === 'raw'
            && $options['type'] === 'authenticated'
            && $options['expires_at'] >= time()
            && $options['expires_at'] <= time() + 300
        )
        ->andReturn($signedUrl);

    app()->instance(ResumeStorageService::class, new ResumeStorageService($uploadApi));
    Http::preventStrayRequests();
    Http::fake([
        $signedUrl => Http::response('%PDF-test-content', 200),
    ]);

    $this->actingAs($owner)
        ->get(route('applications.resume', $application))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('Content-Disposition', "inline; filename=Candidate_Resume.pdf; filename*=utf-8''Candidate%20Resume.pdf")
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee('%PDF-test-content');

    Http::assertSent(fn (Request $request): bool => $request->url() === $signedUrl);
});

it('sends a DOCX snapshot as an attachment without adding another extension', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);
    $snapshot = ResumeSnapshot::create([
        'application_id' => $application->id,
        'file_path' => 'resume-snapshots/'.$application->id.'.docx',
        'original_name' => 'Candidate Resume.docx',
    ]);
    $signedUrl = 'https://cloudinary.example/private-download?signature=fake';
    $uploadApi = Mockery::mock(UploadApi::class);
    $uploadApi->shouldReceive('privateDownloadUrl')
        ->once()
        ->withArgs(fn (string $publicId, string $format, array $options): bool => $publicId === $snapshot->file_path
            && ! str_ends_with($publicId, '.docx.docx')
            && $format === ''
            && $options['resource_type'] === 'raw'
            && $options['type'] === 'authenticated'
        )
        ->andReturn($signedUrl);

    app()->instance(ResumeStorageService::class, new ResumeStorageService($uploadApi));
    Http::preventStrayRequests();
    Http::fake([
        $signedUrl => Http::response('docx-test-content', 200),
    ]);

    $this->actingAs($owner)
        ->get(route('applications.resume', $application))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
        ->assertHeader('Content-Disposition', "attachment; filename=Candidate_Resume.docx; filename*=utf-8''Candidate%20Resume.docx")
        ->assertSee('docx-test-content');
});

it('shows a clear not found response and logs only the Cloudinary status for a missing snapshot file', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);
    ResumeSnapshot::create([
        'application_id' => $application->id,
        'file_path' => 'resume-snapshots/'.$application->id.'.pdf',
        'original_name' => 'Candidate Resume.pdf',
    ]);
    $signedUrl = 'https://cloudinary.example/private-download?signature=fake';
    $uploadApi = Mockery::mock(UploadApi::class);
    $uploadApi->shouldReceive('privateDownloadUrl')->once()->andReturn($signedUrl);

    app()->instance(ResumeStorageService::class, new ResumeStorageService($uploadApi));
    Http::preventStrayRequests();
    Http::fake([
        $signedUrl => Http::response('not found', 404),
    ]);
    Log::shouldReceive('warning')
        ->once()
        ->with('A resume snapshot was not found in Cloudinary.', ['status' => 404]);

    $this->actingAs($owner)
        ->get(route('applications.resume', $application))
        ->assertNotFound()
        ->assertSee('This resume file could not be found.');
});

it('shows a useful temporary error when Cloudinary cannot serve the snapshot', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);
    ResumeSnapshot::create([
        'application_id' => $application->id,
        'file_path' => 'resume-snapshots/'.$application->id.'.pdf',
        'original_name' => 'Candidate Resume.pdf',
    ]);
    $signedUrl = 'https://cloudinary.example/private-download?signature=fake';
    $uploadApi = Mockery::mock(UploadApi::class);
    $uploadApi->shouldReceive('privateDownloadUrl')->once()->andReturn($signedUrl);

    app()->instance(ResumeStorageService::class, new ResumeStorageService($uploadApi));
    Http::preventStrayRequests();
    Http::fake([
        $signedUrl => Http::response('provider unavailable', 503),
    ]);
    Log::shouldReceive('warning')
        ->once()
        ->with('Unable to retrieve a resume snapshot from Cloudinary.', ['status' => 503]);

    $this->actingAs($owner)
        ->get(route('applications.resume', $application))
        ->assertStatus(502)
        ->assertSee('We could not load this resume right now. Please try again later.');
});

it('returns 403 when an admin or another company owner requests a resume snapshot', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);
    ResumeSnapshot::create([
        'application_id' => $application->id,
        'file_path' => 'resume-snapshots/'.$application->id.'.pdf',
        'original_name' => 'Candidate Resume.pdf',
    ]);
    $otherOwner = approvedOwner();
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    Http::preventStrayRequests();

    $this->actingAs($otherOwner)
        ->get(route('applications.resume', $application))
        ->assertForbidden();

    $this->actingAs($admin)
        ->get(route('applications.resume', $application))
        ->assertForbidden();
});

it('forbids historical applications and returns 404 when no resume snapshot exists', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);
    $application->forceFill(['job_vacancy_id' => null])->save();
    Http::preventStrayRequests();

    $this->actingAs($owner)
        ->get(route('applications.resume', $application))
        ->assertForbidden();

    $currentApplication = makeApplicationFor($owner);

    $this->actingAs($owner)
        ->get(route('applications.resume', $currentApplication))
        ->assertNotFound();
});

it('renders the View resume link in a new tab without exposing Cloudinary URLs', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);
    ResumeSnapshot::create([
        'application_id' => $application->id,
        'file_path' => 'resume-snapshots/'.$application->id.'.pdf',
        'original_name' => 'Candidate Resume.pdf',
    ]);

    $this->actingAs($owner)
        ->get(route('applications.show', $application))
        ->assertOk()
        ->assertSee('View resume')
        ->assertSee('href="'.route('applications.resume', $application).'" target="_blank" rel="noopener noreferrer"', false)
        ->assertDontSee('cloudinary', false);
});

it('requires authentication to view a resume snapshot', function () {
    $owner = approvedOwner();
    $application = makeApplicationFor($owner);

    $this->get(route('applications.resume', $application))
        ->assertRedirect(route('login'));
});
