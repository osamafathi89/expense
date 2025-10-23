<?php

namespace Modules\Expenses\App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Expenses\App\Models\Expense;

class ExpenseCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(public Expense $expense) {}
}
