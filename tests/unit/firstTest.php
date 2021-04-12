<?php
use PHPUnit\Framework\TestCase;

class FirstTest extends TestCase
{
    /** @test */
    public function test_multiplication_of_two_numbers()
    {
        $a = 5;
        $b = 4;
        $c = $a * $b;
        
        $this->assertEquals(20, $c);
    }
}
