<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Application\Policy;

final readonly class ImportPolicy
{
    public function __construct(
        public bool $protectPast,
        public int $offsetDays,
        public bool $forceOverwrite = false,
    ) {}
}
