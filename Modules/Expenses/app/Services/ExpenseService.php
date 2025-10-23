<?php

namespace Modules\Expenses\App\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Event;
use Modules\Expenses\App\Events\ExpenseCreated;
use Modules\Expenses\App\Models\Expense;
use Modules\Expenses\App\Repositories\ExpenseRepositoryInterface;

class ExpenseService
{
    public function __construct(private readonly ExpenseRepositoryInterface $repo) {}

    public function list(?string $category, ?string $from, ?string $to, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repo->paginate($category, $from, $to, $perPage);
    }

    public function create(array $payload): Expense
    {
        $expense = $this->repo->create($payload);
        Event::dispatch(new ExpenseCreated($expense));
        return $expense;
    }

    public function show(string $id): Expense
    {
        return $this->repo->findOrFail($id);
    }

    public function update(string $id, array $payload): Expense
    {
        $expense = $this->repo->findOrFail($id);
        return $this->repo->update($expense, $payload);
    }

    public function delete(string $id): void
    {
        $expense = $this->repo->findOrFail($id);
        $this->repo->delete($expense);
    }
}
