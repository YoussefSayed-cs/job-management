<?php

namespace App\Http\Controllers;

use App\Http\Requests\Application\IndexApplicationsRequest;
use App\Http\Requests\Application\UpdateApplicationStatusRequest;
use App\Services\ApplicationStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Illuminate\View\View;
use Shagalni\Shared\Enums\ApplicationStatus;
use Shagalni\Shared\Models\Application;

class ApplicationReviewController extends Controller
{
    public function __construct(
        private readonly ApplicationStatusService $statusService
    ) {}

    /**
     * List applications belonging to the authenticated owner's company.
     */
    public function index(IndexApplicationsRequest $request): View
    {
        $company = $request->user()->company()->firstOrFail();
        $filters = $request->validated();

        $statusFilter = $filters['status'] ?? null;
        $search = $filters['search'] ?? null;
        $jobId = $filters['job_id'] ?? null;

        $applications = Application::query()
            ->where('company_id', $company->id)
            ->with([
                'user:id,full_name,email,phone,profile_picture',
                'jobVacancy:id,title,status',
                'aiAnalysis:id,application_id,status,match_score,analyzed_at',
            ])
            ->when($statusFilter, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($jobId, fn ($query, $jobId) => $query->where('job_vacancy_id', $jobId))
            ->when($search, fn ($query, $search) => $query->whereHas('user', fn ($userQuery) => $userQuery->whereEscapedLike('full_name', $search)))
            ->latest('submitted_at')->orderBy('id')->paginate(15)->withQueryString();

        $statuses = ApplicationStatus::cases();
        $statusCounts = Application::query()
            ->where('company_id', $company->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $jobs = $company->jobVacancies()->orderBy('title')->get(['id', 'title']);

        return view('applications.index', compact('applications', 'statuses', 'statusFilter', 'search', 'statusCounts', 'jobs', 'jobId'));
    }

    /**
     * Show applicant details and application history.
     */
    /**
     * Show applicant details and application history.
     */
    public function show(Application $application): View
    {
        Gate::authorize('view', $application);

        $application->load([
            'user:id,full_name,email,phone,profile_picture',
            'jobVacancy:id,title,status',
            'resumeSnapshot',
            'statusHistories' => fn ($query) => $query->latest(),
            'statusHistories.changedBy:id,full_name',
            'aiAnalysis',
        ]);

        $availableStatuses = $this->availableStatuses($application->status);

        return view('applications.show', [
            'application' => $application,
            'availableStatuses' => $availableStatuses,
            'messageTemplates' => collect(config('application_status_messages.templates'))
                ->only(array_map(fn (ApplicationStatus $status) => $status->value, $availableStatuses))
                ->all(),
        ]);
    }

    /**
     * Update an application's status.
     */
    public function updateStatus(
        UpdateApplicationStatusRequest $request,
        Application $application
    ): RedirectResponse {
        $validated = $request->validated();

        $this->statusService->updateStatus(
            $application,
            ApplicationStatus::from($validated['status']),
            $request->user(),
            $validated['message'] ?? null
        );

        return redirect()->route('applications.show', $application)->with('status', 'Application status updated successfully.');
    }

    /**
     * Download the private Resume Snapshot.
     */
    public function downloadResume(Application $application)
    {
        Gate::authorize('view', $application);

        $snapshot = $application->resumeSnapshot;

        abort_unless($snapshot, 404);

        abort_unless(Storage::disk('local')->exists($snapshot->file_path), 404);

        $path = Storage::disk('local')->path($snapshot->file_path);

        if (request()->boolean('inline')) {
            return response()->file($path, [
                'Content-Disposition' => HeaderUtils::makeDisposition('inline', $snapshot->original_name),
            ]);
        }

        return response()->download($path, $snapshot->original_name);
    }

    /**
     * Return only valid next statuses for the current status.
     */
    private function availableStatuses(ApplicationStatus $current): array
    {
        $rejected = $current->canTransitionTo(ApplicationStatus::Rejected)
            ? ApplicationStatus::Rejected
            : null;

        return array_values(array_filter([$current->next(), $rejected]));
    }
}
