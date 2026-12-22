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
use LueBits\UntisImport\Untis\Resolver\SupervisionResolver;
use LueBits\UntisImport\Untis\Resolver\Lookup\TeacherLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\CorridorLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\TimeSlotLookup;
use LueBits\UntisImport\Untis\DTO\Supervision;
use LueBits\UntisImport\Untis\DTO\ResolvedSupervision;
use LueBits\UntisImport\Untis\DTO\Teacher;
use LueBits\UntisImport\Untis\DTO\Corridor;
use LueBits\UntisImport\Untis\DTO\TimeSlot;
use LueBits\UntisImport\Untis\Enum\Weekday;
use LueBits\UntisImport\Untis\Enum\SubstitutionType;
use LueBits\UntisImport\Untis\ValueObject\SupervisionIdentity;
use LueBits\UntisImport\Untis\ValueObject\UntisTime;
use DateTimeImmutable;

class SupervisionResolverTest extends TestCase
{
    private SupervisionResolver $resolver;
    private TeacherLookup $teacherLookup;
    private CorridorLookup $corridorLookup;
    private TimeSlotLookup $timeSlotLookup;

    protected function setUp(): void
    {
        // Create test data
        $teachers = [
            new Teacher('MUL', 'Max', 'Mustermann'),
            new Teacher('SMI', 'Sarah', 'Smith'),
            new Teacher('BRO', 'Bob', 'Brown'),
        ];

        $corridors = [
            new Corridor('A', 'Corridor A'),
            new Corridor('B', 'Corridor B'),
            new Corridor('C', 'Corridor C'),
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
        $this->corridorLookup = new CorridorLookup($corridors);
        $this->timeSlotLookup = new TimeSlotLookup($timeSlots);

        $this->resolver = new SupervisionResolver(
            $this->teacherLookup,
            $this->corridorLookup,
            $this->timeSlotLookup,
        );
    }

    public function testResolvesSupervisionWithAllFields(): void
    {
        $supervision = new Supervision(
            weekday: Weekday::Monday,
            date: null,
            period: 1,
            corridorShortName: 'A',
            teacherShortName: 'MUL',
            substituteTeacherShortName: null,
            type: SubstitutionType::BasePlan,
        );

        $resolvedSupervision = $this->resolver->resolve($supervision);

        $this->assertInstanceOf(ResolvedSupervision::class, $resolvedSupervision);
        $this->assertSame($supervision, $resolvedSupervision->rawSupervision);
        $this->assertEquals('MUL', $resolvedSupervision->teacher->shortName);
        $this->assertEquals('Max', $resolvedSupervision->teacher->firstName);
        $this->assertEquals('Mustermann', $resolvedSupervision->teacher->lastName);
        $this->assertNull($resolvedSupervision->substituteTeacher);
        $this->assertEquals('A', $resolvedSupervision->corridor->shortName);
        $this->assertEquals('Corridor A', $resolvedSupervision->corridor->longName);
        $this->assertEquals(Weekday::Monday, $resolvedSupervision->timeSlot->weekday);
        $this->assertEquals(1, $resolvedSupervision->timeSlot->periodNumber);
    }

    public function testResolvesSupervisionWithSubstituteTeacher(): void
    {
        $supervision = new Supervision(
            weekday: Weekday::Tuesday,
            date: null,
            period: 2,
            corridorShortName: 'B',
            teacherShortName: 'SMI',
            substituteTeacherShortName: 'BRO',
            type: SubstitutionType::Substitution,
        );

        $resolvedSupervision = $this->resolver->resolve($supervision);

        $this->assertEquals('SMI', $resolvedSupervision->teacher->shortName);
        $this->assertEquals('Sarah', $resolvedSupervision->teacher->firstName);
        $this->assertEquals('Smith', $resolvedSupervision->teacher->lastName);
        $this->assertEquals('BRO', $resolvedSupervision->substituteTeacher->shortName);
        $this->assertEquals('Bob', $resolvedSupervision->substituteTeacher->firstName);
        $this->assertEquals('Brown', $resolvedSupervision->substituteTeacher->lastName);
        $this->assertEquals('B', $resolvedSupervision->corridor->shortName);
        $this->assertEquals(Weekday::Tuesday, $resolvedSupervision->timeSlot->weekday);
        $this->assertEquals(2, $resolvedSupervision->timeSlot->periodNumber);
    }

    public function testResolvesSupervisionWithDateInsteadOfWeekday(): void
    {
        // May 13, 2026 is Wednesday (weekday 3)
        $date = new DateTimeImmutable('2026-05-13');

        $supervision = new Supervision(
            weekday: null,
            date: $date,
            period: 3,
            corridorShortName: 'C',
            teacherShortName: 'MUL',
            substituteTeacherShortName: null,
            type: SubstitutionType::BasePlan,
        );

        $resolvedSupervision = $this->resolver->resolve($supervision);

        $this->assertEquals(Weekday::Wednesday, $resolvedSupervision->timeSlot->weekday);
        $this->assertEquals(3, $resolvedSupervision->timeSlot->periodNumber);
        $this->assertEquals('C', $resolvedSupervision->corridor->shortName);
        $this->assertEquals('MUL', $resolvedSupervision->teacher->shortName);
        $this->assertNull($resolvedSupervision->substituteTeacher);
    }

    public function testResolveCallsTeacherLookupWithCorrectShortName(): void
    {
        $supervision = new Supervision(
            weekday: Weekday::Friday,
            date: null,
            period: 5,
            corridorShortName: 'A',
            teacherShortName: 'SMI',
            substituteTeacherShortName: null,
            type: SubstitutionType::BasePlan,
        );

        $resolvedSupervision = $this->resolver->resolve($supervision);

        $this->assertEquals('SMI', $resolvedSupervision->teacher->shortName);
        $this->assertEquals('Sarah', $resolvedSupervision->teacher->firstName);
        $this->assertEquals('Smith', $resolvedSupervision->teacher->lastName);
    }

    public function testResolveCallsCorridorLookupWithCorrectShortName(): void
    {
        $supervision = new Supervision(
            weekday: Weekday::Monday,
            date: null,
            period: 1,
            corridorShortName: 'B',
            teacherShortName: 'MUL',
            substituteTeacherShortName: null,
            type: SubstitutionType::BasePlan,
        );

        $resolvedSupervision = $this->resolver->resolve($supervision);

        $this->assertEquals('B', $resolvedSupervision->corridor->shortName);
        $this->assertEquals('Corridor B', $resolvedSupervision->corridor->longName);
    }

    public function testResolveCallsTimeSlotLookupWithWeekdayAndPeriod(): void
    {
        $supervision = new Supervision(
            weekday: Weekday::Wednesday,
            date: null,
            period: 3,
            corridorShortName: 'A',
            teacherShortName: 'MUL',
            substituteTeacherShortName: null,
            type: SubstitutionType::BasePlan,
        );

        $resolvedSupervision = $this->resolver->resolve($supervision);

        $this->assertEquals(Weekday::Wednesday, $resolvedSupervision->timeSlot->weekday);
        $this->assertEquals(3, $resolvedSupervision->timeSlot->periodNumber);
    }
}