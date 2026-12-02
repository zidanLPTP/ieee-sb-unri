<?php

namespace App\Providers;

use App\Contracts\KontrakLayananMedia;
use App\Services\Media\LayananMediaCloudinary;
use App\Services\Media\LayananMediaLokal;
use App\Services\Media\LayananMediaR2;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(KontrakLayananMedia::class, function () {
            return match (config('media.driver')) {
                'r2' => new LayananMediaR2(),
                'cloudinary' => new LayananMediaCloudinary(),
                default => new LayananMediaLokal(),
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
