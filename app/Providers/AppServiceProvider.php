<?php

namespace App\Providers;

use App\Ai\GeminiResumeAnalyzer;
use App\Ai\PdfDocxDocumentParser;
use App\Policies\AiAnalysisPolicy;
use App\Policies\ApplicationPolicy;
use App\Policies\CompanyChangeRequestPolicy;
use App\Policies\CompanyPolicy;
use App\Policies\JobCategoryPolicy;
use App\Policies\JobPolicy;
use App\Policies\UserPolicy;
use App\View\Composers\SidebarBadgeComposer;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Shagalni\Shared\Ai\DocumentParser;
use Shagalni\Shared\Ai\ResumeAnalyzer;
use Shagalni\Shared\Models\AiAnalysis;
use Shagalni\Shared\Models\Application;
use Shagalni\Shared\Models\Company;
use Shagalni\Shared\Models\CompanyChangeRequest;
use Shagalni\Shared\Models\JobCategory;
use Shagalni\Shared\Models\JobVacancy;
use Shagalni\Shared\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DocumentParser::class, PdfDocxDocumentParser::class);
        $this->app->bind(ResumeAnalyzer::class, GeminiResumeAnalyzer::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        EloquentBuilder::macro('whereEscapedLike', function (string $column, string $value, string $boolean = 'and') {
            /** @var EloquentBuilder $this */
            /** @var \Illuminate\Database\Eloquent\Model $model */
            $model = $this->getModel();
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $value);

            return $this->whereRaw($model->qualifyColumn($column)." like ? escape '!'", ["%{$escaped}%"], $boolean);
        });

        Gate::policy(JobVacancy::class, JobPolicy::class);
        Gate::policy(AiAnalysis::class, AiAnalysisPolicy::class);
        Gate::policy(Application::class, ApplicationPolicy::class);
        Gate::policy(JobCategory::class, JobCategoryPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Company::class, CompanyPolicy::class);
        Gate::policy(CompanyChangeRequest::class, CompanyChangeRequestPolicy::class);

        Paginator::defaultView('vendor.pagination.tailwind');
        View::composer('layouts.app.sidebar', SidebarBadgeComposer::class);

        Model::preventLazyLoading(! app()->isProduction());

        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(
            fn (): ?Password => app()->isProduction()
                  ? Password::min(12)
                     ->mixedCase()
                     ->letters()
                     ->numbers()
                     ->symbols()
                    ->uncompromised()
                : null,
        );
    }
}
