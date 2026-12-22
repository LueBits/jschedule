<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Reader;

use Generator;
use Lenne\UntisImport\Infrastructure\TsvFileIterator;
use Lenne\UntisImport\Untis\DTO\Corridor;
use Lenne\UntisImport\Untis\DTO\Lesson;
use Lenne\UntisImport\Untis\DTO\Room;
use Lenne\UntisImport\Untis\DTO\SchoolClass;
use Lenne\UntisImport\Untis\DTO\Subject;
use Lenne\UntisImport\Untis\DTO\Supervision;
use Lenne\UntisImport\Untis\DTO\Teacher;
use Lenne\UntisImport\Untis\DTO\TimeSlot;
use Lenne\UntisImport\Untis\DTO\WeekDefinition;
use Lenne\UntisImport\Untis\Parser\SchoolClassParser;
use Lenne\UntisImport\Untis\Parser\CorridorParser;
use Lenne\UntisImport\Untis\Parser\LessonParser;
use Lenne\UntisImport\Untis\Parser\RoomParser;
use Lenne\UntisImport\Untis\Parser\SubjectParser;
use Lenne\UntisImport\Untis\Parser\SupervisionParser;
use Lenne\UntisImport\Untis\Parser\TeacherParser;
use Lenne\UntisImport\Untis\Parser\WeekDefinitionParser;
use Lenne\UntisImport\Untis\Parser\TimeSlotParser;

final readonly class UntisReader
{
    private const CLASS_FILE = 'class.txt';
    private const CORRIDOR_FILE = 'corridor.txt';
    private const DATE_FILE = 'date.txt';
    private const LESSON_FILE = 'lesson.txt';
    private const ROOM_FILE = 'room.txt';
    private const SUBJECT_FILE = 'subject.txt';
    private const SUPERVISION_FILE = 'supervision.txt';
    private const TEACHER_FILE = 'teacher.txt';
    private const TIME_FILE = 'time.txt';

    public function __construct(
        private string $directory,
        private SchoolClassParser $classParser,
        private CorridorParser $corridorParser,
        private WeekDefinitionParser $dateParser,
        private LessonParser $lessonParser,
        private RoomParser $roomParser,
        private SubjectParser $subjectParser,
        private SupervisionParser $supervisionParser,
        private TeacherParser $teacherParser,
        private TimeSlotParser $timeParser,
        private string $encoding='cp1252',
    ) {}

    /**
     * @return \Generator<int, SchoolClass>
     */
    public function readClasses(): Generator
    {
        $iter = new TsvFileIterator($this->directory . DIRECTORY_SEPARATOR . SELf::CLASS_FILE, $this->encoding);
        foreach ($iter as $line) {
            yield $this->classParser->parseLine($line);
        }
    }

    /**
     * @return \Generator<int, Corridor>
     */
    public function readCorridors(): Generator
    {
        $iter = new TsvFileIterator($this->directory . DIRECTORY_SEPARATOR . SELf::CORRIDOR_FILE, $this->encoding);
        foreach ($iter as $line) {
            yield $this->corridorParser->parseLine($line);
        }
    }

    /**
     * @return \Generator<int, WeekDefinition>
     */
    public function readDates(): Generator
    {
        $iter = new TsvFileIterator($this->directory . DIRECTORY_SEPARATOR . SELf::DATE_FILE, $this->encoding);
        foreach ($iter as $line) {
            yield $this->dateParser->parseLine($line);
        }
    }

    /**
     * @return \Generator<int, Lesson>
     */
    public function readLessons(): Generator
    {
        $iter = new TsvFileIterator($this->directory . DIRECTORY_SEPARATOR . SELf::LESSON_FILE, $this->encoding);
        foreach ($iter as $line) {
            yield $this->lessonParser->parseLine($line);
        }
    }

    /**
     * @return \Generator<int, Room>
     */
    public function readRooms(): Generator
    {
        $iter = new TsvFileIterator($this->directory . DIRECTORY_SEPARATOR . SELf::ROOM_FILE, $this->encoding);
        foreach ($iter as $line) {
            yield $this->roomParser->parseLine($line);
        }
    }

    /**
     * @return \Generator<int, Subject>
     */
    public function readSubjects(): Generator
    {
        $iter = new TsvFileIterator($this->directory . DIRECTORY_SEPARATOR . SELf::SUBJECT_FILE, $this->encoding);
        foreach ($iter as $line) {
            yield $this->subjectParser->parseLine($line);
        }
    }

    /**
     * @return \Generator<int, Supervision>
     */
    public function readSupervisions(): Generator
    {
        $iter = new TsvFileIterator($this->directory . DIRECTORY_SEPARATOR . SELf::SUPERVISION_FILE, $this->encoding);
        foreach ($iter as $line) {
            yield $this->supervisionParser->parseLine($line);
        }
    }

    /**
     * @return \Generator<int, Teacher>
     */
    public function readTeachers(): Generator
    {
        $iter = new TsvFileIterator($this->directory . DIRECTORY_SEPARATOR . SELf::TEACHER_FILE, $this->encoding);
        foreach ($iter as $line) {
            yield $this->teacherParser->parseLine($line);
        }
    }

    /**
     * @return \Generator<int, TimeSlot>
     */
    public function readTimes(): Generator
    {
        $iter = new TsvFileIterator($this->directory . DIRECTORY_SEPARATOR . SELf::TIME_FILE, $this->encoding);
        foreach ($iter as $line) {
            yield $this->timeParser->parseLine($line);
        }
    }
}
