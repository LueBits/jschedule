<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts;

defined('_JEXEC') or die;

use LueBits\Component\JSchedule\Administrator\Domain\Entity\ImportLog;

interface ImportLogRepositoryInterface
{
    public function save(ImportLog $importLog): int;
}
