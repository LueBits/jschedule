<?php
namespace Lenne\Untis\Import\Untis;

class USupervision
{
  public string $date = '';
  public int $hour = 0;
  public string $corridorToken = '';
  public string $teacherToken = '';
  public string $subTeacherToken = '';
  public int $mode = 0; // 0 => regular, 1 => substitution, 2 => cancel

  public function __construct(string $corridorToken = '', string $teacherToken = '', int $hour = 0)
  {
    $this->corridorToken = $corridorToken ?? '';
    $this->teacherToken = $teacherToken ?? '';
    $this->hour = $hour;
  }

  public function readLine(string $line): bool
  {
    if (empty($line)) {
      return false;
    }
    
    $words = explode("\t", $line);
    if (count($words)<6) {
      return false;
    }

    $this->date = $words[0];
    $this->hour = $words[1];
    $this->corridorToken = $words[2];
    $this->teacherToken = $words[3];
    $this->subTeacherToken = $words[4];
    $this->mode = $words[5];
    return true;
  }

  public function assign(USupervision $other): void
  {
    $this->hour = $other->hour;
    $this->date = $other->date ?? $this->date;
    $this->corridorToken = $other->corridorToken ?? $this->corridorToken;
    $this->teacherToken = $other->teacherToken ?? $this->teacherToken;
    $this->subTeacherToken = $other->subTeacherToken ?? $this->subTeacherToken;
    $this->mode = $other->mode;
  }
}
