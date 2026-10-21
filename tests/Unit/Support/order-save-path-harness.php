<?php

namespace Tests\Support\OrderSavePath;

/*
|--------------------------------------------------------------------------
| The harness for executing BaseOrderController's save path for real
|--------------------------------------------------------------------------
| tests/Feature/.../OrderControllerTest.php CANNOT run: a Feature test dies at
| tests/TestCase.php:19 on the sqlite connection (no test database, 18 models
| hardcode protected $connection = 'mysql2'). Those Feature tests own the HTTP
| contract and keep it.
|
| What lives here is the substitute gate, and it is NOT a structural gate. An
| in-memory sqlite Capsule stands in for the application's mysql connection and
| nothing else: the production models are used unmodified, so their SoftDeletes
| scope and their `deleting` / `creating` / `created` / `restoring` observers
| all run for real, updateOrCreate() really issues the queries it issues in
| production, and the write path really writes. What the DATABASE owns --
| organization scoping of the catalog, the cross-organization exists rule, the
| HTTP layer's own FormRequest resolution -- is out of reach and stays with the
| FormRequest gates and the Feature tests.
|
| Why an in-memory database and not a mock of SalesOrderItem: the whole point
| of the assertions is WHICH KEY reached updateOrCreate and WHAT NUMBER landed
| in the column. Mocking the static would pin the argument but not the
| consequence -- a mock cannot show that the victim's row was left alone, nor
| that a 2.5 hour line was stored as 2.5. The consequence is what matters, so
| the row itself is the assertion.
|
| One schema serves every consumer of this harness, and it is created fresh per
| test from a scratch file that the teardown deletes. The tables are the ones the
| save path actually touches, with the columns it actually writes:
|
|   sales_orders            the order and its derived `amount`
|   sales_order_items       the lines, and the `qty` / `unit_cost` / `amount`
|                           the server derives on each
|   order_item_breakdowns   a line's slices
|   signatories             createSignatories() deletes and rewrites
|   moneyables              createMoneyable(), from the `created` observer
|   status_flags            recordStatus()
|
| A test file opts in by REQUIRING this file and then registering the two
| returned closures, rather than relying on the require alone: Pest keys a
| beforeEach() on the file that CALLS it (Pest\Support\Backtrace::file(), at
| vendor/pestphp/pest/src/Functions.php:60), and a require is transparent -- a
| beforeEach() at the top level of an included file registers against the
| INCLUDED file and then never fires. So each consuming test file does:
|
|     require_once __DIR__.'/../../Support/order-save-path-harness.php';
|
|     use function Tests\Support\OrderSavePath\callSavePath;
|     // ... one per helper the file uses ...
|
|     beforeEach(orderSavePathSetup());
|     afterEach(orderSavePathTeardown());
|
| The namespace is load-bearing rather than tidy. PHPUnit loads every
| `*Test.php` file into ONE process, so a helper declared at global scope in two
| of them is a fatal error, and -- worse -- a `function_exists` guard around a
| harness helper would turn a future name collision into a silent alias of
| somebody else's function. Under a namespace a collision is impossible and,
| should one ever happen, is a loud fatal.
|
*/

use App\Http\Controllers\Inflows\BaseOrderController;
use App\Http\Requests\Orders\OrderStoreRequest;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use Closure;
use Illuminate\Container\Container;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Facade;
use ReflectionMethod;
use Spatie\Activitylog\ActivityLogger;
use Spatie\Activitylog\Contracts\Activity as ActivityContract;
use Spatie\Activitylog\PendingActivityLog;

const ORDER_SAVE_ORGANIZATION = 4242;

/**
 * The auth user's organization, as generateModelCode() and createMoneyable() read
 * it.
 *
 * A separate class so the auth stub can build one: generateModelCode() does
 * `auser()->organization->id` with no null guard, so leaving this null fails
 * every attempt to SAVE an order -- as opposed to writing a line against an
 * unsaved one, which is all the persistLine gate needs.
 */
class OrderSaveStubOrganization
{
    public int $id = ORDER_SAVE_ORGANIZATION;

    public int $currency_id = 111;
}

