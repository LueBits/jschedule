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

final class MergeResult
{
    public function __construct(
        public readonly int $insertedRows,
        public readonly int $updatedRows,
    ) {}

    public function total(): int
    {
        return $this->insertedRows + $this->updatedRows;
    }
}
