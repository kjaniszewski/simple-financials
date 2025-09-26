<?php

namespace App\Domain\Core\Warning;

enum WarningCategory: string
{
    case CONTRACTOR_DEBT_LIMIT_EXCEEDED = 'przekroczona suma zaległości kontrahenta';
    case INVOICE_OVERDUE                = 'faktura przeterminowana';
    case BUDGET_BELOW_ZERO              = 'budżet poniżej zera';
}
