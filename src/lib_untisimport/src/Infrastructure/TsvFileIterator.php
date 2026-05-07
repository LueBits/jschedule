<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Infrastructure;

final class TsvFileIterator implements \Iterator
{
    private $handle;
    private ?string $currentLine = null;
    private int $key = 0;

    public function __construct(
        private readonly string $filePath,
        private readonly string $encoding = 'CP1252'
    ) {
        $this->handle = fopen($filePath, 'r');
    }

    public function current(): mixed
    {
        return $this->convert($this->currentLine);
    }

    public function next(): void
    {
        $this->currentLine = fgets($this->handle);
        $this->key++;
    }

    public function key(): mixed
    {
        return $this->key;
    }

    public function valid(): bool
    {
        return $this->currentLine !== false && $this->currentLine !== null;
    }

    public function rewind(): void
    {
        rewind($this->handle);
        $this->currentLine = fgets($this->handle);
        $this->key = 0;
    }

    public function __destruct()
    {
        if (is_resource($this->handle)) {
            fclose($this->handle);
        }
    }

    private function convert(?string $line): ?string
    {
        if ($line === null || $line === false) {
            return null;
        }

        return mb_convert_encoding(trim($line), 'UTF-8', $this->encoding);
    }
}
