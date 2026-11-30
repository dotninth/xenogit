<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Runs during application boot. This provider performs no boot work.
     *
     * @return void No value is returned.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Runs during provider registration. This provider registers no services.
     *
     * @return void No value is returned.
     */
    public function register(): void
    {
        //
    }
}
