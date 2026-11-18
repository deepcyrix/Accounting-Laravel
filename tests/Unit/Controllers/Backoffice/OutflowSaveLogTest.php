<?php

function backofficeOutflowUpdateSource(string $path): string
{
    $full = dirname(__DIR__, 4).'/'.$path;

    expect(is_file($full))->toBeTrue("Backoffice controller missing at {$full}.");

    return (string) file_get_contents($full);
}

it('backoffice voucher and advance updates suppress activity logging', function (string $label, string $path) {
    $source = backofficeOutflowUpdateSource($path);

    expect($source)->toContain('$portal->update($request, $cipher, false)');
})->with([
    ['cash-advances', 'app/Http/Controllers/Backoffice/Outflows/CashAdvanceController.php'],
    ['project-cash-advances', 'app/Http/Controllers/Backoffice/Outflows/ProjectCashAdvanceController.php'],
    ['cash-vouchers', 'app/Http/Controllers/Backoffice/Outflows/CashVoucherController.php'],
    ['check-vouchers', 'app/Http/Controllers/Backoffice/Outflows/CheckVoucherController.php'],
    ['petty-cash-vouchers', 'app/Http/Controllers/Backoffice/Outflows/PettyCashVoucherController.php'],
    ['telex-vouchers', 'app/Http/Controllers/Backoffice/Outflows/TelexVoucherController.php'],
    ['disbursement-vouchers', 'app/Http/Controllers/Backoffice/Outflows/VoucherController.php'],
]);
