<?php

namespace App\Providers;

use App\Console\Commands\MakeInboxUser;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password as PasswordRule;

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
        /* The command that creates an inbox account asks for 12 characters, but
           the default rule Laravel ships with only asks for 8. Without this the
           two would disagree: a password set from the command line would be
           rejected by the change-password form on /pengajuan if it happened to be
           8 to 11 characters. Setting the default once means every form that
           calls Password::defaults() - the change-password form and the emailed
           reset form - enforces the same minimum, taken from the command rather
           than repeated as a literal. */
        PasswordRule::defaults(fn () => PasswordRule::min(MakeInboxUser::MIN_LENGTH));
    }
}
