<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Import;

defined('_JEXEC') or die;

use DateTimeImmutable;

final readonly class Supervision
{
    public function __construct(
        public string $identity,

        public DateTimeImmutable $date,
        public int $period,

        public string $teacherShortName,
        public ?string $substituteTeacherShortName,

        public ?string $corridorShortName,
    ) {}
}
