<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class UCorridorTest extends TestCase
{
    public function test_constructor_normal(): void
    {
        $sut = new \Untisimport\Untis\UCorridor("token", "name");

        $this->assertEquals("token", $sut->token);
        $this->assertEquals("name", $sut->name);
    }

    public function test_constructor_empty(): void
    {
        $sut = new \Untisimport\Untis\UCorridor();

        $this->assertEquals("", $sut->token);
        $this->assertEquals("", $sut->name);
    }

    public function test_assign(): void
    {
        $sut    = new \Untisimport\Untis\UCorridor("token", "name");
        $other  = new \Untisimport\Untis\UCorridor("otherToken", "otherName");
        $sut->assign($other);
        $this->assertEquals("otherToken", $other->token);
        $this->assertEquals("otherName", $other->name);
    }

    /**
     * @dataProvider readLineProvider
     */
    public function test_readLine_normal(string $input, string $token, string $name): void
    {
        $sut = new \Untisimport\Untis\UCorridor();
        $result = $sut->readLine($input);
        $this->assertTrue($result);
        $this->assertEquals($token, $sut->token);
        $this->assertEquals($name, $sut->name);
    }

    public function test_readLine_empty(): void
    {
        $sut = new \Untisimport\Untis\UCorridor();
        $result = $sut->readLine("");
        $this->assertFalse($result);
    }

    public function test_readLine_error(): void
    {
        $sut = new \Untisimport\Untis\UCorridor();
        $result = $sut->readLine("no tabs");
        $this->assertFalse($result);
    }

    public function readLineProvider(): array
    {
        return [
            ["SH	Schulhaus", "SH", "Schulhaus"],
            ["M	Mehrzweckraum Mittagspause", "M", "Mehrzweckraum Mittagspause"]
        ];
    }
}
