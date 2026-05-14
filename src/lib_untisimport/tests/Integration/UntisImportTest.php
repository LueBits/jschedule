<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Lenne\UntisImport\UntisImport;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\DTO\ResolvedSubstitution;

final class UntisImportTest extends TestCase
{
    public function testCanResolveLessonsFromFixtureDirectory(): void
    {
        $fixtureDir = realpath(__DIR__ . '/../fixtures/basic');
        $this->assertIsString($fixtureDir);

        $untis = UntisImport::fromDirectory($fixtureDir);
        $lessons = $untis->getLessonSubstitutions(34, 2024);

        $this->assertIsArray($lessons);
        $this->assertCount(2593, $lessons);
        $this->assertInstanceOf(ResolvedLesson::class, $lessons[0]);

        $firstLesson = $lessons[0];

        $this->assertSame('AppAnd', $firstLesson->teacher->shortName);
        $this->assertSame('MA', $firstLesson->subject->shortName);
        $this->assertSame('0.13', $firstLesson->room->shortName);
        $this->assertSame('9/3', $firstLesson->class->shortName);
    }
}
