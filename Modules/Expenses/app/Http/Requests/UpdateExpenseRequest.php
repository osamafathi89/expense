<?php

namespace Modules\Expenses\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Expenses\App\Enums\ExpenseCategory;

class UpdateExpenseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'        => ['sometimes','string','max:255'],
            'amount'       => ['sometimes','numeric','min:0'],
            'category'     => ['sometimes','string','in:'.implode(',', ExpenseCategory::values())],
            'expense_date' => ['sometimes','date'],
            'notes'        => ['nullable','string'],
        ];
    }
}
