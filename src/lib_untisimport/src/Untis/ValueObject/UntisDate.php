<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Model;

class UDate
{
  public int $week = 0;
  public string $dmDate = '';
  public string $date = '';
  public int $schoolWeek = 0;

  public function readLine(string $line): bool
  {
    if (empty($line)) {
      return false;
    }
    $words = explode("\t", $line);
    if (count($words) < 4) {
      return false;
    }
    $this->week = intval($words[0]);
    $this->dmDate = $words[1];
    $this->date = $words[2];
    $this->schoolWeek = intval($words[3]);
    return true;
  }
}
