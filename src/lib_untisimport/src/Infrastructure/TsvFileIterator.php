<?php

/**
 * @package     JSchedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Infrastructure;

/**
 * @implements \Iterator<int, string>
 */
final class TsvFileIterator implements \Iterator
{
    /** @var resource */
    private $handle;

    private ?string $currentLine = null;

    private int $key = 0;

    public function __construct(
        string $filePath,
        private readonly string $encoding = 'CP1252'
    ) {
        $this->handle = fopen($filePath, 'r');

        if ($this->handle === false) {
            throw new \RuntimeException(
                sprintf(
                    'Could not open TSV file "%s".',
                    $filePath
                )
            );
        }
    }

    public function current(): ?string
    {
        return $this->convert($this->currentLine);
    }

    public function next(): void
    {
        do {
            $line = fgets($this->handle);
            $this->currentLine = $line === false ? null : $line;
        } while (
            $this->currentLine !== null && $this->currentLine === ''
        );

        $this->key++;
    }

    public function key(): int
    {
        return $this->key;
    }

    public function valid(): bool
    {
        return $this->currentLine !== null;
    }

    public function rewind(): void
    {
        rewind($this->handle);

        $this->key = 0;

        $this->next();
    }

    public function __destruct()
    {
        if (is_resource($this->handle)) {
            fclose($this->handle);
        }
    }

    private function convert(?string $line): ?string
    {
        if ($line === null) {
            return null;
        }
        return mb_convert_encoding($line, 'UTF-8', $this->encoding);
    }
}
