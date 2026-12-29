<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Domain\Entity;

defined('_JEXEC') or die;

enum ImportStatus: string
{
    case RUNNING = 'running';
    case SUCCESS = 'success';
    case FAILED = 'failed';
    case WARNING = 'warning';
}
