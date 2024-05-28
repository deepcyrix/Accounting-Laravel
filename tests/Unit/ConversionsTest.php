<?php

//decimalToPercent
it('correctly converts decimals to percentages', function () {
    expect(decimalToPercent(0.5))->toBe('50.00%');
    expect(decimalToPercent(0.25))->toBe('25.00%');
    expect(decimalToPercent(1))->toBe('100.00%');

    expect(decimalToPercent(0))->toBe('0.00%');
    expect(decimalToPercent(0.001))->toBe('0.10%');
    expect(decimalToPercent(1.2345))->toBe('123.45%');
});

it('handles invalid input gracefully', function () {
    expect(decimalToPercent('abc'))->toBe('0.00%');
    expect(decimalToPercent(true))->toBe('0.00%');
    expect(decimalToPercent(null))->toBe('0.00%');
    expect(decimalToPercent([]))->toBe('0.00%');
});

