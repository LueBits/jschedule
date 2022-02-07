<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class UClassTest extends TestCase
{
    public function test_constructor_normal(): void
    {
        $sut = new \Untisimport\Untis\UClass("token", "name");

        $this->assertEquals("token", $sut->token);
        $this->assertEquals("name", $sut->name);
    }

    public function test_constructor_empty(): void
    {
        $sut = new \Untisimport\Untis\UClass();

        $this->assertEquals("", $sut->token);
        $this->assertEquals("", $sut->name);
    }

    public function test_assign(): void
    {
        $sut    = new \Untisimport\Untis\UClass("token", "name");
        $other  = new \Untisimport\Untis\UClass("otherToken", "otherName");
        $sut->assign($other);
        $this->assertEquals("otherToken", $other->token);
        $this->assertEquals("otherName", $other->name);
    }

    /**
     * @dataProvider readLineProvider
     */
    public function test_readLine_normal(string $input, string $token, string $name): void
    {
        $sut = new \Untisimport\Untis\UClass();
        $result = $sut->readLine($input);
        $this->assertTrue($result);
        $this->assertEquals($token, $sut->token);
        $this->assertEquals($name, $sut->name);
    }

    public function test_readLine_empty(): void
    {
        $sut = new \Untisimport\Untis\UClass();
        $result = $sut->readLine("");
        $this->assertFalse($result);
    }

    public function test_readLine_error(): void
    {
        $sut = new \Untisimport\Untis\UClass();
        $result = $sut->readLine("no tabs");
        $this->assertFalse($result);
    }

    public function readLineProvider(): array
    {
        return [
            ["10/1	10/1	", "10/1", "10/1"],
            ["8/3	8/3	", "8/3", "8/3"]
        ];
    }
}
