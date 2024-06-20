<?php

/**
 * File: StringHelpers.php
 * Description: A collection of string manipulation helper functions.
 *
 * @author Deep IT Team <code.syvtec@gmail.com>
 * @copyright DeepOffice Inc.
 * @license MIT License
 */

/**
 * Extracts the last word from a given string.
 *
 * @param  mixed  $string  The input string (or mixed value) to extract the last word from.
 * @return string The last word, or an empty string if the input is an array or cannot be processed.
 */
function getLastWord($string)
{
    if (is_array($string)) {
        return ''; // Handle array input explicitly
    }

    if (! is_string($string)) {
        $string = (string) $string; // Convert to string if not already
    }

    $parts = explode('\\', $string);

    return end($parts);
}

/**
 * Converts snake_case string to words with spaces.
 *
 * @param  mixed  $string  The input string (or mixed value) to convert.
 * @return string The converted string.
 */
function snakeToWords($string)
{
    if (! is_string($string)) {
        if (is_array($string)) { // check for array
            return '';
        }
        $string = (string) $string; // Convert non-strings to strings (e.g., arrays to 'Array')
    }

    return ucwords(str_replace('_', ' ', $string));
}

/**
 * Converts underscores (_) in a string to dashes (-).
 *
 * @param  string  $str  The input string.
 * @return string The string with underscores replaced by dashes.
 */
function underscoreToDash($str)
{
    return str_replace('_', '-', $str);
}

/**
 * Converts kebab-case string to words with spaces.
 *
 * @param  mixed  $string  The input string (or mixed value) to convert.
 * @return string The converted string.
 */
function kebabToWords($string)
{
    if (! is_string($string)) {
        $string = (string) $string; // Convert non-strings to strings (e.g., arrays to 'Array')
    }

    return ucwords(str_replace('-', ' ', $string));
}
