<?php

use App\Livewire\Inflows\OrderComponents\OrderItemInput;
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\Inflows\ServiceItem;
use Livewire\Livewire;

beforeEach(function () {
    $this->signInClient();
});

test('mounting with no order yields exactly one blank row', function () {
    Livewire::test(OrderItemInput::class, ['type' => 'sales'])
        ->assertSet('items', [[
            'id' => null,
            'item_id' => null,
            'item' => '',
            'description' => '',
            'quantity' => 1,
            'unit_cost_display' => '',
            'unit_cost' => 0.0,
            'subtotal' => 0.0,
            'breakdowns' => [],
        ]]);
});

test('addRow appends a row and bumps the picker epoch', function () {
    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);
    $before = $component->get('pickerEpoch');

    $component->call('addRow');

    expect($component->get('items'))->toHaveCount(2)
        ->and($component->get('pickerEpoch'))->toBe($before + 1);
});

test('removeRow re-indexes and bumps the picker epoch', function () {
    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);
    $component->call('addRow');
    $component->set('items.1.item', 'second row');
    $before = $component->get('pickerEpoch');

    $component->call('removeRow', 0);

    expect($component->get('items'))->toHaveCount(1)
        // Contiguous indices are required: a sparse array breaks the picker key.
        ->and(array_keys($component->get('items')))->toBe([0])
        ->and($component->get('items.0.item'))->toBe('second row')
        ->and($component->get('pickerEpoch'))->toBe($before + 1);
});

test('removeRow ignores an out of range index', function () {
    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);

    $component->call('removeRow', 99);

    expect($component->get('items'))->toHaveCount(1);
});

test('breakdown rows can be added and removed, re-indexing each time', function () {
    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);

    $component->call('addBreakRow', 0);
    $component->call('addBreakRow', 0);
    expect($component->get('items.0.breakdowns'))->toHaveCount(2);

    $component->set('items.0.breakdowns.1.description', 'keep me');
    $component->call('removeBreakRow', 0, 0);

    expect($component->get('items.0.breakdowns'))->toHaveCount(1)
        ->and(array_keys($component->get('items.0.breakdowns')))->toBe([0])
        ->and($component->get('items.0.breakdowns.0.description'))->toBe('keep me');
});

test('calculateTotals parses a comma formatted display string into unit_cost', function () {
    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);
    $component->set('items.0.unit_cost_display', '1,250.00');

    expect($component->get('items.0.unit_cost'))->toBe(1250.0);
});

test('subtotal keeps fractional quantities intact', function () {
    // duration is decimal(8,2), so a 2.5 hour line is legitimate. The old
    // OrderComponent truncated with intval() and halved it.
    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);
    $component->set('items.0.quantity', 2.5);
    $component->set('items.0.unit_cost_display', '100.00');

    expect($component->get('items.0.subtotal'))->toBe(250.0)
        ->and($component->get('total'))->toBe(250.0);
});

test('total is the sum of every row subtotal', function () {
    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);
    $component->set('items.0.quantity', 3);
    $component->set('items.0.unit_cost_display', '12.50');
    $component->call('addRow');
    $component->set('items.1.quantity', 2);
    $component->set('items.1.unit_cost_display', '10.00');

    expect($component->get('items.0.subtotal'))->toBe(37.5)
        ->and($component->get('items.1.subtotal'))->toBe(20.0)
        ->and($component->get('total'))->toBe(57.5);
});

test('selectItem fills a row from a product item', function () {
    $item = ProductItem::factory()->create([
        'name' => 'Steel Rebar 12mm',
        'description' => 'Grade 40 deformed bar',
        'amount' => 450.75,
        'duration' => 2.5,
    ]);

    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);
    $component->call('selectItem', 0, $item->id);

    expect($component->get('items.0.item_id'))->toBe($item->id)
        ->and($component->get('items.0.item'))->toBe('Steel Rebar 12mm')
        ->and($component->get('items.0.description'))->toBe('Grade 40 deformed bar')
        ->and($component->get('items.0.quantity'))->toBe(2.5)
        ->and($component->get('items.0.unit_cost'))->toBe(450.75)
        ->and($component->get('items.0.subtotal'))->toBe(1126.88); // round(2.5 * 450.75, 2)
});

test('selectItem seeds breakdowns from the catalog item', function () {
    $item = ProductItem::factory()->withBreakdowns(2)->create();

    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);
    $component->call('selectItem', 0, $item->id);

    expect($component->get('items.0.breakdowns'))->toHaveCount(2)
        ->and($component->get('items.0.breakdowns.0.id'))->toBeNull();
});

test('selectItem fills a row from a service item under the service type', function () {
    $item = ServiceItem::factory()->create([
        'name' => 'Site Supervision',
        'amount' => 1200.00,
        'duration' => 3,
    ]);

    $component = Livewire::test(OrderItemInput::class, ['type' => 'service']);
    $component->call('selectItem', 0, $item->id);

    expect($component->get('items.0.item'))->toBe('Site Supervision')
        ->and($component->get('items.0.unit_cost'))->toBe(1200.0);
});

test('selectItem ignores an out of range index', function () {
    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);

    $component->call('selectItem', 7, 1);

    expect($component->get('items'))->toHaveCount(1);
});

test('mounting with an order id loads that order rows and breakdowns', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);
    $line = SalesOrderItem::factory()->create([
        'sales_order_id' => $order->id,
        'item' => 'Existing line',
        'description' => 'Already saved',
        'qty' => 4,
        'unit_cost' => 25.00,
        'amount' => 100.00,
    ]);
    $line->itemBreakdowns()->create(['description' => 'First chunk', 'qty' => '2']);

    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales', 'orderId' => $order->id]);

    expect($component->get('items.0.id'))->toBe($line->id)
        ->and($component->get('items.0.item'))->toBe('Existing line')
        ->and($component->get('items.0.quantity'))->toBe(4)
        ->and($component->get('items.0.breakdowns'))->toHaveCount(1)
        ->and($component->get('items.0.breakdowns.0.description'))->toBe('First chunk')
        ->and($component->get('total'))->toBe(100.0);
});

test('old item_group input beats database rows so a failed save keeps the users work', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);
    SalesOrderItem::factory()->create([
        'sales_order_id' => $order->id,
        'item' => 'From the database',
    ]);

    $this->withSession(['_old_input' => [
        'item_group' => [
            ['item_id' => 7, 'item' => 'Typed by the user', 'description' => 'work in progress',
                'quantity' => 2, 'unit_cost_display' => '10.00'],
        ],
    ]]);

    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales', 'orderId' => $order->id]);

    expect($component->get('items.0.item'))->toBe('Typed by the user')
        ->and($component->get('items.0.description'))->toBe('work in progress');
});

test('type is locked against browser tampering', function () {
    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);

    $component->set('type', 'service');

    expect($component->get('type'))->toBe('sales');
});

test('item options are loaded once and scoped to the active organization', function () {
    ProductItem::factory()->create(['name' => 'Owned item']);

    $component = Livewire::test(OrderItemInput::class, ['type' => 'sales']);

    expect($component->get('itemOptions'))->toHaveCount(1)
        ->and($component->get('itemOptions.0.name'))->toBe('Owned item');
});

test('master list url and label follow the catalog', function () {
    Livewire::test(OrderItemInput::class, ['type' => 'service'])
        ->assertSee(route('portal.service-items.index'))
        ->assertSee('Service Items');

    Livewire::test(OrderItemInput::class, ['type' => 'sales'])
        ->assertSee(route('portal.product-items.index'))
        ->assertSee('Product Items');
});
