<?php

test('is decimal', function () {
    expect(is_decimal(1.23))->toBeTrue();
    expect(is_decimal(0.5))->toBeTrue();
    expect(is_decimal(5))->toBeFalse();
    expect(is_decimal('abc'))->toBeFalse();
});

test('format2 dec', function () {
    expect(format2Dec(1))->toEqual('1.00');
    expect(format2Dec(10.5))->toEqual('10.50');
    expect(format2Dec(0))->toEqual('0.00');
});

test('accting format', function () {
    expect(accting_format(1))->toEqual('1.00');
    expect(accting_format(-10.5))->toEqual('(10.50)');
    expect(accting_format(0))->toEqual('0.00');
});

test('numerify', function () {
    expect(numerify('100.00'))->toEqual('100');
    $this->assertNotEquals('50', numerify('50.50'));
    expect(numerify('123.45'))->toEqual('123.45');
    expect(numerify('100'))->toEqual('100');
});

test('decimy', function () {
    expect(decimy(1))->toEqual('1.00');
    expect(decimy(10.5))->toEqual('10.50');
    expect(decimy(0))->toEqual('0.00');
});

test('monefy', function () {
    expect(monefy(1))->toEqual('&#8369;1.00');
    expect(monefy(10.5))->toEqual('&#8369;10.50');
    expect(monefy(0))->toEqual('&#8369;0.00');
});

test('wordify', function () {
    expect(wordify(1))->toEqual('One Pesos');
    expect(wordify(50.50))->toEqual('Fifty Pesos and Fifty Centavos');
    expect(wordify(0))->toEqual('Zero Pesos');
    expect(wordify(100))->toEqual('One Hundred Pesos');
    expect(wordify(1234.56))->toEqual('One Thousand Two Hundred Thirty-Four Pesos and Fifty-Six Centavos');
});
