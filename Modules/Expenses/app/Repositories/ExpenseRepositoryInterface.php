<?php

namespace Modules\Expenses\App\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Expenses\App\Models\Expense;

interface ExpenseRepositoryInterface
{
    public function paginate(?string $category, ?string $from, ?string $to, int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): Expense;
    public function findOrFail(string $id): Expense;
    public function update(Expense $expense, array $data): Expense;
    public function delete(Expense $expense): void;
}
