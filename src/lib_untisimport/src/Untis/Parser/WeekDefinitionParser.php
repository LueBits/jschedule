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

use DateTimeImmutable;
use LueBits\UntisImport\Untis\DTO\WeekDefinition;

final class WeekDefinitionParser
{
    public function parseLine(string $line): WeekDefinition
    {
        if (trim($line) === '') {
            throw new \InvalidArgumentException(
                'Date line must not be empty.'
            );
        }

        $columns = explode("\t", $line);

        if (count($columns) < 4) {
            throw new \InvalidArgumentException(
                'Invalid date line: expected 4 columns.'
            );
        }

        $date = DateTimeImmutable::createFromFormat(
            'Ymd',
            trim($columns[2])
        );

        if ($date === false) {
            throw new \InvalidArgumentException(
                sprintf(
                    'Invalid UNTIS date "%s".',
                    $columns[2]
                )
            );
        }

        return new WeekDefinition(
            calendarWeek: (int) trim($columns[0]),
            displayDate: trim($columns[1]),
            weekStartDate: $date,
            schoolWeek: (int) trim($columns[3]),
        );
    }
}
