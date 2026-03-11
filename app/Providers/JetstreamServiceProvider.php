<?php

namespace App\Providers;

use App\Actions\Fortify\AuthenticateLoginAttempt;
use App\Actions\Jetstream\DeleteUser;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Laravel\Fortify\Fortify;
use Laravel\Jetstream\Jetstream;

class JetstreamServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configurePermissions();

        Jetstream::deleteUsersUsing(DeleteUser::class);

        Fortify::authenticateUsing([new AuthenticateLoginAttempt, '__invoke']);

        Fortify::loginView(function () {
            return Inertia::render('Admin/Auth/Login');
        });

        Fortify::requestPasswordResetLinkView(function () {
            return Inertia::render('Admin/Auth/ForgotPassword', [
                'status' => session('status', '')
            ]);
        });

        Fortify::resetPasswordView(function ($request) {
            return Inertia::render('Admin/Auth/ResetPassword', [
                'email' => $request->email,
                'token' => $request->token
            ]);
        });

        Vite::prefetch(concurrency: 3);
    }

    protected function configurePermissions(): void
    {
        Jetstream::defaultApiTokenPermissions(['read']);

        Jetstream::permissions([
            'create',
            'read',
            'update',
            'delete',
        ]);
    }
}
