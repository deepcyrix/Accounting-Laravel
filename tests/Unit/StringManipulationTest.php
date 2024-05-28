<?php

//getLastWord
it('correctly extracts the last word from a string', function () {
    // Test basic cases
    expect(getLastWord('hello\\world'))->toBe('world');
    expect(getLastWord('This\\is\\a\\test'))->toBe('test');
    expect(getLastWord('single\\word'))->toBe('word');

    // Test edge cases
    expect(getLastWord('no_backslash'))->toBe('no_backslash'); // No backslash
    expect(getLastWord('\\'))->toBe(''); // Empty string after backslash
    expect(getLastWord(''))->toBe(''); // Empty input string
    expect(getLastWord('multiple\\\\backslashes'))->toBe('backslashes'); // Multiple consecutive backslashes
});

it('handles getLastWord invalid input gracefully', function () {
    // Test for unexpected input types
    expect(getLastWord(123))->toBe('123'); // Integer
    expect(getLastWord(true))->toBe('1'); // Boolean (converted to string)
    expect(getLastWord(null))->toBe(''); // Null
    expect(getLastWord([]))->toBe(''); // Array
});

//snakeToWords
it('correctly converts snake_case to words', function () {
    // Test basic conversions
    expect(snakeToWords('hello_world'))->toBe('Hello World');
    expect(snakeToWords('this_is_a_test'))->toBe('This Is A Test');
    expect(snakeToWords('single_word'))->toBe('Single Word');

    // Test edge cases
    expect(snakeToWords(''))->toBe('');        // Empty string
    expect(snakeToWords('ALL_CAPS'))->toBe('ALL CAPS'); // All caps
    expect(snakeToWords('multiple___underscores'))->toBe('Multiple   Underscores'); // Multiple underscores (fixed)
});

it('handles snakeToWords invalid input gracefully', function () {
    // Test for unexpected input types
    expect(snakeToWords(123))->toBe('123');     // Integer
    expect(snakeToWords(true))->toBe('1');      // Boolean (converted to "1")
    expect(snakeToWords(null))->toBe('');       // Null
    expect(snakeToWords([]))->toBe('');   // Array (converted to "Array")
});

//underscoreToDash
it('converts underscores to dashes', function () {
    expect(underscoreToDash('hello_world'))->toBe('hello-world');
    expect(underscoreToDash('multiple_underscores_test'))->toBe('multiple-underscores-test');
    expect(underscoreToDash('no_underscores'))->toBe('no-underscores'); // Test with no underscores
});

it('handles underscoreToDash invalid input gracefully', function () {
    // Test with non-string input (should be implicitly cast to strings)
    expect(underscoreToDash(123))->toBe('123');
    expect(underscoreToDash(3.14))->toBe('3.14');
    expect(underscoreToDash(true))->toBe('1');
    expect(underscoreToDash(false))->toBe('');
});

//kebabToWords
it('correctly converts kebab-case to words', function () {
    // Test basic conversions
    expect(kebabToWords('hello-world'))->toBe('Hello World');
    expect(kebabToWords('this-is-a-test'))->toBe('This Is A Test');
    expect(kebabToWords('single-word'))->toBe('Single Word');

    // Test edge cases
    expect(kebabToWords(''))->toBe('');        // Empty string
    expect(kebabToWords('ALL-CAPS'))->toBe('ALL CAPS'); // All caps
    expect(kebabToWords('multiple---dashes'))->toBe('Multiple   Dashes'); // Multiple dashes
});

it('handles kebabToWords invalid input gracefully', function () {
    // Test for unexpected input types
    expect(kebabToWords(123))->toBe('123');     // Integer
    expect(kebabToWords(true))->toBe('1');      // Boolean (converted to "1")
    expect(kebabToWords(null))->toBe('');       // Null
});