/**
 * An auth stub, so auser() resolves without booting the app.
 *
 * `organization` is assigned in the constructor because createMoneyable() reads
 * `auser()->organization?->currency_id` and generateModelCode() reads
 * `auser()->organization->id`; leaving the property undefined would emit a PHP
 * warning on every SalesOrder and SalesOrderItem the tests create.
 */
class OrderSaveStubAuth
{
    public function user(): object
    {
        return new class
        {
            public int $id = 1;

            public int $active_organization_id = ORDER_SAVE_ORGANIZATION;

            public ?object $organization = null;

            public function __construct()
            {
                $this->organization = new OrderSaveStubOrganization;
            }
        };
    }
}

/**
 * Records tracelog() calls instead of writing to Spatie's activity_log.
 *
 * It has to BE an ActivityLogger: the activity() helper is typed
 * `function activity(?string $logName = null): ActivityLogger`, so a stand-in
 * that merely quacks like one is a TypeError. Every fluent setter is overridden
 * as a no-op so nothing in the parent's constructor chain (the activity_log
 * config repository, the log status, the causer resolver) is needed -- what is
 * under test is WHICH description tracelog() received.
 */
class OrderSaveActivityRecorder extends ActivityLogger
{
    /** @var array<int, string> */
    public array $logs = [];

    public function __construct() {}

    public function performedOn(Model $model): static
    {
        return $this;
    }

    public function causedBy(Model|int|string|null $modelOrId): static
    {
        return $this;
    }

    public function withProperties(mixed $properties): static
    {
        return $this;
    }

    public function useLog(?string $logName): static
    {
        return $this;
    }

    public function log(string $description): ?ActivityContract
    {
        $this->logs[] = $description;

        return null;
    }
}

/** The container binding `activity()` resolves; hands back the recorder above. */
class OrderSaveStubPendingActivityLog
{
    public ?OrderSaveActivityRecorder $recorder = null;

    public function logger(): ActivityLogger
    {
        return $this->recorder ??= new OrderSaveActivityRecorder;
    }
}

/** Per-test scratch state, shared by the setup and teardown closures. */
$GLOBALS['order_save_path_harness'] = [];

/**
 * The beforeEach closure: a scratch sqlite database with the save path's schema.
 *
 * RETURN this rather than calling beforeEach() from in here -- see the header for
 * why the call has to live in the consuming file.
 */
