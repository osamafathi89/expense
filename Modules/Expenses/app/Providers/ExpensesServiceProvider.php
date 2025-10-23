<?php

namespace Modules\Expenses\App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Expenses\App\Repositories\ExpenseRepositoryInterface;
use Modules\Expenses\App\Repositories\EloquentExpenseRepository;

class ExpensesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ExpenseRepositoryInterface::class, EloquentExpenseRepository::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../../routes/api.php');
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'expenses');
    }
}
