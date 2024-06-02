<?php

namespace Lenne\Untis\Import\Schedule;

use Lenne\Untis\Import\Untis\SubstitutionType;
use Lenne\Untis\Import\Untis\UCorridor;
use Lenne\Untis\Import\Untis\USupervision;
use Lenne\Untis\Import\Untis\UTeacher;
use ValueError;

class Supervision
{
    public \DateTime $date;
    public int $hour = 0;
    public UTeacher $teacher;
    public UTeacher $subTeacher;
    public UCorridor $corridor;
    public SubstitutionType $mode = SubstitutionType::Regular;   // 1 => substitution; 2 => cancel

    public function __construct()
    {
        $this->date       = new \DateTime();
        $this->teacher    = new UTeacher();
        $this->subTeacher = new UTeacher();
        $this->corridor   = new UCorridor();
        $this->mode       = SubstitutionType::Substitution;
    }

    public function assignSupervision(USupervision &$value)
    {
        $this->setDate($value->date);
        $this->hour       = $value->hour;
        $this->teacher    = new UTeacher($value->teacherToken);
        $this->subTeacher = new UTeacher($value->subTeacherToken);
        $this->corridor   = new UCorridor($value->corridorToken);
        $this->mode       = $value->mode;
    }

    private function setDate(string $date)
    {
        if ($date) {
            $svDate = \DateTime::createFromFormat('Ymd', $date);
            if ($svDate) {
                $this->date = $svDate->setTime(0, 0, 0, 0);
            } else {
                throw new ValueError("Unknown date format!");
            }
        } else {
            throw new ValueError("Unknown date!");
        }
    }
}
