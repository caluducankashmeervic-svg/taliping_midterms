<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Overrides\PackageManifest;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Override the package manifest to handle cache directory issues
        $this->app->singleton(\Illuminate\Foundation\PackageManifest::class, function ($app) {
            return new PackageManifest(
                new \Illuminate\Filesystem\Filesystem,
                $app->basePath(),
                $app->getCachedPackagesPath()
            );
        });
        
        // Ensure cache directory and files exist
        $cachePath = base_path('bootstrap/cache');
        
        if (!is_dir($cachePath)) {
            mkdir($cachePath, 0755, true);
        }
        
        $packagesFile = $cachePath . '/packages.php';
        $servicesFile = $cachePath . '/services.php';
        
        if (!file_exists($packagesFile)) {
            file_put_contents($packagesFile, '<?php return [];');
        }
        
        if (!file_exists($servicesFile)) {
            file_put_contents($servicesFile, '<?php return [];');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
