<?php

namespace App\Providers;

use App\Models\User;
use App\Support\ReadingTime;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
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
