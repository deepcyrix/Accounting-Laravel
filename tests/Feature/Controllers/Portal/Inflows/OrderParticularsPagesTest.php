<?php

use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use App\Models\Permission;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| The four particulars mount points, as rendered
|--------------------------------------------------------------------------
| The other gate on these four pages is tests/Unit/View/OrderParticularsMountTest,
| which reads the blade SOURCE. This file reads the RENDERED page, which is the
| half the source gate cannot reach: a component that is mounted but renders
| nothing, a name that survives in the template but never reaches the DOM, or a
| row index that is emitted as something other than 0.
|
| Every needle carries false to assertSee, so the comparison is against the raw
| markup. `item_group[0][item_id]` is an HTML attribute value; the escaped form
| would be searched for instead and would never be found.
|
| The needles are the exact substrings OrderItemInput's blade emits for row 0:
|
|   order_item_select_{$index}          the catalog <select> id
|   item_group[{{ $index }}][item_id]   the hidden input carrying the catalog id
|   item_group[{{ $index }}][unit_cost_display]
|   item_group[{{ $index }}][id]        the hidden input carrying the PERSISTED
|                                        line id, which is what makes a repeated
|                                        save idempotent instead of duplicating
|
| NOTHING here is seeded. The four pages need a signed-in client, a
| SalesOrder to edit, and -- because `order_item_select_{$index}` and
| `item_group[{i}][item]`'s hidden variant both sit behind
| `@can($catalogPermission())` -- the catalog permission for the page's own
| catalog. beforeEach() creates exactly those three things. The previous
| version of this file called Database\Seeders\CustomerSeeder and
| Database\Seeders\SolarFlowSeeder, neither of which exists in this repository
| (database/seeders/ holds DatabaseSeeder, ModuleSeeder, RolesAndPermissionsSeeder,
| SampleDataSeeder and VerbSeeder), so the file could not have run even with a
| working database.
|
| NOTE: this file CANNOT RUN -- see the header of the Sales Order controller test
| and tests/Unit/Controllers/Inflows/OrderParticularsPayloadContractTest. No
| assertion below has been executed, and the needles were checked against the
| blade source rather than against real markup.
|
*/

beforeEach(function () {
    // SalesOrderFactory defaults organization_id to 1 and UserFactory defaults
    // active_organization_id to 1, so the two line up without an explicit state.
    // NOT signInClient(): that resolves User::find(2) and depends on rows this
    // file does not create.
    $user = User::factory()->create(['active_organization_id' => 1]);

    // OrderCatalog::for()['permission'] is 'list product-items' for a Sales Order
    // and 'list service-items' for a Job Order, and the blade gates the picker
    // on it. Without these, order_item_select_0 never renders and the create-page
    // assertions would be asserting on a permission failure.
    foreach (['list product-items', 'list service-items'] as $permission) {
        Permission::findOrCreate($permission);
        $user->givePermissionTo($permission);
    }

    $this->actingAs($user);
    $this->withoutExceptionHandling();
});

test('the sales order create page mounts the particulars component', function () {
    ProductItem::factory()->create();

    $this->get(route('portal.sales-orders.create'))
        ->assertOk()
        ->assertViewIs('portal.inflows.sales-orders.create')
        ->assertSee('order_item_select_0', false)
        ->assertSee('item_group[0][item_id]', false)
        ->assertSee('item_group[0][unit_cost_display]', false);
});

test('the job order create page mounts the particulars component', function () {
    ServiceItem::factory()->create();

    $this->get(route('portal.job-orders.create'))
        ->assertOk()
        ->assertViewIs('portal.inflows.job-orders.create')
        ->assertSee('order_item_select_0', false)
        ->assertSee('item_group[0][item_id]', false)
        ->assertSee('item_group[0][unit_cost_display]', false);
});

test('both edit pages render the persisted lines', function () {
    $salesOrder = SalesOrder::factory()->create(['category' => 'sales']);
    $salesOrder->salesOrderItems()->create([
        'item' => 'Sales line', 'description' => 'd',
        'qty' => 1, 'unit_cost' => 10, 'amount' => 10,
    ]);

    $jobOrder = SalesOrder::factory()->create(['category' => 'service']);
    $jobOrder->salesOrderItems()->create([
        'item' => 'Job line', 'description' => 'd',
        'qty' => 1, 'unit_cost' => 20, 'amount' => 20,
    ]);

    $this->get(route('portal.sales-orders.edit', encrypt($salesOrder->code)))
        ->assertOk()
        ->assertSee('Sales line');

    $this->get(route('portal.job-orders.edit', encrypt($jobOrder->code)))
        ->assertOk()
        ->assertSee('Job line');
});

