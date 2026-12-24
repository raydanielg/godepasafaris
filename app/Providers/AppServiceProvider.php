<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use App\Models\Announcement;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Global helpers (tr() for translating dynamic DB content).
        require_once app_path('helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Share booking limits across every public web booking endpoint.
        RateLimiter::for('web-bookings', fn (Request $request) => [
            Limit::perMinute(8)->by('minute:ip:'.$request->ip()),
            Limit::perHour(60)->by('hour:ip:'.$request->ip()),
        ]);

        RateLimiter::for('api-bookings', fn (Request $request) => [
            Limit::perMinute(8)->by('minute:account:'.$request->user()->getAuthIdentifier()),
            Limit::perMinute(16)->by('minute:ip:'.$request->ip()),
            Limit::perHour(20)->by('hour:account:'.$request->user()->getAuthIdentifier()),
            Limit::perHour(80)->by('hour:ip:'.$request->ip()),
        ]);

        // Blade directives for translating DB strings in statement position.
        //   @t($model->title)   -> escaped   |   @traw($model->body) -> raw HTML
        Blade::directive('t', fn ($expr) => "<?php echo e(tr($expr)); ?>");
        Blade::directive('traw', fn ($expr) => "<?php echo tr($expr); ?>");

        View::composer('*', function ($view) {
            $announcement = Announcement::where('is_active', true)->latest()->first();
            $view->with('globalAnnouncement', $announcement);
        });
    }
}
