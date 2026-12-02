<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\ReadingTime;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\Response as AccessResponse;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Response;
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
        $this->configureResponseMacros();
        $this->configureRateLimiting();
    }

    /**
     * Configure API rate limiting.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', fn (Request $request): Limit => Limit::perMinute(60)->by(
            $request->user()?->id ?: $request->ip()
        ));
    }

    /**
     * Register reusable JSON response macros.
     */
    protected function configureResponseMacros(): void
    {
        Response::macro('apiSuccess', fn (
            mixed $data = null,
            string $message = 'Berhasil',
            int $status = 200,
        ): JsonResponse => response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $status));

        Response::macro('apiError', fn (
            string $message = 'Terjadi kesalahan',
            int $status = 400,
            array $errors = [],
        ): JsonResponse => response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
        ], $status));
    }

    /**
     * Configure application Gates for RBAC and account status checks.
     */
    protected function configureAuthorization(): void
    {
        Gate::before(fn (User $user): ?bool => $user->role === UserRole::Admin ? true : null);

        Gate::define('access-admin', fn (User $user): AccessResponse => $user->role === UserRole::Admin
            ? AccessResponse::allow()
            : AccessResponse::deny('Hanya administrator kampus yang diizinkan.'));

        Gate::define('active-account', fn (User $user): AccessResponse => Gate::allowIf(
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
