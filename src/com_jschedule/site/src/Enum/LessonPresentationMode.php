<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\Enum;

defined('_JEXEC') or die;

enum LessonPresentationMode: string
{
    case SINGLE = 'single';

    case CONFIGURED_GROUPS = 'configured_groups';

    case AUTO_MERGE = 'auto_merge';
}
