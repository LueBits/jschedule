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

defined('_JEXEC') or die;

final class PeriodLabelFormatter
{
    /**
     * @param int[] $periods
     */
    public function format(array $periods): string
    {
        $periods = array_values(array_unique($periods));

        sort($periods);

        if ($periods === []) {
            return '';
        }

        /**
         * Einzelstunde
         */
        if (count($periods) === 1) {
            return (string) $periods[0];
        }

        /**
         * Benachbarte Stunden
         *
         * [1,2,3]
         * =>
         * 1-3
         */
        if ($this->isSequential($periods)) {
            return sprintf(
                '%d-%d',
                $periods[0],
                $periods[array_key_last($periods)]
            );
        }

        /**
         * Nicht zusammenhängend
         *
         * [1,2,4]
         * =>
         * 1/2/4
         */
        return implode('/', $periods);
    }

    /**
     * @param int[] $periods
     */
    private function isSequential(array $periods): bool
    {
        $count = count($periods);

        if ($count <= 1) {
            return true;
        }

        for ($i = 1; $i < $count; $i++) {

            if ($periods[$i] !== $periods[$i - 1] + 1) {
                return false;
            }
        }

        return true;
    }
}