<?php

/**
 * @param int|float $val
 * @return bool
 */
function is_decimal($val)
{
    return is_numeric($val) && floor($val) != $val;
}

/**
 * @param int|float $val
 * @return float|int
 */
function format2Dec($val)
{
    return number_format((float) $val, 2, '.', ',');
}

function accting_format($amount)
{
    if ($amount < 0) {
        return '(' . decimy(abs($amount)) . ')';
    }

    return decimy($amount);
}

/**
 * @param int|float $number
 * @return string|false
 */
function numerify($number)
{
    if (strpos($number, '.00') !== false) {
        return substr($number, 0, -3);
    } else {
        return $number;
    }
}

/**
 * @param int|float $number
 * @return string|false
 */
function remDec($number)
{
    if (strpos($number, '.') !== false) {
        $decimalPart = explode('.', $number)[1];
        if ($decimalPart === '00') {
            return (int) $number;
        }
    }

    return $number;
}

function numReport($val)
{
    $rounded = round($val, 0, PHP_ROUND_HALF_UP);

    return number_format($rounded);
}

/**
 * @param int|float $val
 * @return string
 */
function decimy($val)
{
    return number_format((float) $val, 2, '.', ',');
}

/**
 * @param int|float $value
 * @return string
 */
function monefy($value, $symbol = '₱')
{
    return $symbol . format2Dec($value);
}

/**
 * @param string $num
 * @return string
 */
function wordify($num)
{
    $f = new NumberFormatter('en_US', NumberFormatter::SPELLOUT);
    $integerText = ucwords($f->format(floor($num)));
    $fractionText = '';

    $fraction = round(($num - floor($num)) * 100);
    if ($fraction > 0) {
        $fractionText = ucwords($f->format($fraction));
        $fractionText .= $fraction === 1 ? ' Centavo' : ' Centavos';
    }

    // Custom function to apply ucwords while preserving hyphens
    $integerText = ucwordsWithHyphens($integerText);
    $fractionText = ucwordsWithHyphens($fractionText);

    return $integerText . ' Pesos' . ($fractionText ? ' and ' . $fractionText : '');
}

/**
 * @param string $str
 * @return string
 */
function ucwordsWithHyphens($str)
{
    return preg_replace_callback('/\b(\w)/', function ($matches) {
        return strtoupper($matches[1]);
    }, $str);
}
