<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\ReadingTime;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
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
        $this->configureRouting();
        $this->configureBlade();
        $this->configureAuthorization();
    }

    /**
     * Configure application Gates for RBAC and account status checks.
     */
    protected function configureAuthorization(): void
    {
        Gate::before(fn (User $user): ?bool => $user->role === UserRole::Admin ? true : null);

        Gate::define('access-admin', fn (User $user): Response => $user->role === UserRole::Admin
            ? Response::allow()
            : Response::deny('Hanya administrator kampus yang diizinkan.'));

        Gate::define('active-account', fn (User $user): Response => Gate::allowIf(
            $user->active,
            'Akun Anda sedang dinonaktifkan oleh administrator.'
        ));
    }

    /**
     * Configure custom Blade directives, conditionals, and stringables.
     */
    protected function configureBlade(): void
    {
        Blade::directive('datetime', fn (string $expression): string => "<?php echo ($expression)?->translatedFormat('d M Y, H:i') ?? '-'; ?>");

        Blade::if('disk', fn (string $disk): bool => config('filesystems.default') === $disk);

        Blade::stringable(ReadingTime::class, fn (ReadingTime $readingTime): string => $readingTime->minutes.' menit baca');
    }

    /**
     * Configure global route patterns and explicit route model bindings.
     */
    protected function configureRouting(): void
    {
        Route::pattern('id', '[0-9]+');

        Route::bind('contributor', fn (string $value): User => User::query()
            ->where('name', $value)
            ->orWhere('id', $value)
            ->firstOrFail());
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
}
