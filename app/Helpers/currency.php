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
    return number_format($number, 0, '.', '');
}

function decimy($val)
{
    return number_format((float) $val, 2, '.', ',');
}

function monefy($value, $symbol = '₱')
{
    return $symbol . '' . format2Dec($value);
}

function wordify($num)
{
    $f = new NumberFormatter('en_US', NumberFormatter::SPELLOUT);
    if (is_decimal($num)) { //has decimal
        $exp = explode('.', $num);

        return ucwords($f->format($exp[0])) . ' Pesos and ' . ucwords($f->format($exp[1])) . ' Centavos';
    } else {
        return ucwords($f->format($num)) . ' Pesos';
    }
}
