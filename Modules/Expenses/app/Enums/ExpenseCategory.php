<?php

namespace Modules\Expenses\App\Enums;

enum ExpenseCategory: string
{
    case OFFICE     = 'office';
    case TRAVEL     = 'travel';
    case SALARY     = 'salary';
    case UTILITIES  = 'utilities';
    case OTHER      = 'other';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
