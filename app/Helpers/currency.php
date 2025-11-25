<?php

/**
 * @param  int|float  $val
 * @return bool
 */
function is_decimal($val)
{
    return is_numeric($val) && floor($val) != $val;
}

/**
 * @param  int|float  $val
 * @return float|int
 */
function format2Dec($val)
{
    return number_format((float) $val, 2, '.', ',');
}

function accting_format($amount)
{
    if ($amount < 0) {
        return '('.decimy(abs($amount)).')';
    }

    return decimy($amount);
}

/**
 * @param  int|float  $number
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
 * @param  int|float  $number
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
    return ($rounded == 0) ? '' : number_format($rounded);
}

function numReportCashFlow($val)
{
    $rounded = round($val, 0, PHP_ROUND_HALF_UP);
    return number_format($rounded);
}

function numWidget($val)
{
    $rounded = round($val, 0, PHP_ROUND_HALF_UP);
    return number_format($rounded);
}

/**
 * @param  int|float  $val
 * @return string
 */
function decimy($val)
{
    return number_format((float) $val, 2, '.', ',');
}

/**
 * @param  int|float  $value
 * @return string
 */
function monefy($value, $symbol = '₱')
{
    //$thouSep = auser()->organization->currency?->thousands_separator ?? ',';
    //$deciMark = auser()->organization->currency?->decimal_mark ?? '.';
    return $symbol.number_format((float) $value, 2, '.', ',');
}

function getCurrencySymbol()
{
    return auser()->organization->currency?->symbol ?? '₱';
}

function getCurrencyCode()
{
    return auser()->organization->currency?->iso_code ?? 'PHP';
}

function getDocSymbol($model)
{
    return $model->moneyable?->html_entity ?? '₱';
}

/**
 * @param  string  $num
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

    return $integerText.' Pesos'.($fractionText ? ' and '.$fractionText : '');
}

/**
 * @param  string  $str
 * @return string
 */
function ucwordsWithHyphens($str)
{
    return preg_replace_callback('/\b(\w)/', function ($matches) {
        return strtoupper($matches[1]);
    }, $str);
}

/**
 * Converts negative value with parenthesis
 * @param  float  $value
 * @return string
 */
function moneyFormat($value, $isBlank = false, $isDecimal = false): string
{
    $value = floatval($value);

    // Format with commas and two decimals
    $formatted = number_format(abs($value), 0, '.', ',');
    if ($isDecimal) {
        $formatted = number_format(abs($value), 2, '.', ',');
    }

    return $value < 0 ? "({$formatted})" : ($isBlank && $value == 0 ? '' : $formatted);
}

/*
 * Converts the given balance to its equivalent in USD if the currency is not USD.
 *
 * @param string $currencyIsoCode The ISO code of the currency.
 * @param float|null $balance The balance amount to be converted.
 * @param string $date The date for which the conversion rate is needed.
 *
 * @return float The converted balance in USD or the original balance if the currency is USD.
 */
if (! function_exists('rateCheck')) {
    function rateCheck($currencyIsoCode, $balance, $date)
    {
        $balance = $balance ?? 0;
        if ($currencyIsoCode == 'USD') {
            $date = new \DateTime($date);

            // Check if $date is a weekend (Saturday or Sunday)
            if ($date->format('N') >= 6) { // Saturday (6) or Sunday (7)
                $date->modify('next Monday');
                $formattedDate = $date->format('Y-m-d');
            }

            $formattedDate = $date->format('Y-m-d');
            $defaultRate = 50;

            $baseCurrency = auser()->organization->currency_id;
            $targetCurrency = auser()->organization->other_currency_id;

            $rate = \App\Models\ConversionRate::where('base_currency_id', $baseCurrency)
                ->where('target_currency_id', $targetCurrency)
                ->where('date', $formattedDate)
                ->first()?->amount ?? $defaultRate;

            return floatval($balance) * floatval($rate);
        } else {
            return floatval($balance);
        }
    }
}
