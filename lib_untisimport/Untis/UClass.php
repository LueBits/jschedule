<?php
namespace Untisimport\Untis;

class UClass 
{
  public string $token = "";
  public string $name = "";

  public function readLine(string $line) : bool {
    if (empty($line)) {
      return false;
    }
    $words = explode("\t", $line);
    $this->token = $words[0];
    $this->name = $words[1];
    return true;
  }
}
?>