test('the edit page posts the persisted line id so repeated saves are idempotent', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);

    // SalesOrderFactory's afterCreating seeds a random number of lines, so the
    // line created below is not necessarily row 0. Drop the seeds first rather
    // than guess the index.
    $order->salesOrderItems()->delete();

    $line = $order->salesOrderItems()->create([
        'item' => 'Idempotent line', 'description' => 'd',
        'qty' => 1, 'unit_cost' => 10, 'amount' => 10,
    ]);

    // Without this hidden id every save posted a null line id, updateOrCreate
    // matched nothing, and each save added a row.
    $this->get(route('portal.sales-orders.edit', encrypt($order->code)))
        ->assertOk()
        ->assertSee('item_group[0][id]', false)
        ->assertSee('value="'.$line->id.'"', false);
});

test('no page still posts the legacy so_lines json input', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);

    foreach ([
        route('portal.sales-orders.create'),
        route('portal.sales-orders.edit', encrypt($order->code)),
        route('portal.job-orders.create'),
        route('portal.job-orders.edit', encrypt($order->code)),
    ] as $url) {
        $this->get($url)->assertDontSee('so_lines', false);
    }
});

test('no page still posts a browser authored total', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);

    foreach ([
        route('portal.sales-orders.create'),
        route('portal.sales-orders.edit', encrypt($order->code)),
        route('portal.job-orders.create'),
        route('portal.job-orders.edit', encrypt($order->code)),
    ] as $url) {
        $this->get($url)->assertDontSee('total_amount', false);
    }
});

test('each particulars page mounts the shared component under its real name', function () {
    $salesOrder = SalesOrder::factory()->create(['category' => 'sales']);
    $jobOrder = SalesOrder::factory()->create(['category' => 'service']);

    // A Livewire 3 mount renders a wire:snapshot attribute whose JSON names the
    // component that was mounted, so the name is on the page, not just in the
    // template. That is the positive half, and it is the half that can fail.
    //
    // The previous version of this test asserted
    // `assertDontSee("@livewire('order-component'")` -- but no `@livewire(` ever
    // survives into rendered HTML (the directive is resolved server side), so it
    // passed no matter what was mounted. What is asserted instead is the name as
    // it would appear INSIDE a snapshot, where Livewire's attribute escaping has
    // turned the quotes into &quot;. The closing &quot; is what makes this a
    // component NAME and not a prefix: 'order-component' is a prefix of the new
    // 'order-components', so a bare ban would forbid the correct mount.
    //
    // A re-added `@livewire('order-component')` would in any case fatal here --
    // the class is gone, so the mount raises ComponentNotFoundException and the
    // assertOk() above it fails first. tests/Unit/View/OrderParticularsMountTest
    // is what bans the mount at the source level.
    foreach ([
        route('portal.sales-orders.create'),
        route('portal.sales-orders.edit', encrypt($salesOrder->code)),
        route('portal.job-orders.create'),
        route('portal.job-orders.edit', encrypt($jobOrder->code)),
    ] as $url) {
        $this->get($url)
            ->assertOk()
            ->assertSee('inflows.order-components.order-item-input', false)
            ->assertDontSee('&quot;order-component&quot;', false);
    }
});

test('no job order page still carries Knockout bindings', function () {
    $order = SalesOrder::factory()->create(['category' => 'service']);

    // Case-sensitive on purpose: 'hasKnockout' is spelled with a capital K and is
    // still REQUIRED to be passed false by these pages, so a case-insensitive
    // ban would forbid the fix.
    //
    // 'ko.' is NOT asserted, and the reason is the shared layout rather than the
    // page: _layouts/structure/scripts.blade.php:36 still loads
    // https://unpkg.com/tko@4.0.0-alpha3/dist/ko.js on every portal page. The
    // library is shipped whether or not any page binds it, so 'ko.' on a rendered
    // page says nothing about these four files. It IS banned in the source gate,
    // tests/Unit/View/OrderParticularsMountTest, which reads the page and not the
    // layout.
    //
    // data-bind is safe to assert here even though form-group-buttons.blade.php
    // emits it: only when hasKnockout is true, which that same gate pins to false
    // on all four pages.
    $this->get(route('portal.job-orders.edit', encrypt($order->code)))
        ->assertDontSee('data-bind', false)
        ->assertDontSee('applyBindings', false)
        ->assertDontSee('observable', false)
        ->assertDontSee('orderservices', false);
});
