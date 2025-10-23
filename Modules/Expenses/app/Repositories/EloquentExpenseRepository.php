<?php

namespace Modules\Expenses\App\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Expenses\App\Models\Expense;

class EloquentExpenseRepository implements ExpenseRepositoryInterface
{
    public function paginate(?string $category, ?string $from, ?string $to, int $perPage = 15): LengthAwarePaginator
    {
        return Expense::query()
            ->when($category, fn($q) => $q->where('category', $category))
            ->when($from, fn($q) => $q->whereDate('expense_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('expense_date', '<=', $to))
            ->orderByDesc('expense_date')
            ->paginate($perPage);
    }

    public function create(array $data): Expense
    {
        return Expense::create($data);
    }

    public function findOrFail(string $id): Expense
    {
        return Expense::query()->findOrFail($id);
    }

    public function update(Expense $expense, array $data): Expense
    {
        $expense->update($data);
        return $expense;
    }

    public function delete(Expense $expense): void
    {
        $expense->delete();
    }
}
