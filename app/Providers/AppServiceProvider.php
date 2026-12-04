<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Article;
use App\Models\CitizenReport;
use App\Models\Kegiatan;
use App\Models\Survey;
use App\Models\User;
use App\Policies\ArticlePolicy;
use App\Policies\CitizenReportPolicy;
use App\Policies\KegiatanPolicy;
use App\Policies\SurveyPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Gate::policy(Article::class, ArticlePolicy::class);
        Gate::policy(CitizenReport::class, CitizenReportPolicy::class);
        Gate::policy(Kegiatan::class, KegiatanPolicy::class);
        Gate::policy(Survey::class, SurveyPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
