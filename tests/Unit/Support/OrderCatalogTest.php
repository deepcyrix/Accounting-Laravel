<?php

use App\Models\Inflows\ProductItem;
use App\Models\Inflows\ServiceItem;
use App\Support\OrderCatalog;

test('sales type maps to the product catalog', function () {
    $catalog = OrderCatalog::for('sales');

    expect($catalog['model'])->toBe(ProductItem::class)
        ->and($catalog['table'])->toBe('product_items')
        ->and($catalog['slug'])->toBe('product-items')
        ->and($catalog['label'])->toBe('Product Items')
        ->and($catalog['permission'])->toBe('list product-items');
});

test('service type maps to the service catalog', function () {
    $catalog = OrderCatalog::for('service');

    expect($catalog['model'])->toBe(ServiceItem::class)
        ->and($catalog['table'])->toBe('service_items')
        ->and($catalog['slug'])->toBe('service-items')
        ->and($catalog['label'])->toBe('Service Items')
        ->and($catalog['permission'])->toBe('list service-items');
});

test('an unknown type falls back to the sales catalog', function () {
    expect(OrderCatalog::for('nonsense')['model'])->toBe(ProductItem::class)
        ->and(OrderCatalog::for(null)['model'])->toBe(ProductItem::class);
});

test('forModule resolves a bare module slug to a catalog', function () {
    expect(OrderCatalog::forModule('sales-orders')['model'])->toBe(ProductItem::class)
        ->and(OrderCatalog::forModule('job-orders')['model'])->toBe(ServiceItem::class);
});

test('forModule resolves every real route name for both order modules', function () {
    // FormRequest gets a route name from $this->route()->getName(), not a bare
    // slug, and an earlier draft of this plan passed that route name straight to
    // moduleCategory(), which indexes its array with no fallback -- it returned
    // null, and the Job Order catalog silently resolved to product_items, so
    // every Job Order save would have failed validation against the wrong table.
    //
    // These are the 45 names `php artisan route:list --name=sales-orders` and
    // --name=job-orders report (23 + 22). Pinning all of them means a new route,
    // or a change to how forModule() matches, cannot quietly hand a Job Order
    // route the product catalog.
    $salesOrdersRoutes = [
        'portal.sales-orders.index', 'portal.sales-orders.store',
        'portal.sales-orders.archives', 'portal.sales-orders.batchDelete',
        'portal.sales-orders.batchForceDelete', 'portal.sales-orders.batchRestore',
        'portal.sales-orders.create', 'portal.sales-orders.export',
        'portal.sales-orders.exportZip', 'portal.sales-orders.forceDelete',
        'portal.sales-orders.import', 'portal.sales-orders.restore',
        'portal.sales-orders.approve', 'portal.sales-orders.downloadPdf',
        'portal.sales-orders.fulfill', 'portal.sales-orders.printPdf',
        'portal.sales-orders.submit', 'portal.sales-orders.upload',
        'portal.sales-orders.viewPdf', 'portal.sales-orders.show',
        'portal.sales-orders.update', 'portal.sales-orders.destroy',
        'portal.sales-orders.edit',
    ];

    $jobOrdersRoutes = [
        'portal.job-orders.index', 'portal.job-orders.store',
        'portal.job-orders.archives', 'portal.job-orders.batchDelete',
        'portal.job-orders.batchForceDelete', 'portal.job-orders.batchRestore',
        'portal.job-orders.create', 'portal.job-orders.export',
        'portal.job-orders.exportZip', 'portal.job-orders.forceDelete',
        'portal.job-orders.restore', 'portal.job-orders.approve',
        'portal.job-orders.downloadPdf', 'portal.job-orders.fulfill',
        'portal.job-orders.printPdf', 'portal.job-orders.submit',
        'portal.job-orders.upload', 'portal.job-orders.viewPdf',
        'portal.job-orders.show', 'portal.job-orders.update',
        'portal.job-orders.destroy', 'portal.job-orders.edit',
    ];

    expect($salesOrdersRoutes)->toHaveCount(23)
        ->and($jobOrdersRoutes)->toHaveCount(22);

    foreach ($salesOrdersRoutes as $route) {
        expect(OrderCatalog::forModule($route)['table'])->toBe('product_items');
    }

    foreach ($jobOrdersRoutes as $route) {
        expect(OrderCatalog::forModule($route)['table'])->toBe('service_items');
    }
});

