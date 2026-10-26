<?php

use App\Models\Vendor;
use Illuminate\Support\Facades\Crypt;

it('encrypts vendor bank numbers in storage and decrypts them when read', function () {
    $vendor = new Vendor();
    $vendor->bank_number = '000123456789';

    $encryptedNumber = $vendor->getAttributes()['bank_number'];

    expect($encryptedNumber)->not->toBe('000123456789')
        ->and(Crypt::decryptString($encryptedNumber))->toBe('000123456789')
        ->and($vendor->bank_number)->toBe('000123456789');
});

it('continues to read legacy plaintext vendor bank numbers', function () {
    $vendor = new Vendor();
    $vendor->setRawAttributes(['bank_number' => '000123456789']);

    expect($vendor->bank_number)->toBe('000123456789');
});
