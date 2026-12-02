<?php

use App\Models\Approvable;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Assignee;
use App\Models\Core\Review;
use App\Models\Core\Settings\ApprovalPolicy;
use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\Invoice;
use App\Models\MediaFile;
use App\Models\Outflows\CashVoucher;
use App\Models\Signatory;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Database\Seeders\SampleData\BankingSeeder;
use Database\Seeders\SampleData\Concerns\GeneratesActivityLog;
use Database\Seeders\SampleData\Concerns\GeneratesApprovals;
use Database\Seeders\SampleData\Concerns\GeneratesAttachments;
use Database\Seeders\SampleData\Concerns\GeneratesDates;
use Database\Seeders\SampleData\Concerns\GeneratesDocumentStamp;
use Database\Seeders\SampleData\Concerns\GeneratesStatuses;
use Database\Seeders\SampleData\InflowInvoiceSeeder;
use Database\Seeders\SampleData\OutflowCashVoucherSeeder;
use Database\Seeders\SampleData\OutflowCheckVoucherSeeder;
use Database\Seeders\SampleData\OutflowPettyCashVoucherSeeder;
use Database\Seeders\SampleData\OutflowTelexVoucherSeeder;
use Database\Seeders\SampleData\OutflowVoucherSeeder;
use Database\Seeders\SampleData\SampleDataSeeder;
use Faker\Factory;
use Faker\Generator;
use Illuminate\Auth\AuthManager;
use Illuminate\Config\Repository;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Seeder;
use Illuminate\Encryption\Encrypter;
use Illuminate\Events\Dispatcher;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;
use Psr\Log\NullLogger;
use Spatie\Activitylog\ActivityLogger;
use Spatie\Activitylog\ActivityLogStatus;
use Spatie\Activitylog\CauserResolver;
use Spatie\Activitylog\LogBatch;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\PendingActivityLog;

class SampleDataConfigDouble
{
    public function __construct(
        public string $from = '2025-01-10',
        public string $to = '2025-01-10',
        public string $statusMode = 'mixed',
        public int $creatorId = 42,
    ) {}
}

class SampleDataConcernConfigDouble
{
    public string $from = '2025-01-10';

    public string $to = '2025-01-10';

    public string $statusMode = 'For Approval';

    public function __construct(
        public int $creatorId = 1,
        public bool $withApprovals = true,
        public bool $withAttachments = true,
        public bool $withStamps = true,
        public bool $withAudit = true,
        public bool $uploadFiles = false,
    ) {}

    public function actorsFor(int $organizationId): array
    {
        return [
            'preparer' => User::on('mysql2')->find(11),
            'reviewer' => User::on('mysql2')->find(12),
            'approver' => User::on('mysql2')->find(13),
        ];
    }
}

class SampleDataGuardDouble implements Guard
{
    public ?Authenticatable $user = null;

    public function check(): bool
    {
        return $this->user !== null;
    }

    public function guest(): bool
    {
        return $this->user === null;
    }

    public function user(): ?Authenticatable
    {
        return $this->user;
    }

    public function id(): ?int
    {
        return $this->user?->getAuthIdentifier();
    }

    public function validate(array $credentials = []): bool
    {
        return false;
    }

    public function hasUser(): bool
    {
        return $this->user !== null;
    }

    public function setUser(Authenticatable $user): Guard
    {
        $this->user = $user;

        return $this;
    }
}

class SampleDataActivityCauserResolver extends CauserResolver
{
    public ?User $sampleUser = null;

    public function __construct() {}

    public function resolve(Model|int|string|null $subject = null): ?Model
    {
        return $this->sampleUser;
    }
}

class SampleDataConcernDocument extends Model
{
    protected $table = 'sample_concern_documents';

    protected $connection = 'mysql';

    protected $guarded = [];

    public int $maxApprovals = 5;

