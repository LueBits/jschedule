<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\ValueObject;

use Lenne\UntisImport\Untis\Enum\WeekDay;

final readonly class LessonIdentity
{
    public function __construct(
        public int $untisLessonId,
        public WeekDay $weekday,
        public int $period,
        public ?string $classShortName,
    ) {
    }

    public function equals(self $other): bool
    {
        return $this->untisLessonId === $other->untisLessonId
            && $this->weekday === $other->weekday
            && $this->period === $other->period
            && $this->classShortName === $other->classShortName;
    }

    public function toHash(): string
    {
        return implode(':', [
            $this->untisLessonId,
            $this->weekday->value,
            $this->period,
            $this->classShortName ?? '-',
        ]);
    }
}
