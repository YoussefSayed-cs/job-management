<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use LogicException;
use Shagalni\Shared\Enums\AccountStatus;
use Shagalni\Shared\Enums\UserRole;
use Shagalni\Shared\Models\User;
use Throwable;

class AccountAnonymizationService
{
    public const GRACE_PERIOD_DAYS = AccountLifecycleService::DELETION_GRACE_DAYS;

    public function __construct(private readonly ResumeStorageService $resumeStorage) {}

    public function anonymize(User $user): void
    {
        $filesToDelete = [];
        $resumePath = null;

        DB::transaction(function () use ($user, &$filesToDelete, &$resumePath) {
            // lock the row so two workers can't anonymize the same user together
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            $this->ensureCanBeAnonymized($locked);

            $oldEmail = $locked->email;

            // 1) Company Owner: delete the company (DB cascades jobs + change requests,
            //    and sets applications.job_vacancy_id / company_id to null)
            $company = $locked->company;
            if ($company) {
                if ($company->logo) {
                    $filesToDelete[] = ['public', $company->logo];
                }
                $company->delete();
            }

            // 2) Current resume (snapshots are NOT touched)
            $resume = $locked->resume;
            if ($resume) {
                $resumePath = $resume->file_path;
                $resume->delete();
            }

            // 3) Saved jobs + personal notifications
            $locked->savedJobs()->delete();
            $locked->notifications()->delete();
            DB::table('sessions')->where('user_id', $locked->id)->delete();

            // 4) Profile picture
            if ($locked->profile_picture) {
                $filesToDelete[] = ['public', $locked->profile_picture];
            }

            // 5) Replace identity, keep id + role
            $locked->forceFill([
                'full_name' => 'Deleted User',
                'email' => "anonymized-{$locked->id}@anonymized.invalid",
                'phone' => '',
                'profile_picture' => null,
                'email_verified_at' => null,
                'remember_token' => null,
                'password' => Hash::make(Str::random(64)),
                'status' => AccountStatus::Deactivated,
                'anonymized_at' => now(),
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
            ])->save();

            // 6) Any pending password reset for the old email
            DB::table('password_reset_tokens')->where('email', $oldEmail)->delete();
        });

        // Files are removed only after the transaction committed successfully
        $this->deleteFiles($filesToDelete);

        if ($resumePath !== null) {
            try {
                $this->resumeStorage->delete($resumePath);
            } catch (Throwable) {
                Log::warning('Could not delete resume during anonymization.');
            }
        }
    }

    private function ensureCanBeAnonymized(User $user): void
    {
        if ($user->role === UserRole::Admin) {
            throw new LogicException('The admin account cannot be anonymized.');
        }

        if ($user->anonymized_at !== null) {
            throw new LogicException('This account is already anonymized.');
        }

        if ($user->deletion_requested_at === null) {
            throw new LogicException('This account has no deletion request.');
        }

        if ($user->deletion_requested_at->gt(now()->subDays(self::GRACE_PERIOD_DAYS))) {
            throw new LogicException('The 30-day grace period has not finished yet.');
        }
    }

    private function deleteFiles(array $files): void
    {
        foreach ($files as [$disk, $path]) {
            try {
                Storage::disk($disk)->delete($path);
            } catch (Throwable $e) {
                // a leftover file must never undo a finished anonymization
                Log::warning('Could not delete file during anonymization', [
                    'disk' => $disk,
                    'path' => $path,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
