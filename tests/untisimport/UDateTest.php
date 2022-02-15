<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class UDateTest extends TestCase
{
    /**
     * @dataProvider readLineProvider
     */
    public function test_readLine_normal(string $input, int $week, string $dmDate, string $date, int $schoolWeek): void
    {
        $sut = new \Untisimport\Untis\UDate();
        $result = $sut->readLine($input);
        $this->assertTrue($result);
        $this->assertEquals($week, $sut->week);
        $this->assertEquals($dmDate, $sut->dmDate);
        $this->assertEquals($date, $sut->date);
        $this->assertEquals($schoolWeek, $sut->schoolWeek);
    }

    public function test_readLine_empty(): void
    {
        $sut = new \Untisimport\Untis\UDate();
        $result = $sut->readLine("");
        $this->assertFalse($result);
    }

    public function test_readLine_error(): void
    {
        $sut = new \Untisimport\Untis\UDate();
        $result = $sut->readLine("no tabs");
        $this->assertFalse($result);
    }

    public function readLineProvider(): array
    {
        return [
            ["3	17.1.	20220117	24	", 3, "17.1.", "20220117", 24]
        ];
    }
}
