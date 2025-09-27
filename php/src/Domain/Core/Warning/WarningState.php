<?php

namespace App\Domain\Core\Warning;

enum WarningState: string
{
    case OPEN = 'open';
    case CLOSED = 'closed';
}
