<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind Repositories to their Interfaces here
        $this->app->bind(
            \App\Modules\Auth\Repositories\AuthRepositoryInterface::class,
            \App\Modules\Auth\Repositories\AuthRepository::class
        );
        $this->app->bind(
            \App\Modules\User\Repositories\UserRepositoryInterface::class,
            \App\Modules\User\Repositories\UserRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->mapModuleRoutes();
    }

    /**
     * Define the routes for all modules.
     */
    protected function mapModuleRoutes(): void
    {
        // Recursively look for api.php in Modules
        $modulePath = app_path('Modules');
        
        if (is_dir($modulePath)) {
            $modules = scandir($modulePath);
            foreach ($modules as $module) {
                if ($module === '.' || $module === '..') {
                    continue;
                }
                
                $apiRouteFile = $modulePath . '/' . $module . '/Routes/api.php';
                
                if (file_exists($apiRouteFile)) {
                    Route::middleware('api')
                        ->group($apiRouteFile);
                }
            }
        }
    }
}