test('forModule matches a whole module segment, not a substring', function () {
    // A loose substring match would hand these an order catalog. This uses
    // job-orders because 'service' is the *opposite* of the sales fallback, so
    // a false match fails here; the equivalent sales case cannot discriminate,
    // since sales-orders' catalog is the same value the fallback returns.
    expect(OrderCatalog::forModule('portal.job-orders-audit.store')['table'])->toBe('product_items')
        ->and(OrderCatalog::forModule('job-orders-audit')['table'])->toBe('product_items')
        ->and(OrderCatalog::forModule('portal.sales-orders-revision.store')['table'])->toBe('product_items');
});

test('forModule resolves a module segment that is the final segment', function () {
    // The 'portal.job-orders' form has no trailing action segment, so a matcher
    // requiring a dot *after* the slug would drop it onto the sales fallback.
    expect(OrderCatalog::forModule('portal.job-orders')['table'])->toBe('service_items')
        ->and(OrderCatalog::forModule('portal.sales-orders')['table'])->toBe('product_items');
});

test('forModule maps only the two order modules, so sales-invoices is excluded by design', function () {
    // moduleCategory() also knows 'sales-invoices', 'service-billings' and
    // 'progress-billing-invoices'. None of them is an order module and none
    // mounts the particulars form, so they are deliberately absent from
    // OrderCatalog::MODULES and resolve through the fallback rather than by
    // matching. Asserting the exact key list is what makes the exclusion
    // intentional; asserting the catalog alone would prove nothing, because
    // 'sales' is both sales-orders' catalog and the fallback value.
    expect(array_keys(OrderCatalog::MODULES))->toBe(['sales-orders', 'job-orders'])
        ->and(OrderCatalog::forModule('portal.sales-invoices.store')['table'])->toBe('product_items')
        ->and(OrderCatalog::forModule('portal.service-invoices.store')['table'])->toBe('product_items');
});

test('forModule falls back to the sales catalog for an unknown module', function () {
    expect(OrderCatalog::forModule('portal.cash-vouchers.store')['model'])->toBe(ProductItem::class);
});

test('every mapped module resolves to a catalog that exists', function () {
    // moduleCategory() can return 'progress-billing', which is not a catalog
    // type. No module in MODULES resolves to it, and this asserts that stays
    // true: adding 'progress-billing-invoices' => 'progress-billing' would make
    // forModule() fall through to the sales catalog for a module it cannot
    // serve, and this fails instead.
    foreach (array_values(OrderCatalog::MODULES) as $type) {
        expect(OrderCatalog::MAP)->toHaveKey($type);
    }

    expect(array_values(OrderCatalog::MODULES))->not->toContain('progress-billing');
});

test('the mapped module categories agree with moduleCategory', function () {
    // OrderCatalog does not delegate to moduleCategory() -- see the class
    // docblock for why -- so the two maps are kept honest by this test instead.
    // moduleCategory() returns the persisted `category` column value, which for
    // an order also decides its document type (SalesOrder::getDocumentType-
    // Attribute) and its table (SalesOrder::getTableName), so the two must not
    // disagree. This fails if either map is edited alone.
    foreach (OrderCatalog::MODULES as $slug => $type) {
        expect(moduleCategory($slug))->toBe($type);
    }

    expect(moduleCategory('sales-orders'))->toBe('sales')
        ->and(moduleCategory('job-orders'))->toBe('service');
});

test('both catalogs declare the same keys', function () {
    expect(array_keys(OrderCatalog::for('sales')))
        ->toEqual(array_keys(OrderCatalog::for('service')));
});
