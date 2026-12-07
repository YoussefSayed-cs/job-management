<?php

namespace App\Http\Controllers;

use App\Services\Companies\CompanyChangeRequestReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Shagalni\Shared\Enums\ChangeRequestStatus;
use Shagalni\Shared\Models\CompanyChangeRequest;

class CompanyChangeRequestReviewController extends Controller
{
    public function __construct(
        private CompanyChangeRequestReviewService $service
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', CompanyChangeRequest::class);

        $statusFilter = $request->query('status', ChangeRequestStatus::Pending->value);

        $status = null;

        if ($statusFilter !== 'all') {
            $status = is_string($statusFilter)
                ? ChangeRequestStatus::tryFrom($statusFilter)
                : null;

            $status ??= ChangeRequestStatus::Pending;
        }

        $changeRequests = CompanyChangeRequest::query()
            ->with(['company.owner', 'reviewer'])
            ->when(
                $status,
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statusCounts = CompanyChangeRequest::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        return view('companies.change-requests.admin-index', [
            'changeRequests' => $changeRequests,
            'selectedStatus' => $status?->value ?? 'all',
            'statusCounts' => $statusCounts,
        ]);
    }

    public function approve(
        Request $request,
        CompanyChangeRequest $companyChangeRequest
    ): RedirectResponse {
        Gate::authorize('review', $companyChangeRequest);

        $this->service->approve(
            $companyChangeRequest,
            $request->user()
        );

        return redirect()
            ->route('company-change-requests.index', [
                'status' => ChangeRequestStatus::Approved->value,
            ])
            ->with('success', 'Company change request approved successfully.');
    }

    public function reject(
        Request $request,
        CompanyChangeRequest $companyChangeRequest
    ): RedirectResponse {
        Gate::authorize('review', $companyChangeRequest);

        $this->service->reject(
            $companyChangeRequest,
            $request->user()
        );

        return redirect()
            ->route('company-change-requests.index', [
                'status' => ChangeRequestStatus::Rejected->value,
            ])
            ->with('success', 'Company change request rejected successfully.');
    }
}
