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

final class ClassLabelFormatter
{
    /**
     * @param string[] $classes
     */
    public function format(array $classes): string
    {
        $classes = array_values(array_unique($classes));

        sort($classes);

        if ($classes === []) {
            return '';
        }

        if (count($classes) === 1) {
            return $classes[0];
        }

        /**
         * Gleicher Präfix?
         *
         * 7/1
         * 7/2
         * 7/3
         */
        $prefixes = [];

        foreach ($classes as $class) {

            $parts = explode('/', $class);

            $prefixes[] = $parts[0] ?? '';
        }

        $prefixes = array_unique($prefixes);

        /**
         * Unterschiedliche Klassenstufen
         */
        if (count($prefixes) !== 1) {
            return implode(', ', $classes);
        }

        return sprintf(
            '%s-%s',
            $classes[0],
            $classes[array_key_last($classes)]
        );
    }
}