<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Parser;

final class TwoColumnParser
{
    /**
     * @template T
     * @param callable(string $short, string $name): T $factory
     * @return T
     */
    public function parseLine(string $line, callable $factory): mixed
    {
        if (trim($line) === '') {
            throw new \InvalidArgumentException('Line cannot be empty.');
        }

        $columns = explode("\t", $line);

        if (count($columns) < 2) {
            throw new \InvalidArgumentException(
                'Line must contain at least 2 tab separated columns.'
            );
        }

        $short = trim($columns[0]);
        $name = trim($columns[1]);

        if ($short === '') {
            throw new \InvalidArgumentException('Short name cannot be empty.');
        }

        return $factory($short, $name);
    }
}
