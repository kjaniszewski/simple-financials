<?php

namespace App\Domain\Core\Warning;

enum WarningSubjectType: string
{
    case CONTRACTOR = 'contractor';
    case INVOICE    = 'invoice';
    case BUDGET     = 'budget';
}
