<?php

namespace Tests\Unit;

use Tests\TestCase;

class CurrencyFunctionsTest extends TestCase
{
    public function testIsDecimal()
    {
        $this->assertTrue(is_decimal(1.23));
        $this->assertTrue(is_decimal(0.5));
        $this->assertFalse(is_decimal(5));
        $this->assertFalse(is_decimal('abc'));
    }

    public function testFormat2Dec()
    {
        $this->assertEquals('1.00', format2Dec(1));
        $this->assertEquals('10.50', format2Dec(10.5));
        $this->assertEquals('0.00', format2Dec(0));
    }

    public function testAcctingFormat()
    {
        $this->assertEquals('1.00', accting_format(1));
        $this->assertEquals('(10.50)', accting_format(-10.5));
        $this->assertEquals('0.00', accting_format(0));
    }

    public function testNumerify()
    {
        $this->assertEquals('100', numerify('100.00'));
        $this->assertNotEquals('50', numerify('50.50'));
        $this->assertEquals('123.45', numerify('123.45'));
        $this->assertEquals('100', numerify('100'));
    }

    public function testDecimy()
    {
        $this->assertEquals('1.00', decimy(1));
        $this->assertEquals('10.50', decimy(10.5));
        $this->assertEquals('0.00', decimy(0));
    }

    public function testMonefy()
    {
        $this->assertEquals('&#8369;1.00', monefy(1));
        $this->assertEquals('&#8369;10.50', monefy(10.5));
        $this->assertEquals('&#8369;0.00', monefy(0));
    }

    public function testWordify()
    {
        $this->assertEquals('One Pesos', wordify(1));
        $this->assertEquals('Fifty Pesos and Fifty Centavos', wordify(50.50));
        $this->assertEquals('Zero Pesos', wordify(0));
        $this->assertEquals('One Hundred Pesos', wordify(100));
        $this->assertEquals('One Thousand Two Hundred Thirty-Four Pesos and Fifty-Six Centavos', wordify(1234.56));
    }
}
