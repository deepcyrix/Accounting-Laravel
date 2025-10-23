<?php

namespace App\Contracts;

interface ReconTransactionDetails
{
    public function getCode();
    public function getAmount();
    public function getDetails();

    public function getOutstandingAmount();
    public function getAllocatedAmount();

    public function getBankTransactions();

    public function getVouchers();

    public function getAcknowledgementReceipts();
}
