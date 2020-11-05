<?php
namespace Lenne\Untis;

class UTeacher {
  public string $token = "";
  public string $lastName = "";
  public string $firstName = "";

  function __construct() {
      
  }

  public function readLine(string $line) : bool {
    if (empty($line)) {
      return false;
    }
    $words = explode("\t", $line);
    $this->token = $words[0];
    $this->lastName = $words[1];
    $this->firstName = $words[3];
    return true;
  }
}
?>