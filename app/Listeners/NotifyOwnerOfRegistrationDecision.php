<?php

namespace App\Listeners;

use App\Events\CompanyRegistrationDecided;
use Shagalni\Shared\Enums\RegistrationStatus;
use Shagalni\Shared\Notifications\CompanyRegistrationApproved;
use Shagalni\Shared\Notifications\CompanyRegistrationRejected;
use Throwable;

class NotifyOwnerOfRegistrationDecision
{
    public function handle(CompanyRegistrationDecided $event): void
    {
        $company = $event->company;
        $owner = $company->owner;

        if ($owner === null) {
            return;
        }

        $notification = match ($company->registration_status) {
            RegistrationStatus::Approved => new CompanyRegistrationApproved($company, route('dashboard')),
            RegistrationStatus::Rejected => new CompanyRegistrationRejected(
                $company,
                (string) config('services.job_seeker_portal_url'),
                (string) $company->rejection_reason,
            ),
            default => null,
        };

        if ($notification === null) {
            return;
        }

        try {
            $owner->notify($notification);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
