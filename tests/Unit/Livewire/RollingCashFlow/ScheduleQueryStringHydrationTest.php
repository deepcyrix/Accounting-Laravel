<?php

use App\Livewire\Reports\RollingCashFlow\ScheduleInvoiceCollections;
use App\Livewire\Reports\RollingCashFlow\ScheduleAcknowledgementReceipt;
use App\Livewire\Reports\RollingCashFlow\ScheduleOtherInflows;
use App\Livewire\Reports\RollingCashFlow\SchedulePaymentRequest;
use App\Livewire\Reports\RollingCashFlow\ScheduleBudgetAllocations;
use Livewire\Features\SupportQueryString\SupportQueryString;

use Illuminate\Container\Container;
use Illuminate\Http\Request;
use Livewire\Features\SupportAttributes\SupportAttributes;

function initializedQueryString($component)
{
    $hook = new SupportQueryString();
    $hook->setComponent($component);

    return $hook->getQueryString();
}

function assertSortQueryKeys($component, $sortKey, $directionKey)
{
    $queryString = initializedQueryString($component);

    expect($queryString['sortBy']['as'])->toBe($sortKey);
    expect($queryString['sortDirection']['as'])->toBe($directionKey);
}

it('exposes unique URL sort keys per schedule', function () {
    assertSortQueryKeys(new ScheduleInvoiceCollections(), 'sched_invoice_sort', 'sched_invoice_direction');
    assertSortQueryKeys(new ScheduleAcknowledgementReceipt(), 'sched_ar_sort', 'sched_ar_direction');
    assertSortQueryKeys(new ScheduleOtherInflows(), 'sched_other_sort', 'sched_other_direction');
    assertSortQueryKeys(new SchedulePaymentRequest(), 'sched_pr_sort', 'sched_pr_direction');
    assertSortQueryKeys(new ScheduleBudgetAllocations(), 'sched_ba_sort', 'sched_ba_direction');
});

it('hydrates sort props from the URL sort query keys', function () {
    $previous = Container::getInstance();

    $app = new Container;
    $app->instance('request', Request::create('/', 'GET', [
        'sched_invoice_sort' => 'amount',
        'sched_invoice_direction' => 'desc',
    ]));
    $app->instance('livewire', new class {
        public function isLivewireRequest() { return false; }
    });
    Container::setInstance($app);

    try {
        $component = new ScheduleInvoiceCollections();

        $queryStringHook = new SupportQueryString();
        $queryStringHook->setComponent($component);
        $queryStringHook->mount();

        $attributesHook = new SupportAttributes();
        $attributesHook->setComponent($component);
        $attributesHook->boot();
        $attributesHook->mount();

        expect($component->sortBy)->toBe('amount');
        expect($component->sortDirection)->toBe('desc');
    } finally {
        Container::setInstance($previous);
    }
});
