<?php

namespace App\Contracts;

interface ReconTransactionDetails
{
    public function getCode();
    public function getAmount();
    public function getDetails();
}
