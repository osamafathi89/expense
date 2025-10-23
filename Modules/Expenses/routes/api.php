<?php
use Illuminate\Support\Facades\Route;
use Modules\Expenses\App\Http\Controllers\ExpenseController;

Route::prefix('expenses')->group(function () {
    Route::get('/', [ExpenseController::class, 'index']);    // GET /api/expenses?category=&from=&to=&per_page=
    Route::post('/', [ExpenseController::class, 'store']);   // POST /api/expenses
    Route::get('{id}', [ExpenseController::class, 'show']);  // GET /api/expenses/{id}
    Route::put('{id}', [ExpenseController::class, 'update']); // PUT /api/expenses/{id}
    Route::delete('{id}', [ExpenseController::class, 'destroy']); // DELETE /api/expenses/{id}
});
