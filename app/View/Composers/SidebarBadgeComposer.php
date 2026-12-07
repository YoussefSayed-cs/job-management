<?php

namespace App\View\Composers;

use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Shagalni\Shared\Enums\ChangeRequestStatus;
use Shagalni\Shared\Enums\RegistrationStatus;
use Shagalni\Shared\Enums\UserRole;
use Shagalni\Shared\Models\Company;
use Shagalni\Shared\Models\CompanyChangeRequest;

class SidebarBadgeComposer
{
    public function compose(View $view): void
    {
        $user = auth()->user();

        if (! $user || $user->role !== UserRole::Admin) {
            $view->with([
                'pendingCompanyRegistrationsCount' => 0,
                'pendingChangeRequestsCount' => 0,
            ]);

            return;
        }

        $pendingCompanies = Cache::remember(
            'sidebar.admin.pending_companies',
            60,
            fn (): int => Company::query()
                ->where('registration_status', RegistrationStatus::PendingApproval)
                ->count(),
        );

        $pendingChangeRequests = Cache::remember(
            'sidebar.admin.pending_change_requests',
            60,
            fn (): int => CompanyChangeRequest::query()
                ->where('status', ChangeRequestStatus::Pending)
                ->count(),
        );

        $view->with([
            'pendingCompanyRegistrationsCount' => $pendingCompanies,
            'pendingChangeRequestsCount' => $pendingChangeRequests,
        ]);
    }
}
