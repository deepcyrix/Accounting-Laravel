<?php

function is_decimal($val)
{
    return is_numeric($val) && floor($val) != $val;
}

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

function numerify($number)
{
    if (strpos($number, '.00') !== false) {
        return substr($number, 0, -3);
    } else {
        return $number;
    }
}

function decimy($val)
{
    return number_format((float) $val, 2, '.', ',');
}

function monefy($value, $symbol = '₱')
{
    return $symbol . format2Dec($value);
}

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

function ucwordsWithHyphens($str)
{
    return preg_replace_callback('/\b(\w)/', function ($matches) {
        return strtoupper($matches[1]);
    }, $str);
}
