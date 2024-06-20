<?php

namespace App\Utils;

use App\Models\Currency;
use App\Models\Organization;
use Exception;
use Illuminate\Support\Facades\Http;

class Money
{
    private $amount;

    private $currency;

    public function __construct($amount, $currency = null, ?Organization $organization = null)
    {
        $this->amount = $amount;

        // Set currency based on organization if available
        if ($organization && $organization->getPrimaryCurrency() && $organization->getPrimaryCurrency()->iso_code) {
            $this->currency = $organization->getPrimaryCurrency()->iso_code;
        }

        // Set currency based on parameter if not set by organization
        if (! $this->currency && $currency) {
            $this->currency = $currency;
        } else {
            throw new Exception('Currency is required');
        }
    }

    public function getAmount()
    {
        return $this->amount;
    }

    public function getCurrency()
    {
        return $this->currency;
    }

    public function add(self $money)
    {
        $money = $this->convertToBaseCurrency($money);

        $newAmount = $this->amount + $money->getAmount();

        return new self($newAmount, $this->currency);
    }

    public function subtract(self $money)
    {
        $money = $this->convertToBaseCurrency($money);

        $newAmount = $this->amount - $money->getAmount();

        return new self($newAmount, $this->currency);
    }

    public function multiply($factor)
    {
        $newAmount = $this->amount * $factor;

        return new self($newAmount, $this->currency);
    }

    public function divide($factor)
    {
        $newAmount = $this->amount / $factor;

        return new self($newAmount, $this->currency);
    }

    public function compare(self $money)
    {
        if ($this->currency !== $money->getCurrency()) {
            throw new Exception('Cannot compare Money objects with different currencies');
        }
        if ($this->amount < $money->getAmount()) {
            return -1;
        } elseif ($this->amount === $money->getAmount()) {
            return 0;
        } else {
            return 1;
        }
    }

    private function convertToBaseCurrency(self $money)
    {
        if ($this->currency !== $money->getCurrency()) {
            // Convert the second Money object to the currency of the first Money object
            $exchangeRate = $this->getExchangeRate($this->currency, $money->getCurrency());
            $convertedAmount = $money->getAmount() * $exchangeRate;
            $money = new self($convertedAmount, $this->currency);
        }

        return $money;
    }

    private function getExchangeRate($fromCurrency, $toCurrency)
    {
        $response = Http::withHeaders([
            'Content-Type' => 'text/plain',
            'apikey' => 'CqrrV8tgtb1MCaOz6aJwo71se2eXQm2y',
        ])->withOptions([
            'keep_alive' => true,
        ])->get('https://api.apilayer.com/exchangerates_data/latest', [
            'symbols' => $toCurrency,
            'base' => $fromCurrency,
        ]);

        $json = json_decode($response->body(), true);
        if (! $response->ok()) {
            throw new Exception('Failed to get exchange rate');
        }

        $defaults = [
            'PHP' => 50,
        ];

        $rates = $json['rates'];
        if (! isset($rates[$toCurrency])) {
            return $defaults[$toCurrency];
            // throw new Exception('Exchange rate not found');
        }

        return $rates[$toCurrency];
    }

    public static function getRate($fromIsoCode, $toIsoCode): float
    {
        $response = Http::withHeaders([
            'Content-Type' => 'text/plain',
            'apikey' => 'CqrrV8tgtb1MCaOz6aJwo71se2eXQm2y',
        ])->withOptions([
            'keep_alive' => true,
        ])->get('https://api.apilayer.com/exchangerates_data/latest', [
            'symbols' => $toIsoCode,
            'base' => $fromIsoCode,
        ]);

        $json = json_decode($response->body(), true);
        if (! $response->ok()) {
            throw new Exception('Failed to get exchange rate');
        }

        return $json['rates'][$toIsoCode];
    }
}
