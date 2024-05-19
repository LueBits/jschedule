<?php
namespace Lenne\Untis\Import\Untis;

class UCorridor
{
  public string $token = '';
  public string $name = '';

  public function __construct(string $token = '', string $name = null)
  {
    $this->token = $token ?? '';
    $this->name = $name ?? '';
  }

  public function readLine(string $line): bool
  {
    if (empty($line)) {
      return false;
    }
    
    $words = explode("\t", $line);
    if (count($words)<2) {
      return false;
    }

    $this->token  = $words[0];
    $this->name   = $words[1];
    return true;
  }

  public function assign(UCorridor $other): void
  {
    $this->token = $other->token ?? $this->token;
    $this->name = $other->name ?? $this->name;
  }
}
