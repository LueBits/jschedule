<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\Service\Formatter;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Language\Text;

final class SupervisionPeriodFormatter
{
    /**
     * @var array<int,string>|null
     */
    private ?array $mapping = null;

    public function format(int $period): string
    {
        return $this->getMapping()[$period]
            ?? sprintf(
                Text::_('COM_JSCHEDULE_SUPERVISION_PERIOD_FALLBACK'),
                $period
            );
    }

    /**
     * @return array<int,string>
     */
    private function getMapping(): array
    {
        if ($this->mapping !== null) {
            return $this->mapping;
        }

        $params = ComponentHelper::getParams('com_jschedule');

        $raw = (string) $params->get(
            'supervision_period_mapping',
            ''
        );

        $mapping = [];

        foreach (preg_split('/\R/', $raw) ?: [] as $line) {
            $line = trim($line);

            if ($line === '' || !str_contains($line, '=')) {
                continue;
            }

            [$period, $label] = explode('=', $line, 2);

            $mapping[(int) trim($period)] = trim($label);
        }

        return $this->mapping = $mapping;
    }
}
