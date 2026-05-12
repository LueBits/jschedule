<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Enum;

enum WeekDay: int
{
    case Unknown = 0;
    case Monday = 1;
    case Tuesday = 2;
    case Wednesday = 3;
    case Thursday = 4;
    case Friday = 5;
    case Saturday = 6;
    case Sunday = 7;

    public static function fromIsoWeekday(int $weekday): self
    {
        return self::tryFrom($weekday) ?? self::Unknown;
    }
}