function orderSavePathSetup(): Closure
{
    $state = &$GLOBALS['order_save_path_harness'];

    return function () use (&$state) {
        $state['resolver'] = Model::getConnectionResolver();
        $state['dispatcher'] = Model::getEventDispatcher();

        $container = new Container;
        $container->instance(AuthFactory::class, new OrderSaveStubAuth);
        $container->instance(PendingActivityLog::class, new OrderSaveStubPendingActivityLog);
        Container::setInstance($container);

        // A FILE, not ':memory:'. SalesOrder and SalesOrderItem both hardcode
        // protected $connection = 'mysql', and morphMany/hasMany take the
        // connection from the PARENT model, so the harness has to answer to
        // 'default', 'mysql' and 'mysql2' alike -- and each named connection is a
        // separate PDO handle, which for sqlite ':memory:' would be a separate
        // DATABASE. One file, three names.
        $state['database'] = tempnam(sys_get_temp_dir(), 'order-save-path-');

        $capsule = new Capsule($container);
        foreach (['default', 'mysql', 'mysql2'] as $name) {
            $capsule->addConnection([
                'driver' => 'sqlite',
                'database' => $state['database'],
                'prefix' => '',
            ], $name);
        }
        $capsule->setEventDispatcher(new Dispatcher($container));
        $capsule->setAsGlobal();
        $capsule->bootEloquent();

        // SalesOrderItem::boot() may already have run under a null dispatcher --
        // tests/Unit/Requests/Orders/OrderItemRulesTest.php instantiates it -- and
        // registerModelEvent() is a no-op when static::$dispatcher is unset, which
        // would leave `deleting` unregistered and the cascade assertions vacuous.
        Model::clearBootedModels();

        // SalesOrder's `creating` observer wraps generateModelCode() in
        // DB::transaction(), and createMoneyable() runs from the `created`
        // observer. Both are facades, so both need an application instance to
        // resolve 'db' against -- the Capsule's own DatabaseManager answers.
        $container->instance('db', $capsule->getDatabaseManager());
        Facade::setFacadeApplication($container);

        $schema = $capsule->schema();

        $schema->create('sales_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('organization_id');
            $table->string('code')->nullable();
            $table->date('date')->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('organization_branch_id')->nullable();
            $table->unsignedBigInteger('address_id')->nullable();
            $table->string('code_optional')->nullable();
            $table->string('category')->nullable();
            $table->unsignedBigInteger('creator_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $schema->create('sales_order_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('sales_order_id');
            $table->string('item')->nullable();
            $table->string('description')->nullable();
            $table->decimal('qty', 12, 2)->nullable();
            $table->decimal('unit_cost', 15, 2)->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->unsignedInteger('item_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $schema->create('order_item_breakdowns', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('sales_order_item_id');
            $table->string('description')->nullable();
            $table->decimal('qty', 12, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $schema->create('signatories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('organization_id')->nullable();
            $table->string('title')->nullable();
            $table->string('name')->nullable();
            $table->string('position')->nullable();
            $table->string('signatoryable_type')->nullable();
            $table->unsignedBigInteger('signatoryable_id')->nullable();
            $table->unsignedSmallInteger('level')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // SalesOrderItem's `created` observer calls createMoneyable().
        $schema->create('moneyables', function (Blueprint $table) {
            $table->increments('id');
            $table->string('moneyable_type');
            $table->unsignedInteger('moneyable_id');
            $table->unsignedInteger('currency_id')->nullable();
            $table->timestamps();
        });

        $schema->create('status_flags', function (Blueprint $table) {
            $table->increments('id');
            $table->string('flaggable_type');
            $table->unsignedInteger('flaggable_id');
            $table->string('name');
            $table->string('remarks')->nullable();
            $table->date('date')->nullable();
            $table->unsignedInteger('creator_id')->nullable();
            $table->timestamps();
        });
    };
}

/** The afterEach closure: put the container, the resolver and the file back. */
function orderSavePathTeardown(): Closure
{
    $state = &$GLOBALS['order_save_path_harness'];

    return function () use (&$state) {
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);

        if (isset($state['resolver'])) {
            Model::setConnectionResolver($state['resolver']);
        } else {
            Model::unsetConnectionResolver();
        }

        if (isset($state['dispatcher'])) {
            Model::setEventDispatcher($state['dispatcher']);
        } else {
            Model::unsetEventDispatcher();
        }

        Model::clearBootedModels();

        Container::setInstance(null);

        if (isset($state['database']) && file_exists($state['database'])) {
            unlink($state['database']);
        }

        $state = [];
    };
}

/** Call one of the controller's protected save-path helpers for real. */
function callSavePath(string $method, array $arguments)
{
    $controller = new BaseOrderController;

    return (new ReflectionMethod($controller, $method))->invokeArgs($controller, $arguments);
}

/**
 * An order the code under test writes to, WITHOUT saving it.
 *
 * For the helpers that only need $order->id -- persistLine() keys off the id
 * alone -- an unsaved stub is enough, and it keeps the `creating` observer out of
 * the way. The write paths (storeOrder/updateOrder) save the order themselves,
 * so they take a real model and let the observer run; see newOrder() and
 * persistedOrder().
 */
function orderStub(int $id): SalesOrder
{
    $order = new SalesOrder;
    $order->id = $id;

    return $order;
}

/** This order's own lines, exactly as updateOrder() collects them. */
function existingLinesOf(int $orderId)
{
    return SalesOrderItem::where('sales_order_id', $orderId)->get()->keyBy('id');
}

/**
 * A posted particulars row, without an id -- i.e. a newly added line.
 *
 * quantity 2 against a cost of 450.75 is deliberate: the amount is 901.50, so a
 * controller that read the quantity as an int, or that trusted a posted subtotal,
 * lands somewhere an assertion can see. Tests that want the legacy fields present
 * in the payload pass them in themselves.
 */
function postedRow(array $overrides = []): array
{
    return array_merge([
        'id' => null,
        'item_id' => 7,
        'item' => 'Steel Rebar 12mm',
        'description' => 'Grade 40 deformed bar',
        'quantity' => 2,
        'unit_cost_display' => '450.75',
        'breakdowns' => [],
    ], $overrides);
}

/** Raw column value, bypassing Eloquent casts. */
function column(string $table, int $id, string $column)
{
    return Capsule::table($table)->where('id', $id)->value($column);
}

/**
 * How many rows of a table are NOT soft deleted, counted without a model.
 *
 * For contrast with the query that is NOT an assertion: on a soft-deleting model
 * `$model->where(...)->count()` already excludes the deleted row, so comparing it
 * against another scoped query or against a model's relation count holds however
 * the code under test behaved. Count with this and with `Capsule::table(...)->count()`
 * -- literal, trashed included -- and the difference between the two numbers IS
 * the assertion.
 */
function liveRows(string $table): int
{
    return Capsule::table($table)->whereNull('deleted_at')->count();
}

/**
 * A real OrderStoreRequest (or OrderUpdateRequest) carrying $payload.
 *
 * `Request::create()` builds it through the same static factory the framework
 * uses, so `$request->input('item_group')` and the magic `$request->date` read a
 * genuine POST body. It is a REAL FormRequest rather than a stand-in because the
 * write paths type-hint it, and because a stand-in with a hand-rolled input()
 * would quietly skip any parent behaviour the method under test depends on.
 *
 * prepareForValidation() is NOT run: it is the HTTP layer's own pre-processing,
 * and running it here would make these assertions about the request rather than
 * about the controller. The comma stripping it performs is pinned separately in
 * tests/Unit/Requests/Orders/OrderItemRulesTest.php.
 */
function postedOrderRequest(array $payload, string $class = OrderStoreRequest::class)
{
    return $class::create('/', 'POST', $payload);
}

/**
 * An order that EXISTS, for updateOrder() to write.
 *
 * Inserted through the query builder rather than create()d, so the `creating`
 * observer -- and generateModelCode()'s per-year code counter -- stay out of the
 * way of a test that is not about codes. The row still goes through the real
 * schema, so a column the write path forgets is a missing attribute rather than a
 * silently ignored write.
 */
function persistedOrder(int $id, array $overrides = []): SalesOrder
{
    Capsule::table('sales_orders')->insert(array_merge([
        'id' => $id,
        'organization_id' => ORDER_SAVE_ORGANIZATION,
        'code' => "SO{$id}",
        'date' => '2026-01-05',
        'amount' => 0,
        'customer_id' => 1,
        'project_id' => 2,
        'category' => 'sales',
        'creator_id' => 1,
        'created_at' => '2026-01-05 00:00:00',
        'updated_at' => '2026-01-05 00:00:00',
    ], $overrides));

    return SalesOrder::find($id);
}

/** A line row inserted directly, so the write path under test starts from a known state. */
function insertLine(int $id, int $orderId, array $overrides = []): void
{
    Capsule::table('sales_order_items')->insert(array_merge([
        'id' => $id,
        'sales_order_id' => $orderId,
        'item' => 'Existing line',
        'description' => 'd',
        'qty' => 1,
        'unit_cost' => 10,
        'amount' => 10,
        'created_at' => '2026-01-05 00:00:00',
        'updated_at' => '2026-01-05 00:00:00',
    ], $overrides));
}

/**
 * A brand new order, prepared the way store() prepares it.
 *
 * `store()` sets `$order->category = $this->getCategory()` BEFORE calling
 * storeOrder(), and SalesOrder's `creating` observer then feeds that category to
 * generateModelCode() as a hard-typed `string $prefix` -- so an order with no
 * category is a TypeError, not a null prefix. getCategory() itself is
 * moduleCategory($this->kbModulePlural), which reads the application's module
 * registry; that is the HTTP layer's own concern, so the category is named here
 * directly. 'sales' and 'service' are the two values
 * App\Models\Inflows\SalesOrder::getCategoryFolder() accepts.
 *
 * The order is NOT saved: storeOrder() saves it, and it has to for the test to
 * mean anything.
 */
function newOrder(string $category = 'sales'): SalesOrder
{
    $order = new SalesOrder;
    $order->category = $category;

    return $order;
}
