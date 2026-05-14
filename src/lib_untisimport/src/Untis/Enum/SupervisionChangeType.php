<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Enum;

enum SupervisionChangeType: int
{
    case None = 0;
    case Cancelled = 1;
    case TeacherChanged = 2;
    case Added = 4;
}
