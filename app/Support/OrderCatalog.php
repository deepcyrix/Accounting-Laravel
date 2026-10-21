<?php

namespace App\Support;

use App\Models\Inflows\ProductItem;
use App\Models\Inflows\ServiceItem;

/**
 * The single map describing the catalog an order type draws its items from.
 *
 * Sales Orders and Job Orders differ in exactly one respect that matters to the
 * particulars form: which master list a row's item is chosen from. This map is
 * the only place in the code base allowed to express that difference. The
 * Livewire component, the Blade view and both form requests all read it, so the
 * two modules cannot drift apart.
 *
 * RELATIONSHIP TO moduleCategory() -- read before changing either map.
 *
 * moduleCategory() (app/Helpers/helpers.php:250) answers a different question.
 * It returns the value persisted in a document's `category` column, and that
 * value drives whereCategory() queries, SalesOrder::getTableName() and
 * SalesOrder::getDocumentTypeAttribute(). It is a document-classification fact,
 * not a catalog fact, and it covers invoices and billings as well as orders.
 *
 * This class answers the catalog question, and is the *only* place that knows
 * module -> catalog for order modules. The two maps are deliberately not merged
 * and this class deliberately does not call moduleCategory():
 *
 *  1. moduleCategory() indexes its array with no fallback and hands back null
 *     for a route name, because a route name's module segment is not always a
 *     key of that map. routes/portal-inflows.php:157-158 registers
 *     ->prefix('service-billings')->name('service-invoices.'), so the route is
 *     'portal.service-invoices.store' while ServiceInvoiceController:17 looks up
 *     'service-billings'. Any delegation would have to enumerate that map's keys
 *     to find the module in a route name -- i.e. it would keep a second copy of
 *     the slugs, which is the duplication this class exists to remove.
 *  2. The helper has 8 other call sites (SalesOrderController, JobOrderController,
 *     SalesInvoiceController, ServiceInvoiceController, ProgressInvoiceController,
 *     DebitNoteController, BaseOrderController, BaseInvoiceController). All of
 *     them pass a key that is present today, so giving it a fallback buys this
 *     refactor nothing while changing a shared contract. Worse, a fallback here
 *     is already unsafe in this code base: DebitNoteController:48 builds a module
 *     name as "$invoice->category-invoices", so a service invoice yields
 *     'service-invoices' -- not a key of that map, and moduleCategory() returns
 *     null for it today. A 'sales' default would turn that visible null into a
 *     silently wrong category on a persisted-category query.
 *
 * The trade-off accepted is drift: someone could change 'job-orders' => 'service'
 * in helpers.php and not here. That is not silent -- OrderCatalogTest asserts
 * both maps agree for every mapped module, so the disagreement fails the build.
 */
final class OrderCatalog
{
    /**
     * Catalog type => the particulars master list it draws rows from.
     *
     * 'progress-billing' is a category moduleCategory() can return
     * (for 'progress-billing-invoices') but has no catalog of its own, and is
     * deliberately not a key here. It is unreachable: no module in MODULES
     * resolves to it, and no progress-billing module mounts the particulars
     * form. for('progress-billing') therefore falls through to 'sales' -- if a
     * progress billing ever gains a particulars form, it needs a real entry here
     * first, not a different fallback.
     *
     * @var array<string, array{model: class-string, table: string, slug: string, label: string, permission: string}>
     */
    public const MAP = [
        'sales' => [
            'model' => ProductItem::class,
            'table' => 'product_items',
            'slug' => 'product-items',
            'label' => 'Product Items',
            'permission' => 'list product-items',
        ],
        'service' => [
            'model' => ServiceItem::class,
            'table' => 'service_items',
            'slug' => 'service-items',
            'label' => 'Service Items',
            'permission' => 'list service-items',
        ],
    ];

    /**
     * Module slug => catalog type, for the order modules only.
     *
     * Deliberately narrower than moduleCategory()'s map: 'sales-invoices',
     * 'service-billings' and 'progress-billing-invoices' are not order modules
     * and never mount the particulars form, so they are absent by design and
     * resolve through forModule()'s documented fallback. This map is the
     * authority, not a copy -- see the class docblock.
     *
     * @var array<string, string>
     */
    public const MODULES = [
        'sales-orders' => 'sales',
        'job-orders' => 'service',
    ];

    /**
     * Resolve a catalog type. An unknown or null type falls back to 'sales'.
     *
     * The fallback is the documented contract of this method, not an oversight:
     * the type reaches here from a form request's module field, which is
     * nullable in the database, so null is an expected input rather than a bug.
     * Callers must therefore not use for() to detect a bad type -- it cannot
     * report one. forModule() is the entry point that resolves a type from a
     * module, and the risk of a wrong catalog there is contained instead by
     * matching the module segment exactly and by the test that resolves all 45
     * real sales-orders and job-orders route names.
     *
     * @return array{model: class-string, table: string, slug: string, label: string, permission: string}
     */
    public static function for(?string $type): array
    {
        return self::MAP[$type] ?? self::MAP['sales'];
    }

    /**
     * Resolve a module identifier to a catalog.
     *
     * Accepts either a bare module slug ('job-orders') or a route name
     * ('portal.job-orders.store'), because FormRequest gets the latter from
     * $this->route()->getName(). Matching compares whole dot-separated segments
     * for equality rather than testing for a substring, so a module that merely
     * resembles an order module ('portal.job-orders-audit.store') cannot be
     * handed an order catalog, and a name whose module segment comes last
     * ('portal.job-orders') still resolves. A loose substring test would get both
     * of those wrong: the first onto service_items, the second onto the sales
     * catalog.
     *
     * An unrecognised module falls back to 'sales', the same contract as for().
     * That is safe for the order modules because every one of their real route
     * names is pinned by a test, so a future route that stopped resolving would
     * fail the build rather than quietly validate against product_items.
     *
     * @return array{model: class-string, table: string, slug: string, label: string, permission: string}
     */
    public static function forModule(string $module): array
    {
        $segments = explode('.', $module);

        foreach (self::MODULES as $slug => $type) {
            if (in_array($slug, $segments, true)) {
                return self::for($type);
            }
        }

        return self::for('sales');
    }
}
