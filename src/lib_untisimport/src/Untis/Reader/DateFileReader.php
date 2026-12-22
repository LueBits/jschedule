<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Reader;

final readonly class DateFileReader
{
    /**
     * Liest die erste Zeile der date.txt und gibt
     * Jahr + Kalenderwoche zurück.
     *
     * Beispiel:
     * [
     *     'year' => 2024,
     *     'calendarWeek' => 36,
     * ]
     */
    public function read(string $directory): array
    {
        $file = rtrim($directory, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . 'date.txt';

        if (!is_file($file)) {
            throw new \RuntimeException(
                sprintf('date.txt not found: %s', $file)
            );
        }

        $handle = fopen($file, 'rb');

        if ($handle === false) {
            throw new \RuntimeException(
                sprintf('Unable to open file: %s', $file)
            );
        }

        $line = fgets($handle);

        fclose($handle);

        if ($line === false) {
            throw new \RuntimeException(
                'date.txt is empty.'
            );
        }

        $columns = preg_split('/\s+/', trim($line));

        if ($columns === false || count($columns) < 3) {
            throw new \RuntimeException(
                'Invalid date.txt format.'
            );
        }

        $calendarWeek = (int) $columns[0];
        $date = $columns[2];

        if (!preg_match('/^\d{8}$/', $date)) {
            throw new \RuntimeException(
                'Invalid date format in date.txt.'
            );
        }

        $year = (int) substr($date, 0, 4);

        return [
            'year' => $year,
            'calendarWeek' => $calendarWeek,
        ];
    }
}