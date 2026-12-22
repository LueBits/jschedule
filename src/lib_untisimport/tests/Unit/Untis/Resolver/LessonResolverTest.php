<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Tests\Unit\Untis\Resolver;

use PHPUnit\Framework\TestCase;
use LueBits\UntisImport\Untis\Resolver\LessonResolver;
use LueBits\UntisImport\Untis\Resolver\Lookup\TeacherLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\RoomLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\SubjectLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\SchoolClassLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\TimeSlotLookup;
use LueBits\UntisImport\Untis\DTO\Lesson;
use LueBits\UntisImport\Untis\DTO\Teacher;
use LueBits\UntisImport\Untis\DTO\Room;
use LueBits\UntisImport\Untis\DTO\Subject;
use LueBits\UntisImport\Untis\DTO\SchoolClass;
use LueBits\UntisImport\Untis\DTO\TimeSlot;
use LueBits\UntisImport\Untis\Enum\Weekday;
use LueBits\UntisImport\Untis\ValueObject\WeekPattern;
use LueBits\UntisImport\Untis\ValueObject\UntisTime;

class LessonResolverTest extends TestCase
{
    private LessonResolver $resolver;
    private TeacherLookup $teacherLookup;
    private RoomLookup $roomLookup;
    private SubjectLookup $subjectLookup;
    private SchoolClassLookup $classLookup;
    private TimeSlotLookup $timeSlotLookup;

    protected function setUp(): void
    {
        // Create test data
        $teachers = [
            new Teacher('MUL', 'Max', 'Mustermann'),
            new Teacher('SMI', 'Sarah', 'Smith'),
        ];

        $rooms = [
            new Room('101', 'Room 101'),
            new Room('102', 'Room 102'),
            new Room('103', 'Room 103'),
            new Room('205', 'Gym Hall'),
        ];

        $subjects = [
            new Subject('MA', 'Mathematics'),
            new Subject('EN', 'English'),
            new Subject('DE', 'German'),
            new Subject('SP', 'Sports'),
        ];

        $classes = [
            new SchoolClass('5A', 'Class 5A'),
            new SchoolClass('6B', 'Class 6B'),
            new SchoolClass('7C', 'Class 7C'),
            new SchoolClass('8A', 'Class 8A'),
        ];

        $timeSlots = [
            new TimeSlot(
                weekday: Weekday::Monday,
                lessonCount: 45,
                periodNumber: 1,
                startTime: UntisTime::fromString('0845'),
                endTime: UntisTime::fromString('0930'),
            ),
            new TimeSlot(
                weekday: Weekday::Tuesday,
                lessonCount: 45,
                periodNumber: 2,
                startTime: UntisTime::fromString('0930'),
                endTime: UntisTime::fromString('1015'),
            ),
            new TimeSlot(
                weekday: Weekday::Wednesday,
                lessonCount: 45,
                periodNumber: 3,
                startTime: UntisTime::fromString('1015'),
                endTime: UntisTime::fromString('1100'),
            ),
            new TimeSlot(
                weekday: Weekday::Friday,
                lessonCount: 45,
                periodNumber: 5,
                startTime: UntisTime::fromString('1300'),
                endTime: UntisTime::fromString('1345'),
            ),
        ];

        $this->teacherLookup = new TeacherLookup($teachers);
        $this->roomLookup = new RoomLookup($rooms);
        $this->subjectLookup = new SubjectLookup($subjects);
        $this->classLookup = new SchoolClassLookup($classes);
        $this->timeSlotLookup = new TimeSlotLookup($timeSlots);

        $this->resolver = new LessonResolver(
            $this->teacherLookup,
            $this->roomLookup,
            $this->subjectLookup,
            $this->classLookup,
            $this->timeSlotLookup,
        );
    }

    public function testResolvesLessonWithAllLookups(): void
    {
        // Create test data
        $teacher = new Teacher('MUL', 'Max', 'Mustermann');
        $room = new Room('101', 'Room 101');
        $subject = new Subject('MA', 'Mathematics');
        $class = new SchoolClass('5A', 'Class 5A');
        $timeSlot = new TimeSlot(
            weekday: Weekday::Monday,
            lessonCount: 45,
            periodNumber: 1,
            startTime: UntisTime::fromString('0845'),
            endTime: UntisTime::fromString('0930'),
        );

        $lesson = new Lesson(
            teacherShortName: 'MUL',
            weekday: Weekday::Monday,
            period: 1,
            subjectShortName: 'MA',
            roomShortName: '101',
            untisLessonId: 42,
            classShortName: '5A',
            weekPattern: new WeekPattern('111111'),
            couplingId: 0,
        );

        // Execute
        $resolvedLesson = $this->resolver->resolve($lesson);

        // Verify
        $this->assertSame($lesson, $resolvedLesson->rawLesson);
        $this->assertEquals($teacher->shortName, $resolvedLesson->teacher->shortName);
        $this->assertEquals($teacher->firstName, $resolvedLesson->teacher->firstName);
        $this->assertEquals($teacher->lastName, $resolvedLesson->teacher->lastName);
        $this->assertEquals($room->shortName, $resolvedLesson->room->shortName);
        $this->assertEquals($subject->shortName, $resolvedLesson->subject->shortName);
        $this->assertEquals($class->shortName, $resolvedLesson->class->shortName);
        $this->assertEquals($timeSlot->weekday, $resolvedLesson->timeSlot->weekday);
        $this->assertEquals($timeSlot->periodNumber, $resolvedLesson->timeSlot->periodNumber);
    }

    public function testResolveCallesTeacherLookupWithCorrectShortName(): void
    {
        $lesson = new Lesson(
            teacherShortName: 'SMI',
            weekday: Weekday::Tuesday,
            period: 2,
            subjectShortName: 'EN',
            roomShortName: '102',
            untisLessonId: 99,
            classShortName: '6B',
            weekPattern: new WeekPattern('111111'),
            couplingId: 0,
        );

        $resolvedLesson = $this->resolver->resolve($lesson);

        $this->assertEquals('SMI', $resolvedLesson->teacher->shortName);
        $this->assertEquals('Sarah', $resolvedLesson->teacher->firstName);
        $this->assertEquals('Smith', $resolvedLesson->teacher->lastName);
    }

    public function testResolveCallsTimeSlotLookupWithWeekdayAndPeriod(): void
    {
        $lesson = new Lesson(
            teacherShortName: 'MUL',
            weekday: Weekday::Friday,
            period: 5,
            subjectShortName: 'DE',
            roomShortName: '103',
            untisLessonId: 200,
            classShortName: '7C',
            weekPattern: new WeekPattern('111111'),
            couplingId: 0,
        );

        $resolvedLesson = $this->resolver->resolve($lesson);

        $this->assertEquals(Weekday::Friday, $resolvedLesson->timeSlot->weekday);
        $this->assertEquals(5, $resolvedLesson->timeSlot->periodNumber);
    }

    public function testResolveWithDifferentRoomShortNames(): void
    {
        $lesson = new Lesson(
            teacherShortName: 'MUL',
            weekday: Weekday::Wednesday,
            period: 3,
            subjectShortName: 'SP',
            roomShortName: '205',
            untisLessonId: 150,
            classShortName: '8A',
            weekPattern: new WeekPattern('101010'),
            couplingId: 5,
        );

        $resolvedLesson = $this->resolver->resolve($lesson);

        $this->assertEquals('205', $resolvedLesson->room->shortName);
        $this->assertEquals('Gym Hall', $resolvedLesson->room->longName);
    }
}
