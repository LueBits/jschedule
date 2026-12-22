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

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;

final class PolicyFactory
{
    public function createImportPolicy(
        bool $forceOverwrite = false
    ): ImportPolicy {
        $params = ComponentHelper::getParams('com_jschedule');

        return new ImportPolicy(
            protectPast: (bool) $params->get('protect_past', true),
            offsetDays: (int) $params->get('past_protection_offset_days', 0),
            forceOverwrite: $forceOverwrite,
        );
    }
}
