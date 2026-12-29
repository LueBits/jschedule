<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\DTO;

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
