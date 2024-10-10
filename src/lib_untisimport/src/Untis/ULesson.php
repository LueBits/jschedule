<?php

namespace Lenne\Untis\Import\Untis;

class ULesson
{
  public string $teacherToken = '';
  public WeekDay $weekDay = WeekDay::Monday; //1=Mo, 2=Di .. 7=So
  public int $classHour = 0;
  public string $subjectToken = '';
  public string $roomToken = '';
  public int $lessonCode = 0;
  public string $classToken = '';
  public string $weekCode = '';
  public array $weeks;

  public function __construct(string $subjectToken = '')
  {
    $this->subjectToken = $subjectToken ?? '';
  }

  public function getClassKey(int $week): string
  {
    return "{$week}-{$this->weekDay->value}-{$this->classHour}-{$this->classToken}";
  }

  public function getTeacherKey(int $week): string
  {
    return "{$week}-{$this->weekDay->value}-{$this->classHour}-{$this->teacherToken}";
  }

  public function getTeacherClassKey(int $week): string
  {
    return "{$week}-{$this->weekDay->value}-{$this->classHour}-{$this->teacherToken}-{$this->classToken}";
  }

  public function readLine(string $line): bool
  {
    if (empty($line)) {
      return false;
    }
    $words = explode("\t", $line);
    if (count($words) < 9) {
      return false;
    }
    $this->teacherToken = $words[0];
    $this->weekDay = WeekDay::from(intval($words[1]));
    $this->classHour = $words[2];
    $this->subjectToken = $words[3];
    $this->roomToken = $words[4];
    $this->lessonCode = $words[5];  //internal 0 if not regular
    // $word[6] not used
    $this->classToken = $words[7];
    $this->weekCode = $words[8];
    $this->weeks = $this->getWeeks($words[8]);
    return true;
  }

  public function isValid(): bool
  {
    return !(empty($this->teacherToken) && empty($this->subjectToken) && empty($this->roomToken));
  }

  public function getLessonValue(int $week): string
  {
    return $this->weeks[$week];
  }

  private function getWeeks(string $weekCode): array
  {
    $parts = str_split($weekCode);
    $result = array();
    for ($i = 1; $i <= 53; $i++) {
      if ($parts[$i - 1] == '-') {
        continue;
      }
      $result[$i] = $parts[$i - 1];
    }
    return $result;
  }
}
