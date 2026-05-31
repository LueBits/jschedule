<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\DTO;

defined('_JEXEC') or die;

final readonly class PresentedSupervision
{
    public function __construct(
        public int $id,
        public string $date,
        public int $period,
        public string $periodLabel,

        public ?string $teacher,
        public ?string $subTeacher,
        public ?string $corridor,
    ) {}
}
