<?php

use App\Models\Address;

test('entry_display_for_form omits the zip and country that the form does not need inline', function () {
    $address = new Address([
        'line' => '183 Balubad Road',
        'city' => 'Marahan II, Alfonso',
        'region' => 'Cavite',
        'country' => 'Philippines',
        'zip' => '4123',
    ]);

    // entry_display (used elsewhere) keeps zip and country
    expect($address->entry_display)
        ->toBe('183 Balubad Road, Marahan II, Alfonso, Cavite, 4123, Philippines');

    // the 2307 address must not duplicate the zip (the form prints it as
    // boxed digits in a dedicated column) and leaves the country off
    expect($address->entry_display_for_form)
        ->toBe('183 Balubad Road, Marahan II, Alfonso, Cavite');
});

test('entry_display_for_form matches entry_display when there is no zip or country', function () {
    $address = new Address([
        'line' => '123 Rizal St',
        'city' => 'Manila',
        'region' => 'Metro Manila',
        'country' => null,
        'zip' => null,
    ]);

    expect($address->entry_display_for_form)->toBe($address->entry_display)
        ->and($address->entry_display_for_form)->toBe('123 Rizal St, Manila, Metro Manila');
});
