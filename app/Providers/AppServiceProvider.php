<?php

namespace App\Providers;

use App\Models\Analytic;
use App\Services\AnalyticsService;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureAnalyticsListeners();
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

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    protected function configureAnalyticsListeners(): void
    {
        Event::listen(Registered::class, function (Registered $event): void {
            $userId = $event->user->getAuthIdentifier();

            app(AnalyticsService::class)->track(
                Analytic::KEY_USER_REGISTERED,
                userId: is_numeric($userId) ? (int) $userId : null,
            );
        });

        Event::listen(Login::class, function (Login $event): void {
            if ($event->guard !== 'web') {
                return;
            }

            $userId = $event->user->getAuthIdentifier();

            app(AnalyticsService::class)->track(
                Analytic::KEY_USER_LOGIN,
                ['guard' => $event->guard],
                userId: is_numeric($userId) ? (int) $userId : null,
            );
        });

        Event::listen(Logout::class, function (Logout $event): void {
            if ($event->guard !== 'web') {
                return;
            }

            $userId = $event->user?->getAuthIdentifier();

            app(AnalyticsService::class)->track(
                Analytic::KEY_USER_LOGOUT,
                ['guard' => $event->guard],
                userId: is_numeric($userId) ? (int) $userId : null,
            );
        });
    }
}
