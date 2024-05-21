<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Lenne\Untis\Import\Untis\UntisReader;

final class UntisReaderWelIneTest extends TestCase
{
    private $sut;

    protected function setUp(): void
    {
        $params =
            [
                'filterCancelled' => '1',
                'heavyTeachers' => 'SSA'
            ];
        $this->sut = new UntisReader(dirname(__FILE__) . DIRECTORY_SEPARATOR . "welder_10_04", "CP1252", $params);
    }
    protected function tearDown(): void
    {
        unset($this->sut);
    }

    public function test_construct(): void
    {
        $this->assertTrue($this->sut->status);
    }

    public function test_readLessons(): void
    {
        $lessons = $this->sut->readLessons();

        $this->assertNotNull($lessons);
        $this->assertCount(6, $lessons);
        $this->assertEquals('IF', $lessons[0]->subject->token);
        $this->assertEquals('IF2', $lessons[0]->room->token);
        $this->assertEquals('IF', $lessons[0]->subSubject->token);
        $this->assertEquals('SSA', $lessons[0]->subTeacher->token);
        $this->assertEquals('IF1', $lessons[0]->subRoom->token);
    }
}
