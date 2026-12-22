<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Tests\Unit;

use PHPUnit\Framework\TestCase;
use LueBits\UntisImport\UntisImport;
use LueBits\UntisImport\Untis\DTO\ProjectedSupervision;
use LueBits\UntisImport\Untis\DTO\ResolvedSubstitution;

final class UntisImportTest extends TestCase
{
    public function testCanResolveLessonsFromFixtureDirectory(): void
    {
        $fixtureDir = realpath(__DIR__ . '/../fixtures/basic');
        $this->assertIsString($fixtureDir);

        $untis = UntisImport::fromDirectory($fixtureDir);
        $lessons = $untis->getLessonSubstitutions(year: 2022, calendarWeek: 34);

        $this->assertIsArray($lessons);
        $this->assertCount(442, $lessons);
        $this->assertInstanceOf(ResolvedSubstitution::class, $lessons[0]);

        $firstLesson = $lessons[0];

        $this->assertNull($firstLesson->substituteTeacher);
        $this->assertNull($firstLesson->substituteSubject);
        $this->assertNull($firstLesson->substituteRoom);
        $this->assertSame('9/3', $firstLesson->class->shortName);
    }

    public function testCanResolveSupervisionsFromFixtureDirectory(): void
    {
        $fixtureDir = realpath(__DIR__ . '/../fixtures/basic');
        $this->assertIsString($fixtureDir);

        $untis = UntisImport::fromDirectory($fixtureDir);
        $supervisions = $untis->getSupervisionSubstitutions(34, 2022);

        $this->assertIsArray($supervisions);
        $this->assertNotEmpty($supervisions);
        $this->assertInstanceOf(ProjectedSupervision::class, $supervisions[0]);
    }

    public function testCanResolveLessonsFrom20250925Directory(): void
    {
        $fixtureDir = realpath(__DIR__ . '/../fixtures/20250925');
        $this->assertIsString($fixtureDir);

        $untis = UntisImport::fromDirectory($fixtureDir);
        /** @var ResolvedSubstitution[] $lessons */
        $lessons = $untis->getLessonSubstitutions();
        $this->assertIsArray($lessons);
        $this->assertCount(207, $lessons);
        $this->assertInstanceOf(ResolvedSubstitution::class, $lessons[0]);

        $filtered = [];
        foreach ($lessons as $lesson) {
            if ($lesson->date->format('N') == 4) {
                $filtered[] = $lesson;
            }
        }

        $firstLesson = $filtered[0];
        $this->assertSame('ssa2', $firstLesson->substituteTeacher->shortName);
        $this->assertSame('DE073', $firstLesson->substituteSubject->shortName);
        $this->assertSame('3', $firstLesson->substituteRoom->shortName);
        $this->assertSame('07_3', $firstLesson->class->shortName);
    }
}
