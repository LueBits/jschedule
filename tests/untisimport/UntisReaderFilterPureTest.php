<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Untisimport\Untis\UntisReader;

final class UntisReaderPureTest extends TestCase
{
    private $sut;

    protected function setUp(): void
    {
        $params =
            [
                'filterCancelled' => '1',
                'filterOutdated' => '0'
            ];
        $this->sut = new UntisReader(dirname(__FILE__) . DIRECTORY_SEPARATOR . "testdata_ambiguous", "CP1252", $params);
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
        $this->assertCount(281, $lessons);
    }
}
