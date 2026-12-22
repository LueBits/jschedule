<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace Lenne\UntisImport\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Lenne\UntisImport\Infrastructure\TsvFileIterator;
use Lenne\UntisImport\Untis\Parser\TeacherParser;
use Lenne\UntisImport\Untis\DTO\Teacher;

final class TeacherParserTest extends TestCase
{
    private TeacherParser $parser;

    protected function setUp(): void
    {
        $this->parser = new TeacherParser();
    }

    public function testCanReadTeachersFromFixtureDirectory(): void
    {
        $fixtureDir = realpath(__DIR__ . '/../fixtures/basic');
        $this->assertIsString($fixtureDir);

        $iterator = new TsvFileIterator($fixtureDir . DIRECTORY_SEPARATOR . 'teacher.txt');

        foreach ($iterator as $lineNumber => $line) {
            $teacher = $this->parser->parseLine($line);
        }
    }
}
