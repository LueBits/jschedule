<?php
namespace Lenne\Utils;

class TsvFileIterator implements \Iterator {

    private int $position = 0;
    //private int $count = -1;
    private array $lines;

    function __construct(string $file_path) {
      $this->lines = $this->readFile($file_path);
      //$this->count = count($this->lines);      
    }

    private function readFile(string $file_path) : array {
        $file = fopen($file_path, "r") or die("Unable to open file!");
        if (FALSE === $file) {
          exit;
        }
        $contents = fread($file, filesize($file_path));
        fclose($file);
        $contents = iconv("ISO-8859-1", "UTF-8", $contents);
        return explode("\r\n", $contents);
    }

     public function current (  ) {
       return $this->lines[$this->position];
    }
    public function key (  ) {
      return $this->position;
    }

    public function next (  ) : void {
      ++$this->position;
    }
    public function rewind (  ) : void {
      $this->position = 0;
    }
    public function valid (  ) : bool {
      return isset($this->lines[$this->position]);
    }
}
?>

