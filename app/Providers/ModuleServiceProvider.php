<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $modules = File::directories(base_path('Modules'));

        foreach ($modules as $module) {
            // Load routes
            if (file_exists($module . '/routes/web.php')) {
                $this->loadRoutesFrom($module . '/routes/web.php');
            }

            // Load views
            if (is_dir($module . '/Resources/views')) {
                $this->loadViewsFrom($module . '/Resources/views', basename($module));
            }

            // Load migrations (optional)
            if (is_dir($module . '/Database/migrations')) {
                $this->loadMigrationsFrom($module . '/Database/migrations');
            }
        }
    }
}
