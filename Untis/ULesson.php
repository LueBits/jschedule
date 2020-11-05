<?php
namespace Lenne\Untis;

require_once 'Untis/UTeacher.php';
require_once 'Untis/UClass.php';
include_once 'Untis/WeekDay.php';

class ULesson {
  public string $teacherToken = "";
  public int $weekDay = WeekDay::Monday; //1=Mo, 2=Di .. 7=So; TODO create enum for it
  public int $classHour = 0;
  public string $subjectToken = "";
  public string $roomToken = "";
  public int $lessonCode = 0;
  public string $classToken = "";
  public string $weekCode = "";
  public array $weeks;

  function __construct() {
      
  }

  public function getKey(int $week) : string {
    $result = "$week-$this->weekDay-$this->classHour-$this->classToken";
    return $result;
  }

  public function readLine(string $line) : bool {
    if (empty($line)) {
      return false;
    }
    $words = explode("\t", $line);
    $this->teacherToken = $words[0];
    $this->weekDay = $words[1];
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

  private function getWeeks(string $weekCode) : array {
    $parts = str_split($weekCode);
    $result = array();
    for ($i = 1; $i <= 53; $i++) {
      if ($parts[$i-1]=='-') continue;
      $result[$i] = $parts[$i-1];
    }
    return $result;
  }

}
?>