<?php

namespace App\Policies;

use Shagalni\Shared\Enums\RegistrationStatus;
use Shagalni\Shared\Enums\UserRole;
use Shagalni\Shared\Models\Application;
use Shagalni\Shared\Models\User;

class ApplicationPolicy
{
    /**
     * Only approved Company Owners can access applications.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::CompanyOwner
            && $user->company?->registration_status === RegistrationStatus::Approved;
    }

    /**
     * Company Owners can view applications attributed to their company.
     * This includes historical applications whose jobs were purged.
     */
    public function view(User $user, Application $application): bool
    {
        $company = $user->company;

        return $user->role === UserRole::CompanyOwner
            && $company !== null
            && $company->registration_status === RegistrationStatus::Approved
            && $application->company_id === $company->id;
    }

    /**
     * Only the approved owner of the application's current job can view its resume snapshot.
     */
    public function viewResume(User $user, Application $application): bool
    {
        return $this->ownerOwnsApplicationJob($user, $application);
    }

    public function viewAiAnalysis(User $user, Application $application): bool
    {
        return $this->ownerOwnsApplicationJob($user, $application);
    }

    private function ownerOwnsApplicationJob(User $user, Application $application): bool
    {
        $company = $user->company;
        $job = $application->jobVacancy;

        return $user->role === UserRole::CompanyOwner
            && $company !== null
            && $company->registration_status === RegistrationStatus::Approved
            && $application->company_id === $company->id
            && $job !== null
            && $job->company_id === $company->id;
    }

    /**
     * Status changes require an existing Job belonging to the owner.
     * Historical applications for purged jobs are read-only.
     */
    public function updateStatus(User $user, Application $application): bool
    {
        if (! $this->view($user, $application)) {
            return false;
        }

        return $application->job_vacancy_id !== null
            && $application->jobVacancy !== null
            && $application->jobVacancy->company_id === $user->company->id;
    }
}
