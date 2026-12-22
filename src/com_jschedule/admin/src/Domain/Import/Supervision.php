<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Domain\Import;

defined('_JEXEC') or die;

use DateTimeImmutable;

final readonly class Supervision
{
    public function __construct(
        public string $identity,

        public DateTimeImmutable $date,
        public int $period,

        public ?string $teacherShortName,
        public ?string $substituteTeacherShortName,

        public ?string $corridorShortName,
    ) {}

    public function toArray(): array
    {
        return [
            'identity'                 => $this->identity,
            'date'                     => $this->date->format('Y-m-d'),
            'period'                   => $this->period,
            'teacher_shortname'        => $this->teacherShortName,
            'sub_teacher_shortname'    => $this->substituteTeacherShortName,
            'corridor_shortname'       => $this->corridorShortName,
        ];
    }
}
