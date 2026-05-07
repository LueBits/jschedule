<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Parser;

final class TwoColumnParser
{
    /**
     * @template T
     * @param callable(string $short, string $name): T $factory
     * @return T
     */
    public function parseLine(string $line, callable $factory): mixed
    {
        $line = trim($line);

        if ($line === '') {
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
