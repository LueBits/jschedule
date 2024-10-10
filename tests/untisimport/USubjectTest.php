<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Lenne\Untis\Import\Untis\USubject;

final class USubjectTest extends TestCase
{
    public function test_constructor_normal(): void
    {
        $sut = new USubject("token", "name");

        $this->assertEquals("token", $sut->token);
        $this->assertEquals("name", $sut->name);
    }

    public function test_constructor_empty(): void
    {
        $sut = new USubject();

        $this->assertEquals("", $sut->token);
        $this->assertEquals("", $sut->name);
    }

    public function test_assign(): void
    {
        $sut    = new USubject("token", "name");
        $other  = new USubject("otherToken", "otherName");
        $sut->assign($other);
        $this->assertEquals("otherToken", $other->token);
        $this->assertEquals("otherName", $other->name);
    }

    #[DataProvider('readLineProvider')]
    public function test_readLine_normal(string $input, string $token, string $name): void
    {
        $sut = new USubject();
        $result = $sut->readLine($input);
        $this->assertTrue($result);
        $this->assertEquals($token, $sut->token);
        $this->assertEquals($name, $sut->name);
    }

    public function test_readLine_empty(): void
    {
        $sut = new USubject();
        $result = $sut->readLine("");
        $this->assertFalse($result);
    }

    public function test_readLine_error(): void
    {
        $sut = new USubject();
        $result = $sut->readLine("no tabs");
        $this->assertFalse($result);
    }

    public static function readLineProvider(): array
    {
        return [
            ['CH	Chemie	CH', 'CH', 'Chemie'],
            ['DE	Deutsch	DE', "DE", "Deutsch"]
        ];
    }
}
