<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\User;
use App\Services\NavigationService;
use App\Services\SettingService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingService::class);
        $this->app->singleton(NavigationService::class);
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));
        Paginator::defaultView('components.pagination');

        Gate::define('manage-settings', fn (User $user) => $user->is_active && $user->isAdmin());

        RateLimiter::for('contact', fn (Request $request) => Limit::perMinutes(10, 3)->by($request->ip()));
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by(strtolower((string) $request->input('email')).'|'.$request->ip()));

        // Pengaturan situs tersedia di semua view sebagai $site (dimuat lazy & di-cache).
        View::share('site', $this->app->make(SettingService::class));
        View::composer(['layouts.app', 'partials.*'], function ($view) {
            $view->with('navigation', $this->app->make(NavigationService::class)->menu());
        });
        View::composer('layouts.admin', function ($view) {
            $view->with('unreadMessages', ContactMessage::query()->unread()->count());
        });
    }
}