    public function assignees(): MorphMany
    {
        return $this->morphMany(Assignee::class, 'assigneable');
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function approvers(): MorphMany
    {
        return $this->morphMany(Approvable::class, 'approvable');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function signatories(): MorphMany
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    public function statusFlags(): MorphMany
    {
        return $this->morphMany(StatusFlag::class, 'flaggable');
    }

    public function approvalPolicy(): ApprovalPolicy
    {
        return new ApprovalPolicy(['max_assignable' => $this->maxApprovals]);
    }
}

class SampleDataConcernGenerator
{
    use GeneratesActivityLog, GeneratesApprovals, GeneratesAttachments, GeneratesDates, GeneratesDocumentStamp, GeneratesStatuses;

    public SampleDataConcernConfigDouble $config;

    public int $organizationId = 10;

    public array $dateRandomValues = [];

    public function __construct(?SampleDataConcernConfigDouble $config = null)
    {
        $this->config = $config ?? new SampleDataConcernConfigDouble;
    }

    public function seedApprovalTrailPublic(SampleDataConcernDocument $document, array $chain, int $organizationId): void
    {
        $this->seedApprovalTrail($document, $chain, $organizationId);
    }

    public function logSamplePublic(SampleDataConcernDocument $document, array $properties, Carbon $at): void
    {
        $this->logSample(
            $document,
            'status changed to For Approval',
            'submitted',
            $at,
            $properties
        );
    }

    public function attachSampleFilesPublic(SampleDataConcernDocument $document, Carbon $at): void
    {
        $this->attachSampleFiles($document, $at, true);
    }

    public function ensurePdfDocumentSettingsPublic(int $organizationId): void
    {
        $this->ensurePdfDocumentSettings($organizationId, 'sample-documents');
    }

    public function attachSignatoriesPublic(SampleDataConcernDocument $document): void
    {
        $this->attachSignatories($document, 'sample-documents', $document->getAttribute('organization_id'));
    }

    public function applyStatusChainPublic(SampleDataConcernDocument $document): array
    {
        return $this->applyStatusChain($document, 'payment-request');
    }

    protected function randomTimestampBetween(int $min, int $max): int
    {
        return (int) array_shift($this->dateRandomValues);
    }
}

function sampleDataConcernDatabase(): array
{
    $app = new Application;
    $repository = new Repository([
        'auth' => [
            'defaults' => ['guard' => 'sample'],
            'guards' => ['sample' => ['driver' => 'sample']],
        ],
        'database' => [
            'default' => 'mysql',
            'connections' => [
                'mysql' => [
                    'driver' => 'sqlite',
                    'database' => ':memory:',
                ],
                'mysql2' => [
                    'driver' => 'sqlite',
                    'database' => ':memory:',
                ],
            ],
        ],
        'filesystems' => [
            'default' => 'local',
        ],
        'activitylog' => [
            'enabled' => true,
            'default_log_name' => 'default',
            'default_auth_driver' => null,
            'activity_model' => Activity::class,
            'table_name' => 'activity_log',
            'database_connection' => 'mysql',
            'subject_returns_soft_deleted_models' => false,
        ],
    ]);
    $app->instance('config', $repository);
    $app->instance('log', new NullLogger);

    $guard = new SampleDataGuardDouble;
    $auth = new AuthManager($app);
    $auth->extend('sample', fn () => $guard);
    $app->instance('auth', $auth);
    $app->instance(AuthFactory::class, $auth);

    $capsule = new Capsule($app);
    $connectionConfig = [
        'driver' => 'sqlite',
        'database' => ':memory:',
    ];
    $capsule->addConnection($connectionConfig, 'mysql');
    $capsule->addConnection($connectionConfig, 'mysql2');
    $capsule->setAsGlobal();
    $capsule->bootEloquent();
    $app->instance('db', $capsule->getDatabaseManager());
    $repository->set('database.default', 'mysql');

    if (! class_exists('Log')) {
        class_alias(Log::class, 'Log');
    }

    $causerResolver = new SampleDataActivityCauserResolver;
    $status = new ActivityLogStatus($repository);
    $logger = new ActivityLogger($repository, $status, new LogBatch, $causerResolver);
    $app->instance(PendingActivityLog::class, new PendingActivityLog($logger, $status));

    Application::setInstance($app);
    Facade::setFacadeApplication($app);

    $connection = $capsule->getDatabaseManager()->connection('mysql');
    $schema = $connection->getSchemaBuilder();
    $schema->create('users', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('active_organization_id')->nullable();
        $table->string('first_name')->nullable();
        $table->string('last_name')->nullable();
        $table->string('email')->nullable();
        $table->string('password')->nullable();
        $table->softDeletes();
    });
    $schema->create('organizations', function (Blueprint $table) {
        $table->id();
        $table->string('name')->nullable();
        $table->softDeletes();
    });
    $schema->create('organization_user', function (Blueprint $table) {
        $table->unsignedBigInteger('organization_id');
        $table->unsignedBigInteger('user_id');
    });
    $schema->create('sample_concern_documents', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('code');
        $table->string('document_type')->nullable();
        $table->timestamps();
    });
    $schema->create('user_positions', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('organization_id');
        $table->string('position')->nullable();
        $table->timestamps();
    });
    $schema->create('assignees', function (Blueprint $table) {
        $table->id();
        $table->string('code')->nullable();
        $table->unsignedBigInteger('organization_id');
        $table->nullableMorphs('assigneable');
        $table->unsignedBigInteger('assignee_id');
        $table->unsignedBigInteger('creator_id');
        $table->timestamp('assigned_date')->nullable();
        $table->string('type')->nullable();
        $table->timestamps();
    });
    $schema->create('reviews', function (Blueprint $table) {
        $table->id();
        $table->string('code')->nullable();
        $table->unsignedBigInteger('organization_id');
        $table->morphs('reviewable');
        $table->unsignedBigInteger('reviewer_id');
        $table->unsignedBigInteger('creator_id');
        $table->string('decision');
        $table->text('description')->nullable();
        $table->timestamp('reviewed_at')->nullable();
        $table->timestamps();
    });
    $schema->create('approvables', function (Blueprint $table) {
        $table->id();
        $table->string('code')->nullable();
        $table->unsignedBigInteger('organization_id');
        $table->nullableMorphs('approvable');
        $table->string('first_name')->nullable();
        $table->string('last_name')->nullable();
        $table->string('position')->nullable();
        $table->text('remarks')->nullable();
        $table->unsignedBigInteger('creator_id');
        $table->timestamp('date_approved')->nullable();
        $table->string('type');
        $table->timestamps();
    });
    $schema->create('media_files', function (Blueprint $table) {
        $table->id();
        $table->uuid('uuid')->nullable();
        $table->string('name');
        $table->nullableMorphs('mediable');
        $table->string('disk')->nullable();
        $table->string('attachment')->nullable();
        $table->string('document_link')->nullable();
        $table->string('type')->nullable();
        $table->text('remarks')->nullable();
        $table->unsignedBigInteger('creator_id');
        $table->timestamps();
    });
    $schema->create('signatories', function (Blueprint $table) {
        $table->id();
        $table->string('code')->nullable();
        $table->unsignedBigInteger('organization_id');
        $table->string('title')->nullable();
        $table->string('name');
        $table->string('position')->nullable();
        $table->nullableMorphs('signatoryable');
        $table->unsignedSmallInteger('level');
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('default_signatories', function (Blueprint $table) {
        $table->id();
        $table->string('code')->nullable();
        $table->unsignedBigInteger('organization_id');
        $table->string('document_type');
        $table->string('title');
        $table->string('name')->nullable();
        $table->string('position')->nullable();
        $table->unsignedSmallInteger('level');
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('pdf_document_settings', function (Blueprint $table) {
        $table->id();
        $table->string('code')->nullable();
        $table->unsignedBigInteger('organization_id');
        $table->string('document_type');
        $table->json('category_ids')->nullable();
        $table->boolean('show_document_stamp')->default(true);
        $table->boolean('show_prepared_by')->default(true);
        $table->boolean('show_reviewed_by')->default(true);
        $table->boolean('show_approved_by')->default(true);
        $table->boolean('show_received_by')->default(true);
        $table->boolean('show_manual_approver')->default(true);
        $table->unsignedBigInteger('creator_id');
        $table->timestamps();
    });
    $schema->create('status_flags', function (Blueprint $table) {
        $table->id();
        $table->nullableMorphs('flaggable');
        $table->string('name');
        $table->text('remarks')->nullable();
        $table->date('date');
        $table->unsignedBigInteger('creator_id');
        $table->timestamps();
    });
    $schema->create('activity_log', function (Blueprint $table) {
        $table->id();
        $table->string('log_name')->nullable();
        $table->text('description');
        $table->nullableMorphs('subject');
        $table->string('event')->nullable();
        $table->nullableMorphs('causer');
        $table->json('properties')->nullable();
        $table->uuid('batch_uuid')->nullable();
        $table->timestamps();
    });

    $globalSchema = $capsule->getDatabaseManager()->connection('mysql2')->getSchemaBuilder();
    $globalSchema->create('users', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('active_organization_id')->nullable();
        $table->string('first_name')->nullable();
        $table->string('last_name')->nullable();
        $table->string('email')->nullable();
        $table->string('password')->nullable();
        $table->softDeletes();
    });
    $globalSchema->create('organizations', function (Blueprint $table) {
        $table->id();
        $table->string('name')->nullable();
        $table->softDeletes();
    });
    $globalSchema->create('organization_user', function (Blueprint $table) {
        $table->unsignedBigInteger('organization_id');
        $table->unsignedBigInteger('user_id');
    });

    return [$app, $connection, $guard, $causerResolver];
}

function sampleDataRealRelationDatabase(): array
{
    [$app, $connection] = sampleDataConcernDatabase();
    $schema = $connection->getSchemaBuilder();

    $schema->create('cash_vouchers', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('code');
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('payment_requests', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('code');
        $table->string('code_optional')->nullable();
        $table->string('mop');
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('cash_voucher_payment_request', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('cash_voucher_id');
        $table->unsignedBigInteger('payment_request_id');
        $table->decimal('amount', 15, 2)->default(0);
        $table->timestamps();
    });
    $schema->create('sample_persisted_invoices', function (Blueprint $table) {
        $table->id();
        $table->decimal('total', 15, 2)->default(0);
        $table->decimal('ptd', 15, 2)->default(0);
        $table->decimal('balance', 15, 2)->default(0);
        $table->string('collection_status')->default('unpaid');
        $table->timestamps();
    });
    $schema->create('collection_histories', function (Blueprint $table) {
        $table->id();
        $table->decimal('amount', 15, 2)->default(0);
        $table->timestamps();
    });
    $schema->create('sample_persisted_invoice_collection_history', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('invoice_id');
        $table->unsignedBigInteger('collection_history_id');
        $table->decimal('amount', 15, 2)->default(0);
        $table->timestamps();
    });

    return [$app, $connection];
}

function sampleDataBankingDatabase(): array
{
    [$app, $connection, $guard] = sampleDataConcernDatabase();
    $schema = $connection->getSchemaBuilder();
    $globalConnection = app('db')->connection('mysql2');
    $globalSchema = $globalConnection->getSchemaBuilder();
    $encrypter = new Encrypter(str_repeat('a', 32), 'AES-256-CBC');

    $app->instance('encrypter', $encrypter);
    $app->make('config')->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
    $app->make('config')->set('app.cipher', 'AES-256-CBC');

    $globalSchema->create('banks', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('alias')->nullable();
    });
    $globalSchema->create('currencies', function (Blueprint $table) {
        $table->id();
        $table->string('iso_code');
    });
    $schema->create('account_types', function (Blueprint $table) {
        $table->id();
        $table->string('name');
    });
    $schema->create('bank_accounts', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->unsignedBigInteger('bank_id');
        $table->text('account_number');
        $table->unsignedBigInteger('currency_id')->nullable();
        $table->string('currency_code')->nullable();
        $table->decimal('opening_balance', 15, 2)->default(0);
        $table->date('opening_date');
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('bank_balances', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('code')->unique();
        $table->unsignedBigInteger('bank_account_id');
        $table->date('date');
        $table->decimal('balance', 15, 2)->default(0);
        $table->string('status')->default('running');
        $table->text('remarks')->nullable();
        $table->timestamps();
    });
    $schema->create('bank_transactions', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('code')->unique();
        $table->unsignedBigInteger('level')->default(1);
        $table->date('date');
        $table->string('desc');
        $table->decimal('withdrawal', 15, 2)->nullable();
        $table->decimal('deposit', 15, 2)->nullable();
        $table->decimal('vat_input', 15, 2)->nullable();
        $table->decimal('vat_output', 15, 2)->nullable();
        $table->decimal('balance', 15, 2)->default(0);
        $table->string('reference')->nullable();
        $table->text('remarks')->nullable();
        $table->unsignedBigInteger('bank_account_id');
        $table->unsignedBigInteger('creator_id');
        $table->string('data_source')->default('manual');
        $table->string('recon_status')->default('unreconciled');
        $table->unsignedBigInteger('bank_recon_id')->nullable();
        $table->decimal('conversion_rate', 20, 2)->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('transactables', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('bank_transaction_id');
        $table->string('transactable_type');
        $table->unsignedBigInteger('transactable_id');
        $table->decimal('outstanding_amount', 20, 2)->nullable();
        $table->decimal('allocated_amount', 20, 2)->nullable();
        $table->timestamps();
    });
    $schema->create('invoices', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('code');
        $table->unsignedBigInteger('tax_code_id')->nullable();
        $table->decimal('total', 15, 2)->default(0);
        $table->decimal('total_lewt', 15, 2)->nullable();
        $table->timestamps();
        $table->softDeletes();
    });

    foreach (['acknowledgement_receipts', 'other_inflows', 'payment_requests', 'cash_vouchers', 'check_vouchers', 'telex_vouchers', 'vouchers', 'budget_allocations', 'petty_cash_vouchers'] as $tableName) {
        $schema->create($tableName, function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('code');
            $table->decimal('total_amt', 15, 2)->nullable();
            $table->decimal('ewt', 15, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    sampleDataConcernInsertUsers($connection);
    $guard->setUser(User::findOrFail(1));
    $globalConnection->table('banks')->insert(['id' => 1, 'name' => 'Sample Bank', 'alias' => 'SCB']);
    $globalConnection->table('currencies')->insert(['id' => 111, 'iso_code' => 'PHP']);
    $connection->table('account_types')->insert(['id' => 1, 'name' => 'Current Account']);
    $connection->table('bank_accounts')->insert([
        'id' => 1,
        'organization_id' => 10,
        'bank_id' => 1,
        'account_number' => $encrypter->encrypt('9876543210'),
        'currency_id' => 111,
        'currency_code' => 'PHP',
        'opening_balance' => 1000,
        'opening_date' => '2025-01-10',
    ]);

    $connection->table('bank_transactions')->insert([
        [
            'id' => 1,
            'organization_id' => 10,
            'code' => 'OTHER-1',
            'level' => 1,
            'date' => '2025-01-09',
            'desc' => 'Other account',
            'deposit' => 100,
            'balance' => 1100,
            'reference' => 'OTHER-1',
            'bank_account_id' => 99,
            'creator_id' => 1,
        ],
        [
            'id' => 2,
            'organization_id' => 10,
            'code' => 'OTHER-2',
            'level' => 1,
            'date' => '2025-01-09',
            'desc' => 'Other account',
            'deposit' => 100,
            'balance' => 1200,
            'reference' => 'OTHER-2',
            'bank_account_id' => 99,
            'creator_id' => 1,
        ],
    ]);

    foreach (range(1, 4) as $id) {
        $connection->table('invoices')->insert([
            'id' => $id,
            'organization_id' => 10,
            'code' => "INVOICE-{$id}",
            'total' => 500000,
            'total_lewt' => 500000,
        ]);
        $connection->table('cash_vouchers')->insert([
            'id' => $id,
            'organization_id' => 10,
            'code' => "VOUCHER-{$id}",
            'total_amt' => 500000,
            'ewt' => 0,
        ]);
    }
    $connection->table('invoices')->insert([
        'id' => 91,
        'organization_id' => 20,
        'code' => 'OUTSIDE-INVOICE',
        'total' => 500000,
        'total_lewt' => 500000,
    ]);
    $connection->table('cash_vouchers')->insert([
        'id' => 91,
        'organization_id' => 20,
        'code' => 'OUTSIDE-VOUCHER',
        'total_amt' => 500000,
        'ewt' => 0,
    ]);

    return [$app, $connection, $guard];
}

function sampleDataBankingCreationDatabase(): array
{
    [$app, $connection, $guard] = sampleDataConcernDatabase();
    $schema = $connection->getSchemaBuilder();
    $globalConnection = app('db')->connection('mysql2');
    $globalSchema = $globalConnection->getSchemaBuilder();
    $encrypter = new Encrypter(str_repeat('a', 32), 'AES-256-CBC');
    $events = new Dispatcher($app);
    $app->instance('events', $events);
    $app->make('db')->setEventDispatcher($events);
    Model::clearBootedModels();
    Model::setEventDispatcher($events);

    $app->instance('encrypter', $encrypter);
    $app->instance(Generator::class, Factory::create());
    $app->make('config')->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
    $app->make('config')->set('app.cipher', 'AES-256-CBC');

    $globalSchema->create('banks', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('alias')->nullable();
        $table->timestamps();
    });
    $globalSchema->create('currencies', function (Blueprint $table) {
        $table->id();
        $table->unsignedSmallInteger('priority')->default(1);
        $table->string('iso_code')->unique();
        $table->string('name');
        $table->string('symbol');
        $table->unsignedTinyInteger('subunit')->default(2);
        $table->unsignedInteger('subunit_to_unit')->default(100);
        $table->boolean('symbol_first')->default(true);
        $table->string('html_entity')->nullable();
        $table->string('decimal_mark')->default('.');
        $table->string('thousands_separator')->default(',');
        $table->string('iso_numeric')->nullable();
        $table->timestamps();
    });
    $schema->create('account_types', function (Blueprint $table) {
        $table->id();
        $table->string('name');
    });
    $schema->create('bank_accounts', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->unsignedBigInteger('bank_id');
        $table->text('account_number');
        $table->unsignedBigInteger('account_type_id');
        $table->unsignedBigInteger('currency_id');
        $table->string('currency_code');
        $table->unsignedBigInteger('creator_id');
        $table->string('label');
        $table->enum('status', ['active', 'inactive', 'closed'])->default('active');
        $table->decimal('opening_balance', 15, 2)->default(0);
        $table->date('opening_date');
        $table->decimal('conversion_rate', 20, 2)->default(1);
        $table->text('description')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('bank_balances', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('code')->unique();
        $table->unsignedBigInteger('bank_account_id');
        $table->date('date');
        $table->decimal('balance', 15, 2)->default(0);
        $table->enum('status', ['beginning', 'running', 'confirmed'])->default('running');
        $table->text('remarks')->nullable();
        $table->timestamps();
    });
    $schema->create('bank_statements', function (Blueprint $table) {
        $table->id();
        $table->date('date');
        $table->string('ref')->nullable();
        $table->text('description')->nullable();
        $table->text('remarks')->nullable();
        $table->unsignedBigInteger('bank_account_id');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
    $schema->create('bank_transactions', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('code')->unique();
        $table->string('code_optional')->nullable();
        $table->unsignedBigInteger('level')->default(1);
        $table->date('date');
        $table->string('desc');
        $table->decimal('withdrawal', 15, 2)->nullable();
        $table->decimal('deposit', 15, 2)->nullable();
        $table->decimal('vat_input', 15, 2)->nullable();
        $table->decimal('vat_output', 15, 2)->nullable();
        $table->decimal('balance', 15, 2)->default(0);
        $table->string('reference')->nullable();
        $table->text('remarks')->nullable();
        $table->unsignedBigInteger('bank_account_id');
        $table->unsignedBigInteger('creator_id');
        $table->string('data_source')->default('manual');
        $table->string('recon_status')->default('unreconciled');
        $table->unsignedBigInteger('bank_recon_id')->nullable();
        $table->decimal('conversion_rate', 20, 2)->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('bank_recons', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->unsignedBigInteger('organization_id');
        $table->unsignedBigInteger('bank_account_id');
        $table->enum('status', ['unreconciled', 'reconciled'])->default('unreconciled');
        $table->decimal('outstanding_balance', 20, 2)->default(0);
        $table->timestamps();
    });
    $schema->create('transactables', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('bank_transaction_id');
        $table->string('transactable_type');
        $table->unsignedBigInteger('transactable_id');
        $table->decimal('outstanding_amount', 20, 2)->nullable();
        $table->decimal('allocated_amount', 20, 2)->nullable();
        $table->timestamps();
    });
    $schema->create('moneyables', function (Blueprint $table) {
        $table->id();
        $table->string('moneyable_type');
        $table->unsignedBigInteger('moneyable_id');
        $table->unsignedBigInteger('currency_id');
        $table->timestamps();
    });
    $schema->create('customers', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('first_name')->nullable();
        $table->string('last_name')->nullable();
        $table->string('company_name')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('vendors', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('first_name')->nullable();
        $table->string('last_name')->nullable();
        $table->string('company_name')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('invoices', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->string('code_optional')->nullable();
        $table->unsignedBigInteger('organization_id');
        $table->unsignedBigInteger('customer_id');
        $table->unsignedBigInteger('sales_order_id')->nullable();
        $table->unsignedBigInteger('project_id')->nullable();
        $table->unsignedBigInteger('tax_code_id')->nullable();
        $table->unsignedBigInteger('creator_id');
        $table->date('inv_date');
        $table->date('due_date');
        $table->string('reference')->nullable();
        $table->decimal('exvat', 15, 2)->default(0);
        $table->decimal('vatable', 15, 2)->default(0);
        $table->decimal('vatz', 15, 2)->default(0);
        $table->decimal('vatx', 15, 2)->default(0);
        $table->decimal('ptd', 15, 2)->default(0);
        $table->decimal('balance', 15, 2)->default(0);
        $table->decimal('subtotal', 15, 2)->default(0);
        $table->decimal('vat', 15, 2)->default(0);
        $table->decimal('total', 15, 2)->default(0);
        $table->decimal('ewt', 15, 2)->default(0);
        $table->decimal('subtotal_sales', 15, 2)->default(0);
        $table->decimal('total_lewt', 15, 2)->default(0);
        $table->string('category')->default('sales');
        $table->string('collection_status')->default('unpaid');
        $table->text('remarks')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
    $schema->create('cash_vouchers', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->string('code_optional')->nullable();
        $table->date('date');
        $table->unsignedBigInteger('payment_request_id')->nullable();
        $table->unsignedBigInteger('organization_id');
        $table->unsignedBigInteger('payee_id');
        $table->decimal('total_amt', 15, 2)->default(0);
        $table->decimal('ewt', 15, 2)->default(0);
        $table->text('remarks')->nullable();
        $table->unsignedBigInteger('creator_id');
        $table->timestamps();
        $table->softDeletes();
    });

    foreach (['acknowledgement_receipts', 'other_inflows', 'payment_requests', 'check_vouchers', 'telex_vouchers', 'vouchers', 'budget_allocations', 'petty_cash_vouchers'] as $tableName) {
        $schema->create($tableName, function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('code');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    sampleDataConcernInsertUsers($connection);
    $outsideUser = User::findOrFail(99);
    $guard->setUser($outsideUser);
    $connection->table('organizations')->insert(['id' => 20, 'name' => 'Outside Organization']);
    $globalConnection->table('organizations')->insert(['id' => 20, 'name' => 'Outside Organization']);
    $connection->table('account_types')->insert(['id' => 1, 'name' => 'Current Account']);
    $connection->table('customers')->insert([
        ['id' => 1, 'organization_id' => 10, 'first_name' => 'Sample', 'last_name' => 'Customer'],
        ['id' => 91, 'organization_id' => 20, 'first_name' => 'Outside', 'last_name' => 'Customer'],
    ]);
    $connection->table('vendors')->insert([
        ['id' => 1, 'organization_id' => 10, 'first_name' => 'Sample', 'last_name' => 'Vendor'],
        ['id' => 91, 'organization_id' => 20, 'first_name' => 'Outside', 'last_name' => 'Vendor'],
    ]);

    return [$app, $connection, $guard, $outsideUser];
}

function sampleDataConcernInsertUsers($connection): void
{
    $connections = [$connection, app('db')->connection('mysql2')];
    $organizationUsers = [];

    for ($id = 1; $id <= 8; $id++) {
        $organizationUsers[] = ['organization_id' => 10, 'user_id' => $id];
    }
    foreach ([11, 12, 13] as $id) {
        $organizationUsers[] = ['organization_id' => 10, 'user_id' => $id];
    }

    $users = [
        [
            'id' => 1,
            'active_organization_id' => 10,
            'first_name' => 'Sample',
            'last_name' => 'Creator',
        ],
        ...array_map(fn (int $id) => [
            'id' => $id,
            'active_organization_id' => 10,
            'first_name' => "User{$id}",
            'last_name' => 'Reviewer',
        ], range(2, 8)),
        ...array_map(fn (int $id) => [
            'id' => $id,
            'active_organization_id' => 10,
            'first_name' => "User{$id}",
            'last_name' => 'Sample Actor',
        ], [11, 12, 13]),
        [
            'id' => 99,
            'active_organization_id' => 20,
            'first_name' => 'Outside',
            'last_name' => 'Member',
        ],
    ];

    foreach ($connections as $databaseConnection) {
        $databaseConnection->table('organizations')->insert(['id' => 10, 'name' => 'Sample Organization']);
        $databaseConnection->table('users')->insert($users);
        $databaseConnection->table('organization_user')->insert($organizationUsers);
    }
}

function tearDownSampleDataConcernDatabase(): void
{
    Facade::clearResolvedInstances();
    Facade::setFacadeApplication(null);
    Application::setInstance(null);
    Model::unsetConnectionResolver();
}

class SampleDataGeneratorDouble
{
    use GeneratesDates, GeneratesStatuses;

    public SampleDataConfigDouble $config;

    public array $dateRandomValues = [];

    public array $statusRandomValues = [];

    public int $organizationId = 10;

    public function __construct(string $from, string $to, string $statusMode = 'mixed')
    {
        $this->config = new SampleDataConfigDouble($from, $to, $statusMode);
    }

    public function randomTimestamp(?string $minStart = null, ?string $maxEnd = null): Carbon
    {
        return $this->randomDateTime($minStart, $maxEnd);
    }

    public function chainDatesPublic(int $count, ?string $minStart = null, ?string $maxEnd = null): array
    {
        return $this->chainDates($count, $minStart, $maxEnd);
    }

    public function sampleCodePublic(string $prefix, int|string $index): string
    {
        return $this->sampleCode($prefix, $index);
    }

    public function targetIndexPublic(string $family): int
    {
        return $this->targetIndex($family);
    }

    public function isApprovedStepPublic(array $step): bool
    {
        return $this->isApprovedStep($step);
    }

    public function rangeBoundsPublic(): array
    {
        return [$this->rangeStart(), $this->rangeEnd()];
    }

    protected function randomTimestampBetween(int $min, int $max): int
    {
        return (int) array_shift($this->dateRandomValues);
    }

    protected function randomStatusIndex(): int
    {
        return $this->statusRandomValues === []
            ? mt_rand(1, 100)
            : array_shift($this->statusRandomValues);
    }
}

function sampleDataGenerator(string $from, string $to, string $statusMode = 'mixed'): SampleDataGeneratorDouble
{
    return new SampleDataGeneratorDouble($from, $to, $statusMode);
}

class SampleDataUserDouble extends User
{
    public int $saveQuietlyCalls = 0;

    public function save(array $options = []): bool
    {
        return true;
    }

    public function saveQuietly(array $options = []): bool
    {
        $this->saveQuietlyCalls++;

        return true;
    }
}

class SampleDataRecordingSeeder extends Seeder
{
    public SampleDataSeeder $config;

    public int $organizationId;

    public static array $runs = [];

    public function run(): void
    {
        self::$runs[] = [
            'creator_id' => $this->config->creatorId,
            'organization_id' => $this->organizationId,
            'bank_account_prepared' => $this->config->bankAccountPrepared,
        ];
    }
}

class SampleDataThrowingSeeder extends SampleDataRecordingSeeder
{
    public function run(): void
    {
        parent::run();

        throw new RuntimeException('seed failure');
    }
}

class SampleDataSeederDouble extends SampleDataSeeder
{
    public array $resolvedOrganizationIds = [];

    public array $warningMessages = [];

    public ?User $authenticatedUser = null;

    public ?int $permissionsTeamId = null;

    public array $transactionConnections = [];

    public bool $bankAccountPrepared = false;

    protected function applyEnvironmentOverrides(): void {}

    protected function resolveOrganizationIds(): array
    {
        return $this->resolvedOrganizationIds;
    }

    protected function warn(string $message): void
    {
        $this->warningMessages[] = $message;
    }

    protected function currentAuthenticatedUser(): ?User
    {
        return $this->authenticatedUser;
    }

    protected function authenticate(User $user): void
    {
        $this->authenticatedUser = $user;
    }

    protected function logout(): void
    {
        $this->authenticatedUser = null;
    }

    protected function currentPermissionsTeamId(): int|string|null
    {
        return $this->permissionsTeamId;
    }

    protected function setPermissionsTeamId($teamId): void
    {
        $this->permissionsTeamId = $teamId;
    }

    protected function reportException(Throwable $exception): void {}

    protected function prepareBankAccount(int $organizationId): void
    {
        $this->bankAccountPrepared = true;
    }

    protected function prepareBankAccountInTransactions(int $organizationId): void
    {
        $this->prepareBankAccount($organizationId);
    }

    protected function transaction(string $connection, Closure $callback): mixed
    {
        $this->transactionConnections[] = $connection;

        return $callback();
    }
}

class SampleDataActorsSeederDouble extends SampleDataSeeder
{
    public array $warningMessages = [];

    protected function applyEnvironmentOverrides(): void {}

    public function resolveOrganizationIdsForTest(): array
    {
        return $this->resolveOrganizationIds();
    }

    public function resolveCreatorForTest(int $organizationId, ?int $explicit = null): ?User
    {
        return $this->resolveCreator($organizationId, $explicit);
    }

    protected function warn(string $message): void
    {
        $this->warningMessages[] = $message;
    }
}

class SampleDataOrchestrationSeederDouble extends SampleDataSeederDouble
{
    public ?User $resolvedCreator = null;

    protected function resolveCreator(int $organizationId, ?int $explicit): ?User
    {
        return $this->resolvedCreator;
    }
}

class SampleDataCreatorSeederDouble extends SampleDataSeederDouble
{
    public function resolveCreatorForTest(int $organizationId, ?int $explicit): ?User
    {
        return $this->resolveCreator($organizationId, $explicit);
    }
}

class SampleDataRealCashVoucherSeeder extends OutflowCashVoucherSeeder
{
    public function linkForTest(CashVoucher $voucher, Vendor $vendor, ?TaxCode $taxCode, float $total, Carbon $at): void
    {
        $this->linkPaymentRequest($voucher, $vendor, $taxCode, $total, $at);
    }

    public function mopForTest(): string
    {
        return $this->voucherMop();
    }
}

class SampleDataPersistedInvoice extends Model
{
    protected $table = 'sample_persisted_invoices';

    protected $guarded = [];

    public $timestamps = true;

    public function histories()
    {
        return $this->belongsToMany(
            CollectionHistory::class,
            'sample_persisted_invoice_collection_history',
            'invoice_id',
            'collection_history_id'
        )->withPivot('amount');
    }
}

class SampleDataInvoiceSeederDouble extends InflowInvoiceSeeder
{
    public function recomputeForTest(Model $invoice): void
    {
        $this->recomputeInvoiceCollections($invoice);
    }
}

test('sample data seeder is guarded by sample data and environment settings', function () {
    $source = file_get_contents(dirname(__DIR__, 2).'/database/seeders/DatabaseSeeder.php');

    expect($source)->toMatch(
        "/if\s*\(\s*filter_var\(\s*env\('SAMPLE_DATA',\s*false\),\s*FILTER_VALIDATE_BOOLEAN\s*\)\s*\|\|\s*env\('APP_ENV'\)\s*===\s*'local'\s*\)\s*\{\s*\\x24this->call\(SampleDataSeeder::class\);\s*\}/"
    );
});

test('only filters the seeder registry', function () {
    $seeder = new SampleDataOrchestrationSeederDouble;
    $seeder->resolvedOrganizationIds = [77];
    $seeder->resolvedCreator = tap(new SampleDataUserDouble, function (User $creator) {
        $creator->forceFill(['id' => 42, 'active_organization_id' => 55]);
    });
    $seeder->only = ['included'];
    $seeder->seeders = [
        'included' => SampleDataRecordingSeeder::class,
        'excluded' => SampleDataRecordingSeeder::class,
    ];
    SampleDataRecordingSeeder::$runs = [];

    $seeder->run();

    $runs = SampleDataRecordingSeeder::$runs;

    expect($runs)->toHaveCount(1)
        ->and($runs)->toMatchArray([
            [
                'creator_id' => 42,
                'organization_id' => 77,
                'bank_account_prepared' => true,
            ],
        ])
        ->and($seeder->transactionConnections)->toBe(['mysql2', 'mysql']);
});

test('missing organizations warn without throwing', function () {
    $seeder = new SampleDataOrchestrationSeederDouble;

    expect(fn () => $seeder->run())->not->toThrow(Throwable::class)
        ->and($seeder->warningMessages)->toContain('SampleDataSeeder: no usable organizations found — nothing seeded. Create an organization with at least one user first.');
});

test('a seeded run restores the original authenticated user and creator', function () {
    $originalUser = tap(new SampleDataUserDouble, function (User $user) {
        $user->forceFill(['id' => 88, 'active_organization_id' => 55]);
    });
    $creator = tap(new SampleDataUserDouble, function (User $user) {
        $user->forceFill(['id' => 42, 'active_organization_id' => 55]);
    });
    $seeder = new SampleDataOrchestrationSeederDouble;
    $seeder->authenticatedUser = $originalUser;
    $seeder->permissionsTeamId = 11;
    $seeder->creatorId = 42;
    $seeder->resolvedOrganizationIds = [77];
    $seeder->resolvedCreator = $creator;
    $seeder->seeders = ['included' => SampleDataThrowingSeeder::class];
    SampleDataRecordingSeeder::$runs = [];

    expect(fn () => $seeder->run())->toThrow(RuntimeException::class, 'seed failure');

    expect($seeder->authenticatedUser)->toBe($originalUser)
        ->and($seeder->permissionsTeamId)->toBe(11)
        ->and($seeder->creatorId)->toBe(42)
        ->and($creator->active_organization_id)->toBe(55)
        ->and(SampleDataRecordingSeeder::$runs)->toHaveCount(1);
});

test('a failed unauthenticated run remains unauthenticated', function () {
    $creator = tap(new SampleDataUserDouble, function (User $user) {
        $user->forceFill(['id' => 42, 'active_organization_id' => 55]);
    });
    $seeder = new SampleDataOrchestrationSeederDouble;
    $seeder->permissionsTeamId = 11;
    $seeder->creatorId = 42;
    $seeder->resolvedOrganizationIds = [77];
    $seeder->resolvedCreator = $creator;
    $seeder->seeders = ['included' => SampleDataThrowingSeeder::class];
    SampleDataRecordingSeeder::$runs = [];

    expect(fn () => $seeder->run())->toThrow(RuntimeException::class, 'seed failure');

    expect($seeder->authenticatedUser)->toBeNull()
        ->and($seeder->permissionsTeamId)->toBe(11)
        ->and($seeder->creatorId)->toBe(42)
        ->and($creator->active_organization_id)->toBe(55)
        ->and(SampleDataRecordingSeeder::$runs)->toHaveCount(1);
});

test('explicit creators must be organization members and role selection is deterministic', function () {
    $app = new Application;
    $app->instance('config', new Repository([
        'auth' => [
            'defaults' => [
                'guard' => 'web',
            ],
        ],
        'database' => [
            'connections' => [],
        ],
    ]));
    $capsule = new Capsule($app);
    $capsule->addConnection([
        'driver' => 'sqlite',
        'database' => ':memory:',
    ], 'mysql2');
    $capsule->setAsGlobal();
    $capsule->bootEloquent();
    $app->instance('db', $capsule->getDatabaseManager());
    $app->make('config')->set('permission.table_names.model_has_roles', 'model_has_roles');
    Application::setInstance($app);
    Facade::setFacadeApplication($app);

    $schema = $capsule->connection('mysql2')->getSchemaBuilder();
    $schema->create('users', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('active_organization_id')->nullable();
        $table->softDeletes();
    });
    $schema->create('organizations', function (Blueprint $table) {
        $table->id();
        $table->softDeletes();
    });
    $schema->create('organization_user', function (Blueprint $table) {
        $table->unsignedBigInteger('organization_id');
        $table->unsignedBigInteger('user_id');
        $table->timestamps();
    });
    $schema->create('roles', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('guard_name');
        $table->unsignedBigInteger('active_organization_id')->nullable();
    });
    $schema->create('model_has_roles', function (Blueprint $table) {
        $table->unsignedBigInteger('active_organization_id');
        $table->unsignedBigInteger('role_id');
        $table->unsignedBigInteger('model_id');
        $table->string('model_type');
    });

    $connection = $capsule->getDatabaseManager()->connection('mysql2');
    $connection->table('organizations')->insert(['id' => 10]);
    $connection->table('users')->insert([
        ['id' => 1, 'active_organization_id' => 20],
        ['id' => 2, 'active_organization_id' => 10],
        ['id' => 3, 'active_organization_id' => 10],
    ]);
    $connection->table('organization_user')->insert([
        ['organization_id' => 10, 'user_id' => 2],
        ['organization_id' => 10, 'user_id' => 3],
    ]);
    $connection->table('roles')->insert([
        ['id' => 1, 'name' => 'Administrator', 'guard_name' => 'web', 'active_organization_id' => null],
        ['id' => 2, 'name' => 'Administrator', 'guard_name' => 'web', 'active_organization_id' => 10],
    ]);
    $connection->table('model_has_roles')->insert([
        ['active_organization_id' => 10, 'role_id' => 1, 'model_id' => 2, 'model_type' => User::class],
        ['active_organization_id' => 10, 'role_id' => 2, 'model_id' => 3, 'model_type' => User::class],
    ]);

    try {
        $seeder = new SampleDataCreatorSeederDouble;
        $creator = $seeder->resolveCreatorForTest(10, 1);

        expect($creator)->not->toBeNull()
            ->and($creator->id)->toBe(3)
            ->and($seeder->warningMessages)->toContain('SampleDataSeeder: user 1 is not a member of organization 10 — using the resolved preparer instead.');
    } finally {
        sampleDataTearDownHarness();
    }
});

function sampleDataBuildHarness(): array
{
    $app = new Application;
    $app->instance('config', new Repository([
        'auth' => [
            'defaults' => [
                'guard' => 'web',
            ],
        ],
        'database' => [
            'connections' => [],
        ],
    ]));
    $capsule = new Capsule($app);
    $capsule->addConnection([
        'driver' => 'sqlite',
        'database' => ':memory:',
    ], 'mysql2');
    $capsule->setAsGlobal();
    $capsule->bootEloquent();
    $app->instance('db', $capsule->getDatabaseManager());
    $app->make('config')->set('permission.table_names.model_has_roles', 'model_has_roles');
    Application::setInstance($app);
    Facade::setFacadeApplication($app);

    $schema = $capsule->connection('mysql2')->getSchemaBuilder();
    $schema->create('users', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('active_organization_id')->nullable();
        $table->softDeletes();
    });
    $schema->create('organizations', function (Blueprint $table) {
        $table->id();
        $table->softDeletes();
    });
    $schema->create('organization_user', function (Blueprint $table) {
        $table->unsignedBigInteger('organization_id');
        $table->unsignedBigInteger('user_id');
        $table->timestamps();
    });
    $schema->create('roles', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('guard_name');
        $table->unsignedBigInteger('active_organization_id')->nullable();
    });
    $schema->create('model_has_roles', function (Blueprint $table) {
        $table->unsignedBigInteger('active_organization_id');
        $table->unsignedBigInteger('role_id');
        $table->unsignedBigInteger('model_id');
        $table->string('model_type');
    });

    return [$capsule->getDatabaseManager()->connection('mysql2')];
}

function sampleDataTearDownHarness(): void
{
    Facade::setFacadeApplication(null);
    Facade::clearResolvedInstances();
    Application::setInstance(null);
    Model::unsetConnectionResolver();
    Model::clearBootedModels();
}

test('configured organization ids are honored and unknown organizations are skipped', function () {
    [$connection] = sampleDataBuildHarness();
    $connection->table('organizations')->insert([['id' => 77], ['id' => 88]]);

    try {
        $seeder = new SampleDataActorsSeederDouble;
        $seeder->organizationIds = [77, 99, 88];

        expect($seeder->resolveOrganizationIdsForTest())->toBe([77, 88])
            ->and($seeder->warningMessages)->toContain('SampleDataSeeder: organization 99 not found — skipped.');
    } finally {
        sampleDataTearDownHarness();
    }
});

test('the default organization id comes from the single target constant', function () {
    [$connection] = sampleDataBuildHarness();
    $connection->table('organizations')->insert([['id' => SampleDataSeeder::TARGET_ORGANIZATION_ID]]);

    try {
        $seeder = new SampleDataActorsSeederDouble;

        expect($seeder->organizationId)->toBe(SampleDataSeeder::TARGET_ORGANIZATION_ID)
            ->and($seeder->resolveOrganizationIdsForConfig())->toBe([SampleDataSeeder::TARGET_ORGANIZATION_ID])
            ->and($seeder->creatorId)->toBeNull()
            ->and($seeder->resolveOrganizationIdsForTest())->toBe([SampleDataSeeder::TARGET_ORGANIZATION_ID]);
    } finally {
        sampleDataTearDownHarness();
    }
});

test('workflow actors are resolved as three distinct members of the target organization', function () {
    [$connection] = sampleDataBuildHarness();
    $connection->table('organizations')->insert([['id' => 77]]);
    $connection->table('users')->insert([
        ['id' => 1, 'active_organization_id' => 5],
        ['id' => 2, 'active_organization_id' => 77],
        ['id' => 3, 'active_organization_id' => 77],
        ['id' => 4, 'active_organization_id' => 77],
    ]);
    $connection->table('organization_user')->insert([
        ['organization_id' => 77, 'user_id' => 2],
        ['organization_id' => 77, 'user_id' => 3],
        ['organization_id' => 77, 'user_id' => 4],
    ]);

    try {
        $seeder = new SampleDataActorsSeederDouble;
        $actors = $seeder->actorsFor(77);

        expect($actors['preparer']->id)->toBe(2)
            ->and($actors['reviewer']->id)->toBe(3)
            ->and($actors['approver']->id)->toBe(4)
            ->and($seeder->warningMessages)->toBe([]);
    } finally {
        sampleDataTearDownHarness();
    }
});

test('workflow actor resolution prefers administrator and supervisor members', function () {
    [$connection] = sampleDataBuildHarness();
    $connection->table('organizations')->insert([['id' => 77]]);
    $connection->table('users')->insert([
        ['id' => 2, 'active_organization_id' => 77],
        ['id' => 3, 'active_organization_id' => 77],
        ['id' => 4, 'active_organization_id' => 77],
    ]);
    $connection->table('organization_user')->insert([
        ['organization_id' => 77, 'user_id' => 2],
        ['organization_id' => 77, 'user_id' => 3],
        ['organization_id' => 77, 'user_id' => 4],
    ]);
    $connection->table('roles')->insert([
        ['id' => 1, 'name' => 'Administrator', 'guard_name' => 'web', 'active_organization_id' => null],
        ['id' => 2, 'name' => 'Supervisor', 'guard_name' => 'web', 'active_organization_id' => null],
    ]);
    $connection->table('model_has_roles')->insert([
        ['active_organization_id' => 77, 'role_id' => 2, 'model_id' => 4, 'model_type' => User::class],
        ['active_organization_id' => 77, 'role_id' => 1, 'model_id' => 3, 'model_type' => User::class],
    ]);

    try {
        $seeder = new SampleDataActorsSeederDouble;
        $actors = $seeder->actorsFor(77);

        expect($actors['preparer']->id)->toBe(3)
            ->and($actors['reviewer']->id)->toBe(4)
            ->and($actors['approver']->id)->toBe(2);
    } finally {
        sampleDataTearDownHarness();
    }
});

test('thin organizations fall back to user one and attach the organization membership', function () {
    [$connection] = sampleDataBuildHarness();
    $connection->table('organizations')->insert([['id' => 77]]);
    $connection->table('users')->insert([
        ['id' => 1, 'active_organization_id' => 5],
        ['id' => 2, 'active_organization_id' => 77],
    ]);
    $connection->table('organization_user')->insert([
        ['organization_id' => 77, 'user_id' => 2],
    ]);

    try {
        $seeder = new SampleDataActorsSeederDouble;
        $actors = $seeder->actorsFor(77);

        expect($actors['preparer']->id)->toBe(2)
            ->and($actors['reviewer']->id)->toBe(1)
            ->and($actors['approver']->id)->toBe(1)
            ->and($connection->table('organization_user')->where('user_id', 1)->count())->toBe(1)
            ->and($seeder->warningMessages)->toContain('SampleDataSeeder: organization 77 has no spare members — using user 1 as reviewer and approver and attaching them to the organization.');
    } finally {
        sampleDataTearDownHarness();
    }
});

test('actor resolution is cached per organization and is idempotent', function () {
    [$connection] = sampleDataBuildHarness();
    $connection->table('organizations')->insert([['id' => 77]]);
    $connection->table('users')->insert([
        ['id' => 1, 'active_organization_id' => 5],
        ['id' => 2, 'active_organization_id' => 77],
    ]);
    $connection->table('organization_user')->insert([
        ['organization_id' => 77, 'user_id' => 2],
    ]);

    try {
        $seeder = new SampleDataActorsSeederDouble;
        $seeder->actorsFor(77);
        $seeder->actorsFor(77);

        expect($connection->table('organization_user')->where('user_id', 1)->count())->toBe(1)
            ->and($seeder->warningMessages)->toHaveCount(1);
    } finally {
        sampleDataTearDownHarness();
    }
});

test('the creator falls back to the resolved preparer when no explicit creator is configured', function () {
    [$connection] = sampleDataBuildHarness();
    $connection->table('organizations')->insert([['id' => 77]]);
    $connection->table('users')->insert([
        ['id' => 1, 'active_organization_id' => 5],
        ['id' => 6, 'active_organization_id' => 77],
        ['id' => 7, 'active_organization_id' => 77],
    ]);
    $connection->table('organization_user')->insert([
        ['organization_id' => 77, 'user_id' => 6],
        ['organization_id' => 77, 'user_id' => 7],
    ]);

    try {
        $seeder = new SampleDataActorsSeederDouble;

        expect($seeder->resolveCreatorForTest(77))->not->toBeNull()
            ->and($seeder->resolveCreatorForTest(77)->id)->toBe(6)
            ->and($seeder->resolveCreatorForTest(77, 7)->id)->toBe(7)
            ->and($seeder->resolveCreatorForTest(77, 999))->not->toBeNull()
            ->and($seeder->resolveCreatorForTest(77, 999)->id)->toBe(6);
    } finally {
        sampleDataTearDownHarness();
    }
});

test('sample identifiers are organization qualified', function () {
    $first = sampleDataGenerator('2025-01-01', '2025-01-31');
    $second = sampleDataGenerator('2025-01-01', '2025-01-31');
    $second->organizationId = 20;

    expect($first->sampleCodePublic('INVOICE', 1))->toBe('SAMPLE-INVOICE-10-0001')
        ->and($second->sampleCodePublic('INVOICE', 1))->toBe('SAMPLE-INVOICE-20-0001');
});

test('random timestamps are deterministic and stay within a single day', function () {
    $generator = sampleDataGenerator('2025-01-10', '2025-01-10');
    $generator->dateRandomValues = [
        Carbon::parse('2025-01-10 08:15:10')->timestamp,
        Carbon::parse('2025-01-10 12:30:45')->timestamp,
        Carbon::parse('2025-01-10 22:45:30')->timestamp,
    ];
    $rangeStart = Carbon::parse('2025-01-10 00:00:00');
    $rangeEnd = Carbon::parse('2025-01-10 23:59:59');
    $actualDates = [];

    foreach (range(1, 3) as $ignored) {
        $date = $generator->randomTimestamp();
        $actualDates[] = $date->toDateTimeString();

        expect($date->betweenIncluded($rangeStart, $rangeEnd))->toBeTrue();
    }

    expect($actualDates)->toBe([
        '2025-01-10 08:15:10',
        '2025-01-10 12:30:45',
        '2025-01-10 22:45:30',
    ]);
});

test('reversed configured ranges are normalized to ordered inclusive bounds', function () {
    $generator = sampleDataGenerator('2025-01-11', '2025-01-10');

    [$start, $end] = $generator->rangeBoundsPublic();

    expect($start->toDateTimeString())->toBe('2025-01-10 00:00:00')
        ->and($end->toDateTimeString())->toBe('2025-01-11 23:59:59');
});

test('chained dates remain in range and preserve a parent lower bound', function () {
    $generator = sampleDataGenerator('2025-01-10', '2025-01-10');
    $generator->dateRandomValues = [
        Carbon::parse('2025-01-10 23:59:45')->timestamp,
        Carbon::parse('2025-01-10 23:59:30')->timestamp,
    ];
    $parentDate = Carbon::parse('2025-01-10 23:59:00');
    $rangeEnd = Carbon::parse('2025-01-10 23:59:59');

    $dates = $generator->chainDatesPublic(2, $parentDate->toDateTimeString());

    $actualDates = array_map(
        fn (Carbon $date) => $date->toDateTimeString(),
        $dates
    );

    expect($dates)->toHaveCount(2)
        ->and($dates[0]->greaterThanOrEqualTo($parentDate))->toBeTrue()
        ->and($dates[0]->lessThanOrEqualTo($dates[1]))->toBeTrue()
        ->and($dates[1]->lessThanOrEqualTo($rangeEnd))->toBeTrue()
        ->and($actualDates)->toBe([
            '2025-01-10 23:59:30',
            '2025-01-10 23:59:45',
        ]);
});

test('status dates are monotonic and preserve the parent lower bound', function () {
    $generator = sampleDataGenerator('2025-01-10', '2025-01-10');
    $generator->dateRandomValues = [
        Carbon::parse('2025-01-10 23:59:50')->timestamp,
        Carbon::parse('2025-01-10 23:59:10')->timestamp,
        Carbon::parse('2025-01-10 23:59:30')->timestamp,
    ];
    $parentDate = Carbon::parse('2025-01-10 23:59:00');
    $rangeStart = Carbon::parse('2025-01-10 00:00:00');
    $rangeEnd = Carbon::parse('2025-01-10 23:59:59');

    $dates = $generator->chainDatesPublic(3, $parentDate->toDateTimeString());

    $actualDates = array_map(
        fn (Carbon $date) => $date->toDateTimeString(),
        $dates
    );

    expect($dates)->toHaveCount(3)
        ->and($dates[0]->betweenIncluded($rangeStart, $rangeEnd))->toBeTrue()
        ->and($dates[0]->greaterThanOrEqualTo($parentDate))->toBeTrue()
        ->and($dates[0]->lessThanOrEqualTo($dates[1]))->toBeTrue()
        ->and($dates[1]->lessThanOrEqualTo($dates[2]))->toBeTrue()
        ->and($dates[2]->lessThanOrEqualTo($rangeEnd))->toBeTrue()
        ->and($actualDates)->toBe([
            '2025-01-10 23:59:10',
            '2025-01-10 23:59:30',
            '2025-01-10 23:59:50',
        ]);
});

test('exact status keys and displays take precedence over aliases', function () {
    $generator = sampleDataGenerator('2025-01-01', '2025-01-31', 'post-liquidated');
    $otherGenerator = sampleDataGenerator('2025-01-01', '2025-01-31', 'Active');

    expect($generator->targetIndexPublic('cash-advance'))->toBe(4)
        ->and($otherGenerator->targetIndexPublic('other-inflow'))->toBe(1);
});

test('random status mode uses the named weighted distribution', function () {
    $generator = sampleDataGenerator('2025-01-01', '2025-01-31', 'random');
    $generator->statusRandomValues = [10, 11, 30, 31, 50, 51, 100];
    $actualTargets = [];

    foreach (range(1, 7) as $ignored) {
        $actualTargets[] = $generator->targetIndexPublic('payment-request');
    }

    expect($actualTargets)->toBe([0, 3, 3, 2, 2, 4, 4]);
});

test('random status targets are selected for each family', function () {
    $expectedTargets = [
        'invoice' => [3, 2, 6],
        'acknowledgement-receipt' => [2, 1, 2],
        'other-inflow' => [2, 1, 2],
        'payment-request' => [3, 2, 4],
        'cash-advance' => [6, 2, 6],
        'project-cash-advance' => [6, 2, 6],
        'voucher' => [3, 2, 4],
        'budget-allocation' => [2, 1, 3],
    ];
    $actualTargets = [];

    foreach (array_keys($expectedTargets) as $family) {
        $generator = sampleDataGenerator('2025-01-01', '2025-01-31', 'random');
        $generator->statusRandomValues = [20, 40, 80];

        $actualTargets[$family] = [
            $generator->targetIndexPublic($family),
            $generator->targetIndexPublic($family),
            $generator->targetIndexPublic($family),
        ];
    }

    expect($actualTargets)->toBe($expectedTargets);
});

test('mixed status mode cycles through every status', function () {
    $generator = sampleDataGenerator('2025-01-01', '2025-01-31', 'mixed');

    expect($generator->targetIndexPublic('acknowledgement-receipt'))->toBe(0)
        ->and($generator->targetIndexPublic('acknowledgement-receipt'))->toBe(1)
        ->and($generator->targetIndexPublic('acknowledgement-receipt'))->toBe(2)
        ->and($generator->targetIndexPublic('acknowledgement-receipt'))->toBe(0);
});

test('status reruns remove later flags and honor disabled audit', function () {
    [$app, $connection, $guard, $causerResolver] = sampleDataConcernDatabase();

    try {
        sampleDataConcernInsertUsers($connection);
        $creator = User::findOrFail(1);
        $guard->setUser($creator);
        $causerResolver->sampleUser = $creator;
        $document = SampleDataConcernDocument::create([
            'organization_id' => 10,
            'code' => 'SAMPLE-RECONCILE',
            'document_type' => 'payment-requests',
        ]);
        $config = new SampleDataConcernConfigDouble;
        $config->withAudit = false;
        $config->statusMode = 'For Approval';
        $generator = new SampleDataConcernGenerator($config);
        $generator->dateRandomValues = [
            Carbon::parse('2025-01-10 08:00:00')->timestamp,
            Carbon::parse('2025-01-10 09:00:00')->timestamp,
            Carbon::parse('2025-01-10 10:00:00')->timestamp,
        ];

        $generator->applyStatusChainPublic($document);
        $config->statusMode = 'Draft';
        $config->withAudit = false;
        $generator->applyStatusChainPublic($document);

        expect($document->statusFlags()->pluck('name')->all())->toBe(['Draft'])
            ->and($connection->table('activity_log')->count())->toBe(0);
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('invoice seeder splits configured totals across items', function () {
    $method = new ReflectionMethod(InflowInvoiceSeeder::class, 'splitAmount');
    $method->setAccessible(true);
    $amounts = $method->invoke(new InflowInvoiceSeeder, 12000, 2);

    expect($amounts)->toHaveCount(2)
        ->and(array_sum($amounts))->toBe(12000.0);
});

test('cash advance refunds receive sample attachments', function () {
    $cashAdvanceSource = file_get_contents(dirname(__DIR__, 2).'/database/seeders/SampleData/OutflowCashAdvanceSeeder.php');
    $projectCashAdvanceSource = file_get_contents(dirname(__DIR__, 2).'/database/seeders/SampleData/OutflowProjectCashAdvanceSeeder.php');

    expect($cashAdvanceSource)->toContain('$this->attachSampleFiles($refund, $refundAt);')
        ->and($projectCashAdvanceSource)->toContain('$this->attachSampleFiles($refund, $refundAt);');
});

test('cash advance uploaded is pending liquidation rather than approved', function () {
    $generator = sampleDataGenerator('2025-01-01', '2025-01-31', 'uploaded');
    $voucherGenerator = sampleDataGenerator('2025-01-01', '2025-01-31', 'uploaded');

    expect($generator->targetIndexPublic('cash-advance'))->toBe(3)
        ->and($generator->isApprovedStepPublic([
            'key' => 'uploaded',
            'display' => 'Pending Liquidation',
        ]))->toBeFalse()
        ->and($voucherGenerator->targetIndexPublic('voucher'))->toBe(3)
        ->and($voucherGenerator->isApprovedStepPublic([
            'key' => 'uploaded',
            'display' => 'Approved',
        ]))->toBeTrue();
});

test('approval trails honor policy counts and pair reviews with assignments', function () {
    [$app, $connection, $guard, $causerResolver] = sampleDataConcernDatabase();

    try {
        sampleDataConcernInsertUsers($connection);
        $creator = User::findOrFail(1);
        $guard->setUser($creator);
        $causerResolver->sampleUser = $creator;
        $document = SampleDataConcernDocument::create([
            'organization_id' => 10,
            'code' => 'SAMPLE-001',
            'document_type' => 'sample-documents',
        ]);
        $document->approvers()->create([
            'organization_id' => 10,
            'creator_id' => $creator->id,
            'date_approved' => Carbon::parse('2025-01-10 08:00:00'),
            'type' => 'preparer',
        ]);
        $connection->table('user_positions')->insert([
            'user_id' => 2,
            'organization_id' => 10,
            'position' => 'Reviewer',
        ]);
        $generator = new SampleDataConcernGenerator(new SampleDataConcernConfigDouble);
        $dates = [
            Carbon::parse('2025-01-10 08:00:00'),
            Carbon::parse('2025-01-10 09:00:00'),
            Carbon::parse('2025-01-10 10:00:00'),
        ];

        $generator->seedApprovalTrailPublic($document, [
            'dates' => $dates,
            'steps' => [
                ['key' => 'Draft', 'display' => 'Draft'],
                ['key' => 'For Review', 'display' => 'For Review'],
                ['key' => 'For Approval', 'display' => 'For Approval'],
            ],
            'reachedApproved' => true,
        ], 10);

        $assignees = $document->assignees()->get()->groupBy('type');
        $reviews = $document->reviews()->get()->keyBy('reviewer_id');

        expect($assignees['approver'])->toHaveCount(1)
            ->and($assignees['reviewer'])->toHaveCount(1)
            ->and($assignees['approver']->pluck('assignee_id')->all())->not->toContain(99)
            ->and($reviews->pluck('decision')->unique()->sort()->values()->all())->toBe(['approved', 'reviewed'])
            ->and(array_diff($reviews->pluck('decision')->all(), ['approved', 'reviewed', 'rejected', 'needs_revision', 'comment']))->toBe([])
            ->and($reviews[$assignees['reviewer']->first()->assignee_id]->decision)->toBe('reviewed');

        foreach ($assignees->flatten() as $assignee) {
            $assignedAt = Carbon::parse($assignee->assigned_date);
            $reviewedAt = Carbon::parse($reviews[$assignee->assignee_id]->reviewed_at);

            expect($reviewedAt->greaterThan($assignedAt))->toBeTrue()
                ->and((int) $assignedAt->diffInSeconds($reviewedAt))->toBe(60)
                ->and($reviewedAt->lessThanOrEqualTo(Carbon::parse('2025-01-10 23:59:59')))->toBeTrue();
        }
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('disabled approvals do not create preparer or workflow records', function () {
    [$app, $connection, $guard, $causerResolver] = sampleDataConcernDatabase();

    try {
        sampleDataConcernInsertUsers($connection);
        $creator = User::findOrFail(1);
        $guard->setUser($creator);
        $causerResolver->sampleUser = $creator;
        $document = SampleDataConcernDocument::create([
            'organization_id' => 10,
            'code' => 'SAMPLE-NO-APPROVALS',
            'document_type' => 'sample-documents',
        ]);
        $generator = new SampleDataConcernGenerator(new SampleDataConcernConfigDouble(
            withApprovals: false,
        ));

        $generator->seedApprovalTrailPublic($document, [
            'dates' => [
                Carbon::parse('2025-01-10 08:00:00'),
                Carbon::parse('2025-01-10 09:00:00'),
                Carbon::parse('2025-01-10 10:00:00'),
            ],
            'steps' => [
                ['key' => 'Draft', 'display' => 'Draft'],
                ['key' => 'For Review', 'display' => 'For Review'],
                ['key' => 'For Approval', 'display' => 'For Approval'],
            ],
            'reachedApproved' => true,
        ], 10);

        expect($document->approvers()->count())->toBe(0)
            ->and($document->assignees()->count())->toBe(0)
            ->and($document->reviews()->count())->toBe(0);
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('review and approval records are distinct for the same user', function () {
    [$app, $connection, $guard, $causerResolver] = sampleDataConcernDatabase();

    try {
        sampleDataConcernInsertUsers($connection);
        $creator = User::findOrFail(1);
        $guard->setUser($creator);
        $causerResolver->sampleUser = $creator;
        $document = SampleDataConcernDocument::create([
            'organization_id' => 10,
            'code' => 'SAMPLE-SAME-USER',
            'document_type' => 'sample-documents',
        ]);
        $document->maxApprovals = 1;
        $generator = new SampleDataConcernGenerator;

        $generator->seedApprovalTrailPublic($document, [
            'dates' => [
                Carbon::parse('2025-01-10 08:00:00'),
                Carbon::parse('2025-01-10 09:00:00'),
                Carbon::parse('2025-01-10 10:00:00'),
            ],
            'steps' => [
                ['key' => 'Draft', 'display' => 'Draft'],
                ['key' => 'For Review', 'display' => 'For Review'],
                ['key' => 'For Approval', 'display' => 'For Approval'],
            ],
            'reachedApproved' => true,
        ], 10);

        expect($document->assignees()->where('assignee_id', 12)->count())->toBe(1)
            ->and($document->assignees()->where('assignee_id', 13)->count())->toBe(1)
            ->and($document->reviews()->where('reviewer_id', 12)->count())->toBe(1)
            ->and($document->reviews()->where('reviewer_id', 13)->count())->toBe(1);
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('approval policies never produce zero approvers and end-of-range reviews remain ordered', function () {
    [$app, $connection, $guard, $causerResolver] = sampleDataConcernDatabase();

    try {
        sampleDataConcernInsertUsers($connection);
        $creator = User::findOrFail(1);
        $guard->setUser($creator);
        $causerResolver->sampleUser = $creator;
        $document = SampleDataConcernDocument::create([
            'organization_id' => 10,
            'code' => 'SAMPLE-EDGE',
            'document_type' => 'sample-documents',
        ]);
        $document->maxApprovals = 0;
        $generator = new SampleDataConcernGenerator;

        $generator->seedApprovalTrailPublic($document, [
            'dates' => [
                Carbon::parse('2025-01-10 08:00:00'),
                Carbon::parse('2025-01-10 23:59:59'),
            ],
            'steps' => [
                ['key' => 'Draft', 'display' => 'Draft'],
                ['key' => 'For Approval', 'display' => 'For Approval'],
            ],
            'reachedApproved' => false,
        ], 10);

        $assignee = $document->assignees()->first();
        $review = $document->reviews()->first();

        expect($document->assignees()->where('type', 'approver')->count())->toBe(1);

        if (! $assignee || ! $review) {
            return;
        }

        expect($review->decision)->toBe('comment')
            ->and($assignee->assigned_date)->toBe('2025-01-10 23:58:59')
            ->and($review->reviewed_at)->toBe('2025-01-10 23:59:59')
            ->and(Carbon::parse($review->reviewed_at)->greaterThan(Carbon::parse($assignee->assigned_date)))->toBeTrue()
            ->and(Carbon::parse($review->reviewed_at)->lessThanOrEqualTo(Carbon::parse('2025-01-10 23:59:59')))->toBeTrue();
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('real status chains log organization column and non-null transition values', function () {
    [$app, $connection, $guard, $causerResolver] = sampleDataConcernDatabase();

    try {
        sampleDataConcernInsertUsers($connection);
        $creator = User::findOrFail(1);
        $guard->setUser($creator);
        $causerResolver->sampleUser = $creator;
        $document = SampleDataConcernDocument::create([
            'organization_id' => 10,
            'code' => 'SAMPLE-STATUS',
            'document_type' => 'payment-requests',
        ]);
        $generator = new SampleDataConcernGenerator;
        $generator->dateRandomValues = [
            Carbon::parse('2025-01-10 08:00:00')->timestamp,
            Carbon::parse('2025-01-10 09:00:00')->timestamp,
            Carbon::parse('2025-01-10 10:00:00')->timestamp,
        ];

        $generator->applyStatusChainPublic($document);

        $activities = $connection->table('activity_log')->orderBy('id')->get();
        $properties = $activities->map(fn ($activity) => json_decode($activity->properties, true))->all();

        expect($document->statusFlags()->count())->toBe(3)
            ->and($activities)->toHaveCount(2)
            ->and($properties)->toBe([
                [
                    'organization_id' => 10,
                    'column' => 'status',
                    'old' => 'Draft',
                    'new' => 'For Review',
                ],
                [
                    'organization_id' => 10,
                    'column' => 'status',
                    'old' => 'For Review',
                    'new' => 'For Approval',
                ],
            ])
            ->and($activities->pluck('event')->all())->toBe(['submitted', 'submitted'])
            ->and($activities->pluck('causer_id')->all())->toBe([12, 13]);
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('sample activity extras cannot override the required organization', function () {
    [$app, $connection, $guard, $causerResolver] = sampleDataConcernDatabase();

    try {
        sampleDataConcernInsertUsers($connection);
        $creator = User::findOrFail(1);
        $guard->setUser($creator);
        $causerResolver->sampleUser = $creator;
        $document = SampleDataConcernDocument::create([
            'organization_id' => 10,
            'code' => 'SAMPLE-ORG',
            'document_type' => 'sample-documents',
        ]);
        $generator = new SampleDataConcernGenerator;

        $generator->logSamplePublic($document, [
            'organization_id' => 999,
            'column' => 'status',
            'old' => 'Draft',
            'new' => 'For Review',
        ], Carbon::parse('2025-01-10 10:00:00'));

        $properties = json_decode($connection->table('activity_log')->value('properties'), true);

        expect($properties['organization_id'])->toBe(10)
            ->and($properties['column'])->toBe('status')
            ->and($properties['old'])->toBe('Draft')
            ->and($properties['new'])->toBe('For Review');
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('media document settings and signatories are idempotent', function () {
    [$app, $connection, $guard, $causerResolver] = sampleDataConcernDatabase();

    try {
        sampleDataConcernInsertUsers($connection);
        $creator = User::findOrFail(1);
        $guard->setUser($creator);
        $causerResolver->sampleUser = $creator;
        $document = SampleDataConcernDocument::create([
            'organization_id' => 10,
            'code' => 'SAMPLE-003',
            'document_type' => 'sample-documents',
            'created_at' => '2025-01-10 00:00:00',
            'updated_at' => '2025-01-10 00:00:00',
        ]);
        $at = Carbon::parse('2025-01-10 10:00:00');
        $generator = new SampleDataConcernGenerator;

        $generator->attachSampleFilesPublic($document, $at);
        $generator->attachSampleFilesPublic($document, $at);
        $generator->ensurePdfDocumentSettingsPublic(10);
        $generator->ensurePdfDocumentSettingsPublic(10);
        $generator->attachSignatoriesPublic($document);
        $generator->attachSignatoriesPublic($document);
        $connection->table('signatories')->where('title', 'Approved by')->delete();
        $generator->attachSignatoriesPublic($document);

        $pdfSetting = $connection->table('pdf_document_settings')->first();

        expect($document->attachments()->count())->toBe(2)
            ->and($document->attachments()->orderBy('type')->pluck('attachment')->all())->toBe([
                'samples/SampleDataConcernDocument/SAMPLE-003.pdf',
                'samples/SampleDataConcernDocument/SAMPLE-003-supporting.pdf',
            ])
            ->and($connection->table('pdf_document_settings')->count())->toBe(1)
            ->and($pdfSetting->created_at)->toBe('2025-01-10 00:00:00')
            ->and($pdfSetting->updated_at)->toBe('2025-01-10 00:00:00')
            ->and($document->signatories()->orderBy('level')->pluck('title')->all())->toBe([
                'Prepared by',
                'Approved by',
            ])
            ->and($document->signatories()->get()->every(fn ($signatory) => Carbon::parse($signatory->created_at)->toDateTimeString() === '2025-01-10 00:00:00'))->toBeTrue();
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('executable round three contracts exercise real voucher pivots and invoice history reruns', function () {
    [$app, $connection] = sampleDataRealRelationDatabase();

    try {
        $connection->table('payment_requests')->insert([
            ['id' => 303, 'organization_id' => 10, 'code' => 'SAMPLE-CASH-0001-REQUEST', 'mop' => 'cav'],
            ['id' => 999, 'organization_id' => 10, 'code' => 'STALE-REQUEST', 'mop' => 'cav'],
        ]);
        $connection->table('cash_vouchers')->insert([
            'id' => 1,
            'organization_id' => 10,
            'code' => 'SAMPLE-CASH-0001',
        ]);
        $connection->table('cash_voucher_payment_request')->insert([
            'cash_voucher_id' => 1,
            'payment_request_id' => 999,
            'amount' => 10,
        ]);

        $voucher = CashVoucher::query()->findOrFail(1);
        $config = new SampleDataSeeder;
        $config->from = '2025-01-10';
        $config->to = '2025-01-10';
        $config->creatorId = 1;
        $config->withAudit = false;
        $config->withApprovals = false;
        $config->withAttachments = false;
        $config->withStamps = false;
        $seeder = new SampleDataRealCashVoucherSeeder;
        $seeder->config = $config;
        $seeder->organizationId = 10;
        $seeder->linkForTest($voucher, new Vendor, null, 500, Carbon::parse('2025-01-10 10:00:00'));

        $pivotIds = $connection->table('cash_voucher_payment_request')
            ->where('cash_voucher_id', 1)
            ->pluck('payment_request_id')
            ->all();
        expect($seeder->mopForTest())->toBe('cav');
        expect($pivotIds)->toBe([303]);

        $connection->table('sample_persisted_invoices')->insert([
            'id' => 1,
            'total' => 500,
            'ptd' => 0,
            'balance' => 0,
            'collection_status' => 'unpaid',
        ]);
        $connection->table('collection_histories')->insert([
            ['id' => 1, 'amount' => 100],
            ['id' => 2, 'amount' => 200.50],
        ]);
        $connection->table('sample_persisted_invoice_collection_history')->insert([
            ['invoice_id' => 1, 'collection_history_id' => 1, 'amount' => 100],
            ['invoice_id' => 1, 'collection_history_id' => 2, 'amount' => 200.50],
        ]);

        $invoiceSeeder = new SampleDataInvoiceSeederDouble;
        $invoice = SampleDataPersistedInvoice::query()->findOrFail(1);
        $invoiceSeeder->recomputeForTest($invoice);
        expect((float) $invoice->fresh()->getAttribute('ptd'))->toBe(300.5);
        expect((float) $invoice->fresh()->getAttribute('balance'))->toBe(199.5);
        expect($invoice->fresh()->getAttribute('collection_status'))->toBe('partial');

        $connection->table('sample_persisted_invoices')->where('id', 1)->update([
            'ptd' => 0,
            'balance' => 0,
            'collection_status' => 'unpaid',
        ]);
        $invoice = SampleDataPersistedInvoice::query()->findOrFail(1);
        $invoiceSeeder->recomputeForTest($invoice);
        expect((float) $invoice->fresh()->getAttribute('ptd'))->toBe(300.5);
        expect((float) $invoice->fresh()->getAttribute('balance'))->toBe(199.5);
        expect($invoice->fresh()->getAttribute('collection_status'))->toBe('partial');

        expect([
            OutflowCashVoucherSeeder::VOUCHER_MOP,
            OutflowCheckVoucherSeeder::VOUCHER_MOP,
            OutflowPettyCashVoucherSeeder::VOUCHER_MOP,
            OutflowTelexVoucherSeeder::VOUCHER_MOP,
            OutflowVoucherSeeder::VOUCHER_MOP,
        ])->toBe(['cav', 'chv', 'pcv', 'txv', 'wt']);
        expect(OutflowCashVoucherSeeder::paymentRequestCode('VOUCHER-1'))->toBe('VOUCHER-1-REQUEST');
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('banking seeder creates stable bounded data with valid links and normal update events', function () {
    [$app, $connection, $guard, $outsideUser] = sampleDataBankingCreationDatabase();
    $updateEvents = 0;
    BankTransaction::updating(function ($transaction) use (&$updateEvents) {
        if ($transaction->isDirty('bank_recon_id')) {
            $updateEvents++;
        }
    });

    try {
        $config = new SampleDataSeeder;
        $config->from = '2025-01-12';
        $config->to = '2025-01-10';
        $config->mode = 'replace';
        $config->countPerSeeder = 4;
        $config->creatorId = 99;
        $config->withAudit = false;
        $config->withAttachments = false;
        $config->uploadFiles = false;
        mt_srand(6126);

        $connection->table('invoices')->insert([
            'id' => 91,
            'code' => 'SAMPLE-DOC-IN-10-0002',
            'organization_id' => 20,
            'customer_id' => 99,
            'creator_id' => 99,
            'inv_date' => '2025-01-10',
            'due_date' => '2025-01-10',
            'ptd' => 1000000,
            'balance' => 1000000,
            'subtotal' => 1000000,
            'total' => 1000000,
            'subtotal_sales' => 1000000,
            'total_lewt' => 1000000,
            'category' => 'sales',
        ]);
        $connection->table('cash_vouchers')->insert([
            'id' => 91,
            'code' => 'SAMPLE-DOC-OUT-10-0001',
            'organization_id' => 20,
            'payee_id' => 99,
            'creator_id' => 99,
            'date' => '2025-01-10',
            'total_amt' => 1000000,
            'ewt' => 0,
        ]);

        $seeder = new BankingSeeder;
        $seeder->config = $config;
        $seeder->organizationId = 10;
        $seeder->run();

        $globalConnection = $app->make('db')->connection('mysql2');
        $account = $connection->table('bank_accounts')->where('organization_id', 10)->first();
        $currency = $globalConnection->table('currencies')->where('iso_code', 'PHP')->first();
        $transactions = $connection->table('bank_transactions')
            ->where('bank_account_id', $account->id)
            ->where('reference', 'like', 'SAMPLE-BANK-%')
            ->orderBy('date')
            ->orderBy('level')
            ->get();
        $pivots = $connection->table('transactables')->get()->keyBy('bank_transaction_id');
        $statements = $connection->table('bank_statements')->where('bank_account_id', $account->id)->orderBy('ref')->get();
        $balances = $connection->table('bank_balances')->where('bank_account_id', $account->id)->orderBy('date')->orderBy('code')->get();
        $recons = $connection->table('bank_recons')->where('bank_account_id', $account->id)->orderBy('code')->get();

        expect($globalConnection->table('banks')->count())->toBe(1)
            ->and($globalConnection->table('currencies')->count())->toBe(1)
            ->and($currency->id)->toBe($account->currency_id)
            ->and($currency->name)->toBe('Philippine Peso')
            ->and($account->creator_id)->toBe(1)
            ->and($account->opening_date)->toBe('2025-01-10')
            ->and($transactions)->toHaveCount(4)
            ->and($transactions->pluck('organization_id')->unique()->all())->toBe([10])
            ->and($transactions->pluck('creator_id')->unique()->all())->toBe([1])
            ->and($pivots)->toHaveCount(4)
            ->and($statements)->toHaveCount(2)
            ->and($balances)->toHaveCount(5)
            ->and($recons)->toHaveCount(2)
            ->and($updateEvents)->toBeGreaterThan(0)
            ->and($guard->user?->id)->toBe($outsideUser->id);

        $documentKeys = [];

        foreach ($transactions as $transaction) {
            $pivot = $pivots->get($transaction->id);
            $documentKeys[] = $pivot->transactable_type.':'.$pivot->transactable_id;
            $table = $pivot->transactable_type === Invoice::class
                ? 'invoices'
                : 'cash_vouchers';
            $document = $connection->table($table)->find($pivot->transactable_id);
            $movement = (float) ($transaction->deposit ?: $transaction->withdrawal);

            expect($document->organization_id)->toBe(10)
                ->and((float) $pivot->allocated_amount)->toBeLessThanOrEqual((float) $movement)
                ->and((float) $pivot->outstanding_amount)->toBeGreaterThanOrEqual(0)
                ->and(Carbon::parse($transaction->date)->betweenIncluded(
                    Carbon::parse('2025-01-10 00:00:00'),
                    Carbon::parse('2025-01-12 23:59:59')
                ))->toBeTrue();
        }

        $fallbackInvoices = $connection->table('invoices')
            ->where('organization_id', 10)
            ->where('remarks', 'like', 'SAMPLE-DOC-REF-%')
            ->get();
        $fallbackCashVouchers = $connection->table('cash_vouchers')
            ->where('organization_id', 10)
            ->where('remarks', 'like', 'SAMPLE-DOC-REF-%')
            ->get();

        expect($fallbackInvoices)->toHaveCount(2)
            ->and($fallbackCashVouchers)->toHaveCount(2)
            ->and($fallbackInvoices->pluck('customer_id')->merge($fallbackCashVouchers->pluck('payee_id'))->unique()->sort()->values()->all())->toBe([1])
            ->and($fallbackInvoices->pluck('creator_id')->merge($fallbackCashVouchers->pluck('creator_id'))->unique()->all())->toBe([1])
            ->and($documentKeys)->toHaveCount(4)
            ->and(array_unique($documentKeys))->toHaveCount(4);

        foreach ($statements as $statement) {
            expect($statement->ref)->toStartWith("SAMPLE-STMT-10-{$account->id}-")
                ->and(Carbon::parse($statement->date)->betweenIncluded(
                    Carbon::parse('2025-01-10 00:00:00'),
                    Carbon::parse('2025-01-12 23:59:59')
                ))->toBeTrue();
        }

        foreach ($balances as $balance) {
            expect($balance->code)->toStartWith('BB')
                ->and(Carbon::parse($balance->date)->betweenIncluded(
                    Carbon::parse('2025-01-10 00:00:00'),
                    Carbon::parse('2025-01-12 23:59:59')
                ))->toBeTrue();
        }

        foreach ($recons as $recon) {
            expect($recon->code)->toStartWith('SCB'.substr(decrypt($account->account_number), -4))
                ->and(Carbon::parse($recon->created_at)->betweenIncluded(
                    Carbon::parse('2025-01-10 00:00:00'),
                    Carbon::parse('2025-01-12 23:59:59')
                ))->toBeTrue();
        }

        $codes = $transactions->pluck('code')->all();
        $references = $transactions->pluck('reference')->all();

        foreach ($transactions as $transaction) {
            expect($transaction->code)->toStartWith('SCB'.substr(decrypt($account->account_number), -4).'PHP')
                ->and($transaction->reference)->toStartWith("SAMPLE-BANK-REF-10-{$account->id}-");
        }

        $rerun = new BankingSeeder;
        $rerun->config = $config;
        $rerun->organizationId = 10;
        $rerun->run();

        expect($connection->table('bank_accounts')->count())->toBe(1)
            ->and($globalConnection->table('currencies')->count())->toBe(1)
            ->and($connection->table('bank_statements')->count())->toBe(2)
            ->and($connection->table('bank_transactions')->where('reference', 'like', 'SAMPLE-BANK-%')->count())->toBe(4)
            ->and($connection->table('bank_balances')->count())->toBe(5)
            ->and($connection->table('bank_recons')->count())->toBe(2)
            ->and($connection->table('bank_transactions')->where('bank_account_id', $account->id)->orderBy('id')->pluck('code')->all())->toBe($codes)
            ->and($connection->table('bank_transactions')->where('bank_account_id', $account->id)->orderBy('id')->pluck('reference')->all())->toBe($references);
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('banking seeder ignores future transactions when extending stable transaction keys', function () {
    [$app, $connection] = sampleDataBankingCreationDatabase();

    try {
        $config = new SampleDataSeeder;
        $config->from = '2025-01-10';
        $config->to = '2025-01-12';
        $config->mode = 'replace';
        $config->countPerSeeder = 4;
        $config->creatorId = 1;
        $config->withAudit = false;
        $config->withAttachments = false;
        $config->uploadFiles = false;
        mt_srand(6126);

        $seeder = new BankingSeeder;
        $seeder->config = $config;
        $seeder->organizationId = 10;
        $seeder->run();

        $account = $connection->table('bank_accounts')->where('organization_id', 10)->first();
        $connection->table('bank_transactions')->insert([
            'organization_id' => 10,
            'code' => 'FUTURE-TRANSACTION',
            'level' => 1,
            'date' => '2025-02-01',
            'desc' => 'Future transaction',
            'deposit' => 100000,
            'balance' => 999999,
            'reference' => 'FUTURE-REFERENCE',
            'bank_account_id' => $account->id,
            'creator_id' => 1,
        ]);

        $config->countPerSeeder = 6;
        $rerun = new BankingSeeder;
        $rerun->config = $config;
        $rerun->organizationId = 10;
        $rerun->run();

        $sampleTransactions = $connection->table('bank_transactions')
            ->where('bank_account_id', $account->id)
            ->where('reference', 'like', 'SAMPLE-BANK-REF-%')
            ->orderBy('date')
            ->orderBy('level')
            ->get();
        $sixth = $sampleTransactions->firstWhere('reference', 'SAMPLE-BANK-REF-10-'.$account->id.'-0006');
        $running = (float) $connection->table('bank_accounts')->where('id', $account->id)->value('opening_balance');

        foreach ($sampleTransactions as $transaction) {
            $movement = (float) ($transaction->deposit ?: $transaction->withdrawal);
            $running = round($running + ((float) $transaction->deposit > 0 ? $movement : -$movement), 2);

            expect((float) $transaction->balance)->toBe($running);
        }

        expect($sampleTransactions)->toHaveCount(6)
            ->and((float) $sixth->balance)->toBeLessThan(999999.0)
            ->and($connection->table('bank_transactions')->where('bank_account_id', $account->id)->count())->toBe(7);
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('banking seeder scopes fallback documents and uses populated pools with isolated same-date levels', function () {
    [$app, $connection, $guard, $outsideUser] = sampleDataBankingCreationDatabase();

    try {
        $config = new SampleDataSeeder;
        $config->from = '2025-01-10';
        $config->to = '2025-01-10';
        $config->mode = 'replace';
        $config->countPerSeeder = 2;
        $config->creatorId = 99;
        $config->withAudit = false;
        $config->withAttachments = false;
        $config->uploadFiles = false;
        mt_srand(6126);

        $connection->table('invoices')->insert([
            [
                'id' => 1,
                'code' => 'TARGET-INVOICE',
                'organization_id' => 10,
                'customer_id' => 1,
                'creator_id' => 1,
                'inv_date' => '2025-01-10',
                'due_date' => '2025-01-10',
                'ptd' => 1000000,
                'balance' => 1000000,
                'subtotal' => 1000000,
                'total' => 1000000,
                'subtotal_sales' => 1000000,
                'total_lewt' => 1000000,
                'category' => 'sales',
            ],
            [
                'id' => 91,
                'code' => 'SAMPLE-DOC-IN-10-0002',
                'organization_id' => 20,
                'customer_id' => 99,
                'creator_id' => 99,
                'inv_date' => '2025-01-10',
                'due_date' => '2025-01-10',
                'ptd' => 1000000,
                'balance' => 1000000,
                'subtotal' => 1000000,
                'total' => 1000000,
                'subtotal_sales' => 1000000,
                'total_lewt' => 1000000,
                'category' => 'sales',
            ],
        ]);
        $connection->table('cash_vouchers')->insert([
            [
                'id' => 1,
                'code' => 'TARGET-VOUCHER',
                'organization_id' => 10,
                'payee_id' => 1,
                'creator_id' => 1,
                'date' => '2025-01-10',
                'total_amt' => 1000000,
                'ewt' => 0,
            ],
            [
                'id' => 91,
                'code' => 'SAMPLE-DOC-OUT-10-0001',
                'organization_id' => 20,
                'payee_id' => 99,
                'creator_id' => 99,
                'date' => '2025-01-10',
                'total_amt' => 1000000,
                'ewt' => 0,
            ],
        ]);

        $first = new BankingSeeder;
        $first->config = $config;
        $first->organizationId = 10;
        $first->run();

        $account = $connection->table('bank_accounts')->where('organization_id', 10)->first();
        $otherAccountTransactions = collect(range(1, 10))->map(fn ($index) => [
            'organization_id' => 10,
            'code' => "OTHER-ACCOUNT-{$index}",
            'level' => $index,
            'date' => '2025-01-10',
            'desc' => 'Other account',
            'deposit' => 100,
            'balance' => 900000 + $index,
            'reference' => "OTHER-REFERENCE-{$index}",
            'bank_account_id' => 99,
            'creator_id' => 1,
        ])->all();
        $connection->table('bank_transactions')->insert($otherAccountTransactions);

        $config->countPerSeeder = 4;
        $second = new BankingSeeder;
        $second->config = $config;
        $second->organizationId = 10;
        $second->run();

        $transactions = $connection->table('bank_transactions')
            ->where('bank_account_id', $account->id)
            ->where('reference', 'like', 'SAMPLE-BANK-REF-%')
            ->orderBy('level')
            ->get();
        $pivots = $connection->table('transactables')->get()->keyBy('bank_transaction_id');
        $documentKeys = $pivots->map(fn ($pivot) => $pivot->transactable_type.':'.$pivot->transactable_id)->values();
        $running = (float) $account->opening_balance;

        expect($transactions)->toHaveCount(4)
            ->and($transactions->map(fn ($transaction) => Carbon::parse($transaction->date)->toDateString())->unique()->values()->all())->toBe(['2025-01-10'])
            ->and($transactions->pluck('level')->all())->toBe([1, 2, 3, 4])
            ->and($pivots)->toHaveCount(4)
            ->and($documentKeys)->toHaveCount(4)
            ->and($documentKeys->unique())->toHaveCount(4)
            ->and($connection->table('bank_transactions')->where('bank_account_id', 99)->count())->toBe(10)
            ->and($connection->table('invoices')->where('organization_id', 10)->where('remarks', 'like', 'SAMPLE-DOC-REF-IN-%')->count())->toBe(1)
            ->and($connection->table('cash_vouchers')->where('organization_id', 10)->where('remarks', 'like', 'SAMPLE-DOC-REF-OUT-%')->count())->toBe(1)
            ->and($transactions->pluck('creator_id')->unique()->all())->toBe([1])
            ->and($guard->user?->id)->toBe($outsideUser->id);

        foreach ($transactions as $transaction) {
            $movement = (float) ($transaction->deposit ?: $transaction->withdrawal);
            $pivot = $pivots->get($transaction->id);
            $table = $pivot->transactable_type === Invoice::class ? 'invoices' : 'cash_vouchers';
            $amountColumn = $table === 'invoices' ? 'total' : 'total_amt';
            $documentAmount = (float) $connection->table($table)->where('id', $pivot->transactable_id)->value($amountColumn);
            $running = round($running + ((float) $transaction->deposit > 0 ? $movement : -$movement), 2);

            expect((float) $pivot->allocated_amount)->toBeLessThanOrEqual(min($movement, $documentAmount))
                ->and((float) $pivot->outstanding_amount)->toBe($documentAmount - (float) $pivot->allocated_amount)
                ->and((float) $transaction->balance)->toBe($running);
        }

        $config->countPerSeeder = 2;
        $shorter = new BankingSeeder;
        $shorter->config = $config;
        $shorter->organizationId = 10;
        $shorter->run();

        $shorterTransactions = $connection->table('bank_transactions')
            ->where('bank_account_id', $account->id)
            ->where('reference', 'like', 'SAMPLE-BANK-REF-%')
            ->get();
        $shorterPivots = $connection->table('transactables')->get();

        expect($shorterTransactions)->toHaveCount(2)
            ->and($shorterPivots)->toHaveCount(2)
            ->and($shorterPivots->map(fn ($pivot) => $pivot->transactable_type.':'.$pivot->transactable_id)->unique())->toHaveCount(2);
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('invoice journal entry relation lookup does not duplicate morph attributes', function () {
    $root = dirname(__DIR__, 2);
    $source = file_get_contents($root.'/database/seeders/SampleData/InflowInvoiceSeeder.php');

    expect($source)
        ->not->toContain("'journable_type' => \$inv->getMorphClass()")
        ->not->toContain("'journable_id' => \$inv->id");
});

test('global tax code lookups do not filter by tenant organization', function () {
    $root = dirname(__DIR__, 2);
    foreach (glob($root.'/database/seeders/SampleData/Outflow*Seeder.php') as $file) {
        expect(file_get_contents($file))->not->toContain("TaxCode::query()->where('organization_id'");
    }
});

test('sample attachments use the shared Google Drive document link', function () {
    $source = file_get_contents(dirname(__DIR__, 2).'/database/seeders/SampleData/Concerns/GeneratesAttachments.php');

    expect($source)->toContain("'document_link' => 'https://drive.google.com/drive/home'");
});

test('voucher-created payment requests include creator id before insert', function () {
    $root = dirname(__DIR__, 2);
    foreach (['OutflowCashVoucherSeeder.php', 'OutflowCheckVoucherSeeder.php', 'OutflowPettyCashVoucherSeeder.php', 'OutflowTelexVoucherSeeder.php', 'OutflowVoucherSeeder.php'] as $file) {
        $source = file_get_contents($root.'/database/seeders/SampleData/'.$file);
        $start = strpos($source, '$pr = PaymentRequest::updateOrCreate');
        $end = strpos($source, '$pr->forceFill', $start);
        expect($start)->not->toBeFalse()
            ->and($end)->not->toBeFalse()
            ->and(substr($source, $start, $end - $start))->toContain("'creator_id' => \$this->config->creatorId");
    }
});

test('voucher seeders only use columns present in their migrations', function () {
    $root = dirname(__DIR__, 2);
    $check = file_get_contents($root.'/database/seeders/SampleData/OutflowCheckVoucherSeeder.php');
    $petty = file_get_contents($root.'/database/seeders/SampleData/OutflowPettyCashVoucherSeeder.php');

    expect($check)->not->toContain("'address' => '123 Sample Street'")
        ->and($petty)->not->toContain("'receiver' => \$this->randomActorName()");
});

test('check voucher number fits the database column', function () {
    $root = dirname(__DIR__, 2);
    $source = file_get_contents($root.'/database/seeders/SampleData/OutflowCheckVoucherSeeder.php');

    expect($source)->toContain("sampleCode('CHECKNO'")
        ->and(strlen('SAMPLE-CHECKNO-6-0001'))->toBeLessThanOrEqual(25);
});

test('seeders satisfy controller-required dates and child attachments', function () {
    $root = dirname(__DIR__, 2);
    $check = file_get_contents($root.'/database/seeders/SampleData/OutflowCheckVoucherSeeder.php');
    $petty = file_get_contents($root.'/database/seeders/SampleData/OutflowPettyCashVoucherSeeder.php');
    $paymentRequest = file_get_contents($root.'/database/seeders/SampleData/OutflowPaymentRequestSeeder.php');
    $voucher = file_get_contents($root.'/database/seeders/SampleData/OutflowCashVoucherSeeder.php');

    expect($check)->toContain("'check_date' =>")
        ->and($petty)->toContain('attachSampleFiles($item, $at)')
        ->and($paymentRequest)->toContain('attachSampleFiles($item, $itemAt)')
        ->and($voucher)->toContain('attachSampleFiles($item, $at)');
});

test('voucher-created payment requests receive a status chain', function () {
    $root = dirname(__DIR__, 2);
    foreach (['OutflowCashVoucherSeeder.php', 'OutflowCheckVoucherSeeder.php', 'OutflowPettyCashVoucherSeeder.php', 'OutflowTelexVoucherSeeder.php', 'OutflowVoucherSeeder.php'] as $file) {
        expect(file_get_contents($root.'/database/seeders/SampleData/'.$file))
            ->toContain("applyStatusChain(\$pr, 'payment-request'");
    }
});

test('approval seeding removes stale fixed-actor records', function () {
    $source = file_get_contents(dirname(__DIR__, 2).'/database/seeders/SampleData/Concerns/GeneratesApprovals.php');

    expect($source)->toContain("whereNotIn('assignee_id'")
        ->and($source)->toContain("whereNotIn('reviewer_id'")
        ->and($source)->toContain("whereNotIn('creator_id'");
});

test('document review trail sorts assignments and reviews by their dates', function () {
    $source = file_get_contents(dirname(__DIR__, 2).'/app/Livewire/Core/DocumentTrail/DocumentTrailList.php');

    expect(substr_count($source, "orderBy('assigned_date')"))->toBe(2)
        ->and($source)->toContain("orderBy('reviewed_at')")
        ->and($source)->toContain("orderBy('created_at')");
});

test('sample data has an amount range for every registered seeder', function () {
    $config = new SampleDataSeeder;

    expect(array_keys($config->amountRanges))->toEqual(array_keys($config->seeders));

    foreach ($config->amountRanges as $range) {
        expect($range)->toHaveCount(2)
            ->and($range[0])->toBeGreaterThanOrEqual(0)
            ->and($range[1])->toBeGreaterThanOrEqual($range[0]);
    }
});

test('sample data targets a single configurable organization with auto-resolved actors', function () {
    $config = new SampleDataSeeder;
    $source = file_get_contents(dirname(__DIR__, 2).'/database/seeders/SampleData/Concerns/GeneratesApprovals.php');

    expect($config->organizationId)->toBe(SampleDataSeeder::TARGET_ORGANIZATION_ID)
        ->and($config->resolveOrganizationIdsForConfig())->toBe([SampleDataSeeder::TARGET_ORGANIZATION_ID])
        ->and($config->creatorId)->toBeNull()
        ->and(SampleDataSeeder::FALLBACK_ACTOR_ID)->toBe(1)
        ->and($source)->toContain('$this->config->actorsFor(')
        ->and($source)->not->toContain('PREPARER_ID = 11')
        ->and($source)->not->toContain('REVIEWER_ID = 12')
        ->and($source)->not->toContain('APPROVER_ID = 13')
        ->and($source)->not->toContain('organization 9');
});

test('voucher activity trails are ordered chronologically', function () {
    $source = file_get_contents(dirname(__DIR__, 2).'/app/Http/Controllers/Outflows/BaseVoucherController.php');

    expect($source)->toContain("->orderBy('created_at')")
        ->and($source)->toContain("->orderBy('id')");
});

test('top-level seeder codes are generated by model hooks with application prefixes', function () {
    $root = dirname(__DIR__, 2);
    $expectedPrefixes = [
        'app/Models/Inflows/AcknowledgementReceipt.php' => "'AR'",
        'app/Models/Inflows/Invoice.php' => "'SLI'",
        'app/Models/Inflows/OtherInflow.php' => "'OI'",
        'app/Models/Inflows/OtherInflowPeriod.php' => "'OP'",
        'app/Models/Outflows/PaymentRequest.php' => "'PR'",
        'app/Models/Outflows/CashAdvance.php' => "'CA'",
        'app/Models/Outflows/ProjectCashAdvance.php' => "'PCA'",
        'app/Models/Outflows/BudgetAllocation.php' => "'BA'",
        'app/Models/Outflows/BudgetAllocationPeriod.php' => "'BAP'",
        'app/Models/Outflows/CashVoucher.php' => "'CV'",
        'app/Models/Outflows/CheckVoucher.php' => "'CHV'",
        'app/Models/Outflows/PettyCashVoucher.php' => "'PCV'",
        'app/Models/Outflows/TelexVoucher.php' => "'TV'",
        'app/Models/Outflows/Voucher.php' => "'DV'",
        'app/Models/Banking/BankBalance.php' => "'BB'",
    ];

    foreach ($expectedPrefixes as $modelFile => $prefix) {
        if ($modelFile === 'app/Models/Inflows/Invoice.php') {
            continue;
        }

        expect(file_get_contents($root.'/'.$modelFile))->toContain("generateModelCode(\$model, {$prefix}");
    }

    expect(file_get_contents($root.'/app/Models/Inflows/Invoice.php'))
        ->toContain("'sales' => 'SLI'")
        ->toContain("'service' => 'SB'")
        ->toContain("'progress-billing' => 'PBI'");

    foreach (glob($root.'/database/seeders/SampleData/*.php') as $seederFile) {
        $source = file_get_contents($seederFile);
        expect($source)->not->toMatch("/['\"]code['\"]\\s*=>\\s*\\\$(?:code|periodCode|prCode)|->(?:forceFill|update)\\(\\[\\s*['\"]code['\"]\\s*=>|\\\$(?:document|transaction|recon|model)->code\\s*=/");
    }
});

test('sample data config supports per-module counts and compat aliases', function () {
    $config = new SampleDataSeeder;
    $config->defaultCount = 7;
    $config->moduleCounts = ['invoices' => 3];

    expect($config->countFor('invoices'))->toBe(3)
        ->and($config->countFor('payment-requests'))->toBe(7);

    $legacy = new SampleDataSeeder;
    $legacy->countPerSeeder = 5;

    expect($legacy->countFor('invoices'))->toBe(5);
});

test('sample data config resolves organization ids with compat precedence', function () {
    $config = new SampleDataSeeder;
    $config->organizationIds = [5, 6];
    $config->organizationId = 9;

    expect($config->resolveOrganizationIdsForConfig())->toBe([5, 6]);

    $single = new SampleDataSeeder;
    $single->organizationId = 11;
    $single->organizationIds = [];

    expect($single->resolveOrganizationIdsForConfig())->toBe([11]);
});

class SampleDataSequenceModel extends Model
{
    protected $connection = 'mysql2';

    protected $table = 'sample_sequence_documents';

    protected $guarded = [];
}

test('sample sequence start advances in append mode and resets in replace mode', function () {
    [$connection] = sampleDataBuildHarness();
    $connection->getSchemaBuilder()->create('sample_sequence_documents', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('code_optional')->nullable();
        $table->timestamps();
    });

    try {
        $connection->table('sample_sequence_documents')->insert([
            ['organization_id' => 10, 'code_optional' => 'SAMPLE-INVOICE-10-0003', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $config = new SampleDataSeeder;
        $config->organizationId = 10;
        $config->mode = 'append';

        $seeder = new class extends Seeder
        {
            use GeneratesDates;

            public SampleDataSeeder $config;

            public int $organizationId;

            public function start(string $prefix, string $model): int
            {
                return $this->sampleSequenceStart($prefix, $model);
            }
        };
        $seeder->config = $config;
        $seeder->organizationId = 10;

        expect($seeder->start('INVOICE', SampleDataSequenceModel::class))->toBe(4);

        $config->mode = 'replace';
        expect($seeder->start('INVOICE', SampleDataSequenceModel::class))->toBe(1);
    } finally {
        sampleDataTearDownHarness();
    }
});

test('reconcile helpers skip deletions in append mode', function () {
    [$connection] = sampleDataBuildHarness();
    $connection->getSchemaBuilder()->create('sample_sequence_documents', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->string('code_optional')->nullable();
        $table->string('code')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });

    try {
        foreach ([1, 2, 3] as $i) {
            $connection->table('sample_sequence_documents')->insert([
                'organization_id' => 10,
                'code_optional' => sprintf('SAMPLE-INVOICE-10-%04d', $i),
                'code' => sprintf('SAMPLE-INVOICE-10-%04d', $i),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $config = new SampleDataSeeder;
        $config->organizationId = 10;
        $config->mode = 'append';
        $config->defaultCount = 1;

        $seeder = new class extends Seeder
        {
            use GeneratesDates;

            public SampleDataSeeder $config;

            public int $organizationId;

            public function reconcile(string $model, string $prefix, int $target): void
            {
                $this->reconcileSampleOptionalParentCount($model, $prefix, $target);
            }
        };
        $seeder->config = $config;
        $seeder->organizationId = 10;
        $seeder->reconcile(SampleDataSequenceModel::class, 'INVOICE', 1);

        expect(SampleDataSequenceModel::query()->count())->toBe(3);

        $config->mode = 'replace';
        $seeder->reconcile(SampleDataSequenceModel::class, 'INVOICE', 1);
        expect(SampleDataSequenceModel::query()->count())->toBe(1);
    } finally {
        sampleDataTearDownHarness();
    }
});

test('banking sample seeder appends transactions without removing prior batch links', function () {
    [$app, $connection, $guard, $outsideUser] = sampleDataBankingCreationDatabase();

    try {
        $config = new SampleDataSeeder;
        $config->organizationId = 10;
        $config->mode = 'append';
        $config->defaultCount = 2;
        $config->moduleCounts = ['banking' => 2];
        $config->from = '2025-01-10';
        $config->to = '2025-01-20';
        $config->creatorId = 99;
        $config->withAudit = false;
        $config->withAttachments = false;
        $config->uploadFiles = false;
        mt_srand(6126);

        $connection->table('invoices')->insert([
            'id' => 91,
            'code' => 'SAMPLE-DOC-IN-10-0002',
            'organization_id' => 20,
            'customer_id' => 99,
            'creator_id' => 99,
            'inv_date' => '2025-01-10',
            'due_date' => '2025-01-10',
            'ptd' => 1000000,
            'balance' => 1000000,
            'subtotal' => 1000000,
            'total' => 1000000,
            'subtotal_sales' => 1000000,
            'total_lewt' => 1000000,
            'category' => 'sales',
        ]);
        $connection->table('cash_vouchers')->insert([
            'id' => 91,
            'code' => 'SAMPLE-DOC-OUT-10-0001',
            'organization_id' => 20,
            'payee_id' => 99,
            'creator_id' => 99,
            'date' => '2025-01-10',
            'total_amt' => 1000000,
            'ewt' => 0,
        ]);

        $run = function () use ($config) {
            $seeder = new BankingSeeder;
            $seeder->config = $config;
            $seeder->organizationId = 10;
            $seeder->run();
        };

        $run();
        $firstRefs = $connection->table('bank_transactions')
            ->where('organization_id', 10)
            ->where('reference', 'like', 'SAMPLE-BANK-REF-10-%')
            ->orderBy('reference')
            ->pluck('reference')
            ->all();
        $firstLinks = $connection->table('transactables')->count();
        $firstRecons = $connection->table('bank_recons')->where('organization_id', 10)->count();
        $firstBalances = $connection->table('bank_balances')->where('organization_id', 10)->count();

        $run();

        $allRefs = $connection->table('bank_transactions')
            ->where('organization_id', 10)
            ->where('reference', 'like', 'SAMPLE-BANK-REF-10-%')
            ->orderBy('reference')
            ->pluck('reference')
            ->all();
        $allLinks = $connection->table('transactables')->count();
        $allRecons = $connection->table('bank_recons')->where('organization_id', 10)->count();
        $allBalances = $connection->table('bank_balances')->where('organization_id', 10)->count();

        expect($firstRefs)->toHaveCount(2)
            ->and($allRefs)->toHaveCount(4)
            ->and(array_slice($allRefs, 0, 2))->toBe($firstRefs)
            ->and($allLinks)->toBeGreaterThanOrEqual($firstLinks)
            ->and($allRecons)->toBeGreaterThanOrEqual($firstRecons)
            ->and($allBalances)->toBeGreaterThanOrEqual($firstBalances);
    } finally {
        tearDownSampleDataConcernDatabase();
    }
});

test('sample data config validation fails clearly for invalid settings', function () {
    $config = new SampleDataSeeder;
    $config->mode = 'bogus';
    expect(fn () => $config->validateConfig())->toThrow(RuntimeException::class, 'Invalid sample data mode [bogus]. Use append or replace.');

    $config = new SampleDataSeeder;
    $config->from = '2025-02-01';
    $config->to = '2025-01-01';
    expect(fn () => $config->validateConfig())->toThrow(RuntimeException::class, 'Sample data date range is invalid: to must be on or after from.');

    $config = new SampleDataSeeder;
    $config->only = ['unknown-module'];
    expect(fn () => $config->validateConfig())->toThrow(RuntimeException::class, 'Unknown sample data module [unknown-module].');

    $config = new SampleDataSeeder;
    $config->moduleCounts = ['unknown-module' => 1];
    expect(fn () => $config->validateConfig())->toThrow(RuntimeException::class, 'Unknown sample data module [unknown-module] in moduleCounts.');

    $config = new SampleDataSeeder;
    $config->moduleCounts = ['invoices' => -1];
    expect(fn () => $config->validateConfig())->toThrow(RuntimeException::class, 'Invalid sample data count for [invoices].');

    $config = new SampleDataSeeder;
    $config->defaultCount = -1;
    expect(fn () => $config->validateConfig())->toThrow(RuntimeException::class, 'Sample data default count must be zero or greater.');

    $config = new SampleDataSeeder;
    $config->amountRanges['invoices'] = [500, 100];
    expect(fn () => $config->validateConfig())->toThrow(RuntimeException::class, 'Invalid amount range for [invoices].');
});
