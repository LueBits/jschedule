<?php

namespace Lenne\Untis\Import\Untis;

class UTeacher
{
  public string $token = '';
  public string $firstName = '';
  public string $lastName = '';

  public function __construct(string $token = '', string $firstName = null, string $lastName = null)
  {
    $this->token = $token ?? '';
    $this->firstName = $firstName ?? '';
    $this->lastName = $lastName ?? '';
  }

  public function getFullName()
  {
    $first = $this->firstName ?? '';
    $last  = $this->lastName ?? '';
    return trim("{$first} {$last}");
  }

  public function readLine(string $line): bool
  {
    if (empty($line)) {
      return false;
    }

    $words = explode("\t", $line);
    if (count($words) < 4) {
      return false;
    }

    $this->token      = $words[0];
    $this->lastName   = $words[1];
    $this->firstName  = $words[3];
    return true;
  }

  public function assign(UTeacher $other): void
  {
    $this->token      = $other->token ?? $this->token ?? '';
    $this->firstName  = $other->firstName ?? $this->firstName ?? '';
    $this->lastName   = $other->lastName ?? $this->lastName ?? '';
  }
}
