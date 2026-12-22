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

use LueBits\UntisImport\Untis\DTO\Teacher;

final class TeacherParser
{
    public function parseLine(string $line): Teacher
    {
        if (trim($line) === '') {
            throw new \InvalidArgumentException('Teacher line cannot be empty.');
        }

        $columns = explode("\t", $line);

        if (count($columns) < 4) {
            throw new \InvalidArgumentException(
                'Teacher line must contain at least 3 tab separated columns.'
            );
        }

        $short = trim($columns[0]);
        $last = trim($columns[1]);
        $first = trim($columns[3]);

        if ($short === '') {
            throw new \InvalidArgumentException('Short name cannot be empty.');
        }

        return new Teacher(
            shortName: $short,
            firstName: $first,
            lastName: $last
        );
    }
}
