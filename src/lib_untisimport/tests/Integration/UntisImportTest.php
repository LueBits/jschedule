<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Lenne\UntisImport\UntisImport;
use Lenne\UntisImport\Untis\DTO\ProjectedSupervision;
use Lenne\UntisImport\Untis\DTO\ResolvedSubstitution;

final class UntisImportTest extends TestCase
{
    public function testCanResolveLessonsFromFixtureDirectory(): void
    {
        $fixtureDir = realpath(__DIR__ . '/../fixtures/basic');
        $this->assertIsString($fixtureDir);

        $untis = UntisImport::fromDirectory($fixtureDir);
        $lessons = $untis->getLessonSubstitutions(34, 2024);
var_dump($untis);
die;
        $this->assertIsArray($lessons);
        $this->assertCount(1679, $lessons);
        $this->assertInstanceOf(ResolvedSubstitution::class, $lessons[0]);

        $firstLesson = $lessons[0];

        $this->assertSame('AppAnd', $firstLesson->substituteTeacher->shortName);
        $this->assertSame('MA', $firstLesson->substituteSubject->shortName);
        $this->assertSame('0.13', $firstLesson->substituteRoom->shortName);
        $this->assertSame('9/3', $firstLesson->class->shortName);
    }

    public function testCanResolveSupervisionsFromFixtureDirectory(): void
    {
        $fixtureDir = realpath(__DIR__ . '/../fixtures/basic');
        $this->assertIsString($fixtureDir);

        $untis = UntisImport::fromDirectory($fixtureDir);
        $supervisions = $untis->getSupervisionSubstitutions(34, 2024);

        $this->assertIsArray($supervisions);
        $this->assertNotEmpty($supervisions);
        $this->assertInstanceOf(ProjectedSupervision::class, $supervisions[0]);
    }
}
