<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Model;

enum SubstitutionType: int
{
    case Regular = 0;
    case Substitution = 1;
    case Cancel = 2;
}
