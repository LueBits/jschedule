<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Lenne\Untis\Import\Untis\UCorridor;

final class UCorridorTest extends TestCase
{
    public function test_constructor_normal(): void
    {
        $sut = new UCorridor("token", "name");

        $this->assertEquals("token", $sut->token);
        $this->assertEquals("name", $sut->name);
    }

    public function test_constructor_empty(): void
    {
        $sut = new UCorridor();

        $this->assertEquals("", $sut->token);
        $this->assertEquals("", $sut->name);
    }

    public function test_assign(): void
    {
        $sut    = new UCorridor("token", "name");
        $other  = new UCorridor("otherToken", "otherName");
        $sut->assign($other);
        $this->assertEquals("otherToken", $other->token);
        $this->assertEquals("otherName", $other->name);
    }

    #[DataProvider('readLineProvider')]
    public function test_readLine_normal(string $input, string $token, string $name): void
    {
        $sut = new UCorridor();
        $result = $sut->readLine($input);
        $this->assertTrue($result);
        $this->assertEquals($token, $sut->token);
        $this->assertEquals($name, $sut->name);
    }

    public function test_readLine_empty(): void
    {
        $sut = new UCorridor();
        $result = $sut->readLine("");
        $this->assertFalse($result);
    }

    public function test_readLine_error(): void
    {
        $sut = new UCorridor();
        $result = $sut->readLine("no tabs");
        $this->assertFalse($result);
    }

    public static function readLineProvider(): array
    {
        return [
            ["SH	Schulhaus", "SH", "Schulhaus"],
            ["M	Mehrzweckraum Mittagspause", "M", "Mehrzweckraum Mittagspause"]
        ];
    }
}
