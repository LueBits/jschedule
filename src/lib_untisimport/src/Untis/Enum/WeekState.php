<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Enum;

enum WeekState: string
{
    case Active = '1';
    case Inactive = '0';
    case Cancelled = 'x';
    case NoData = '-';
}
