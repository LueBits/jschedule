<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Enum;

enum SubstitutionType: int
{
    case BasePlan = 0;
    case Substitution = 1;
    case Cancellation = 2;
}
