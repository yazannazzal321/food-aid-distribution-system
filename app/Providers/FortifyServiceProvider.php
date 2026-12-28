<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Http\Responses\LoginResponse as CustomLoginResponse;
use App\Models\User;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Fortify;
use Livewire\Livewire;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        $this->app->singleton(
            LoginResponse::class,
            CustomLoginResponse::class
        );
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        $this->configureActions();
        $this->configureViews();
        $this->configureRateLimiting();
        $this->configurePasswordConfirmation();

        // Login using national ID and password.
        Fortify::authenticateUsing(function (Request $request) {

            $user = User::where(
                'national_id',
                $request->input('national_id')
            )->first();

            if (
                $user &&
                $user->is_active &&
                Hash::check($request->password, $user->password)
            ) {
                return $user;
            }

            return null;
        });
    }

    /**
     * Require recent password confirmation for Livewire requests.
     */
    private function configurePasswordConfirmation(): void
    {
        Livewire::addPersistentMiddleware([
            RequirePassword::class,
        ]);
    }

    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(
            ResetUserPassword::class
        );

        Fortify::createUsersUsing(
            CreateNewUser::class
        );
    }

    /**
     * Configure authentication views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(
            fn() => view('pages::auth.login')
        );

        Fortify::confirmPasswordView(
            fn() => view('pages::auth.confirm-password')
        );
    }

    /**
     * Configure login rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('login', function (Request $request) {

            $throttleKey = Str::transliterate(
                Str::lower(
                    $request->input('national_id')
                ) . '|' . $request->ip()
            );

            return Limit::perMinute(5)->by($throttleKey);
        });
    }
}
