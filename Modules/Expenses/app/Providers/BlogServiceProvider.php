<?php

namespace Modules\Expenses\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class BlogServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::addNamespace('blog', base_path('Modules/Blog/Resources/views'));
        $this->loadMigrationsFrom(base_path('Modules/Blog/Database/migrations'));

    }
}
