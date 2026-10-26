<?php

use App\Http\Requests\Masterlist\VendorAddressNullStoreRequest;
use App\Http\Controllers\Core\VendorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

function vendorBankDetailsValidator(array $input)
{
    $input = ['company_name' => 'Test Vendor'] + $input;
    $controller = new class extends VendorController
    {
        public function validationRules(Request $request): array
        {
            return $this->getStoreRequestRules($request);
        }
    };
    $rules = $controller->validationRules(Request::create('/', 'POST', $input));
    $messages = (new VendorAddressNullStoreRequest())->messages();

    return Validator::make($input, $rules, $messages);
}

it('validates vendor bank account number lengths by account type', function () {
    $cases = [
        ['traditional', str_repeat('1', 10), true],
        ['traditional', str_repeat('1', 12), true],
        ['traditional', str_repeat('1', 9), false],
        ['traditional', str_repeat('1', 13), false],
        ['digital', str_repeat('1', 10), true],
        ['digital', str_repeat('1', 16), true],
        ['digital', str_repeat('1', 9), false],
        ['digital', str_repeat('1', 17), false],
        ['ewallet', str_repeat('1', 11), true],
        ['ewallet', str_repeat('1', 10), false],
        ['ewallet', str_repeat('1', 12), false],
    ];

    foreach ($cases as [$type, $number, $valid]) {
        $validator = vendorBankDetailsValidator([
            'bank_type' => $type,
            'bank_name' => 'TEST PROVIDER',
            'bank_number' => $number,
        ]);

        expect($validator->passes())->toBe($valid);
    }
});

it('allows bank details to be omitted but requires a complete set when provided', function () {
    expect(vendorBankDetailsValidator([])->passes())->toBeTrue();
    expect(vendorBankDetailsValidator(['bank_type' => 'ewallet'])->fails())->toBeTrue();
    expect(vendorBankDetailsValidator(['bank_number' => str_repeat('1', 11)])->fails())->toBeTrue();
});

it('requires uppercase provider names and digits-only account numbers', function () {
    $details = [
        'bank_type' => 'ewallet',
        'bank_name' => 'GCASH',
        'bank_number' => str_repeat('1', 11),
    ];

    expect(vendorBankDetailsValidator($details)->passes())->toBeTrue();
    expect(vendorBankDetailsValidator(array_merge($details, ['bank_name' => 'Gcash']))->fails())->toBeTrue();
    expect(vendorBankDetailsValidator(array_merge($details, ['bank_number' => '12345-67890']))->fails())->toBeTrue();
    expect(vendorBankDetailsValidator(array_merge($details, ['bank_number' => '12345abc890']))->fails())->toBeTrue();
});
