<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Shagalni\Shared\Enums\AiAnalysisStatus;
use Shagalni\Shared\Enums\ChangeRequestStatus;
use Shagalni\Shared\Enums\RegistrationStatus;
use Shagalni\Shared\Enums\UserRole;
use Shagalni\Shared\Models\AiAnalysis;
use Shagalni\Shared\Models\Company;
use Shagalni\Shared\Models\CompanyChangeRequest;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AnalyticsService $analytics): View
    {
        if ($request->user()->role === UserRole::Admin) {
            return $this->adminDashboard($analytics);
        }

        $company = $request->user()->company;
        abort_unless($request->user()->role === UserRole::CompanyOwner && $company !== null, 403);

        return view('account.home', $analytics->companyDashboard($company));
    }

    private function adminDashboard(AnalyticsService $analytics): View
    {
        $daily = $analytics->dailyApplications();
        $topCompanies = $analytics->topCompaniesByApplications();
        $topCompanyNames = array_column($topCompanies, 'name');
        $topCompanyLogos = empty($topCompanyNames)
            ? []
            : Company::query()
                ->whereIn('name', $topCompanyNames)
                ->pluck('logo', 'name')
                ->map(fn (?string $logo) => $logo ? asset('storage/'.$logo) : null)
                ->all();

        return view('analytics.admin', [
            'totals' => $analytics->platformTotals(),
            'activity' => $analytics->platformActivity(),
            'distribution' => $analytics->statusDistribution(),
            'dailyLabels' => array_map(
                fn (string $date) => Carbon::parse($date)->format('d M'),
                array_keys($daily),
            ),
            'dailyValues' => array_values($daily),
            'topCompanyNames' => $topCompanyNames,
            'topCompanyValues' => array_column($topCompanies, 'applications'),
            'topCompanyLogos' => $topCompanyLogos,
            'attentionCounts' => [
                'pending_approval' => Company::where('registration_status', RegistrationStatus::PendingApproval)->count(),
                'pending_change_requests' => CompanyChangeRequest::where('status', ChangeRequestStatus::Pending)->count(),
                'failed_ai_analyses' => AiAnalysis::where('status', AiAnalysisStatus::Failed)->count(),
            ],
        ]);
    }
}
