<?php

use App\Models\Customer;
use App\Models\Vendor;

beforeEach(function () {
    config(['database.default' => 'mysql']);
    DB::connection('mysql')->beginTransaction();
    $this->signIn();
});

afterEach(function () {
    DB::connection('mysql')->rollBack();
});

test('customers page still renders its filter panel', function () {
    Customer::create(['organization_id' => auser()->active_organization_id, 'company_name' => 'Smoke Customer']);
    $this->get(route('portal.customers.index'))->assertOk()->assertSee('id="filtercanvas"', false);
});

test('vendors page still renders its filter panel', function () {
    Vendor::create(['organization_id' => auser()->active_organization_id, 'company_name' => 'Smoke Vendor']);
    $this->get(route('portal.vendors.index'))->assertOk()->assertSee('id="filtercanvas"', false);
});

test('customers page shows an active filter chip and duplicate option still present', function () {
    $this->get(route('portal.customers.index', ['status' => 'active', 'data_quality' => 'duplicates']))
        ->assertOk()
        ->assertSee('Active Filter')
        ->assertSee('Duplicates');
});
