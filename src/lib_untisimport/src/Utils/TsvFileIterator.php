<?php

namespace Lenne\Untis\Import\Utils;

use Exception;

class TsvFileIterator implements \Iterator
{
  private int $position = 0;
  private array $lines;

  public function __construct(string $file_path, string $encoding = "CP1252")
  {
    $this->lines = $this->readFile($file_path, $encoding);
  }

  private function readFile(string $file_path, $encoding): array
  {
    if (!filesize($file_path)) {
      return [];
    }

    $contents = "";
    try {
      $file = fopen($file_path, "r");
      if ($file) {
        $contents = fread($file, filesize($file_path));
        fclose($file);
      }
    } catch (Exception $ex) {
      $contents = "";
    }

    $contents = mb_convert_encoding($contents, "UTF8", $encoding);
    if (strpos($contents, "\r\n")) {
      return explode("\r\n", $contents);
    } else {
      return explode("\n", $contents);
    }
  }

  public function current(): mixed
  {
    return $this->lines[$this->position];
  }

  public function key(): mixed
  {
    return $this->position;
  }

  public function next(): void
  {
    ++$this->position;
  }
  public function rewind(): void
  {
    $this->position = 0;
  }
  public function valid(): bool
  {
    return isset($this->lines[$this->position]);
  }
}
