<?php

use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntry;
use App\Services\Core\ChartAccount\AccountService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->signIn();
});

function makeRoot(string $name = 'Asset'): ChartAccount
{
    return ChartAccount::create([
        'organization_id' => auser()->active_organization_id,
        'label_name' => $name,
        'slug_name' => strtolower($name),
    ]);
}

function makeChild(AccountService $svc, ChartAccount $parent, string $name): ChartAccount
{
    return $svc->create(['name' => $name, 'description' => null], $parent, isMasterList: true);
}

test('the modify screen renders for both contexts', function () {
    $this->get(route('portal.chart-accounts.modify'))
        ->assertOk()
        ->assertSee('Modify Accounts');

    $this->get(route('portal.organization.chart-accounts.modify'))
        ->assertOk()
        ->assertSee('Modify Accounts');
});

test('a JSON create returns the new id and encrypted id', function () {
    $root = makeRoot();

    $this->postJson(route('portal.chart-accounts.store'), [
        'name' => 'New Account',
        'description' => null,
        'parent_id' => $root->id,
    ])
        ->assertOk()
        ->assertJsonStructure(['id', 'encrypted_id', 'message']);

    expect(ChartAccount::where('label_name', 'New Account')->exists())->toBeTrue();
});

test('a JSON update returns the id and encrypted id', function () {
    $svc = new AccountService;
    $root = makeRoot();
    $node = makeChild($svc, $root, 'Node');

    $this->json('PATCH', route('portal.chart-accounts.update', ['chart_account' => encrypt($node->id)]), [
        'name' => 'Renamed',
        'description' => null,
    ])
        ->assertOk()
        ->assertJsonStructure(['id', 'encrypted_id', 'message']);

    expect($node->fresh()->label_name)->toBe('Renamed');
});

test('a root group cannot be renamed', function () {
    $root = makeRoot();

    expect(fn () => (new AccountService)->update($root, ['name' => 'Hacked'], isMasterList: true))
        ->toThrow(ValidationException::class);
});

test('a root group cannot be archived', function () {
    $root = makeRoot();

    expect(fn () => (new AccountService)->delete($root, isMasterList: true))
        ->toThrow(ValidationException::class);
});

test('a root group cannot be moved under another root group', function () {
    $root = makeRoot('Asset');
    $otherRoot = makeRoot('Liability');

    expect(fn () => (new AccountService)->move([$root->id], $otherRoot, isMasterList: true))
        ->toThrow(ValidationException::class);
});

test('moving the same account multiple times in one batch succeeds without duplicate id errors', function () {
    $svc = new AccountService;
    $root = makeRoot();
    $destinationA = makeChild($svc, $root, 'Dest A');
    $destinationB = makeChild($svc, $root, 'Dest B');
    $node = makeChild($svc, $root, 'Node');

    // Two moves for the same node in one batch — last one should win.
    $this->postJson(route('portal.chart-accounts.save-changes'), [
        'creates' => [],
        'updates' => [],
        'moves' => [
            ['ids' => [(string) $node->id], 'parent_id' => (string) $destinationA->id],
            ['ids' => [(string) $node->id], 'parent_id' => (string) $destinationB->id],
        ],
        'archives' => [],
    ])->assertOk();

    expect($node->fresh()->parent_id)->toBe($destinationB->id);
});

test('a move request reparents the accounts', function () {
    $svc = new AccountService;
    $root = makeRoot();
    $parent = makeChild($svc, $root, 'Parent');
    $destination = makeChild($svc, $root, 'Destination');
    $node = makeChild($svc, $parent, 'Node');

    $this->postJson(route('portal.chart-accounts.move'), [
        'ids' => [$node->id],
        'parent_id' => $destination->id,
    ])->assertOk()->assertJson(['moved' => 1]);

    expect($node->fresh()->parent_id)->toBe($destination->id);
});

test('a node cannot be moved under its own descendant', function () {
    $svc = new AccountService;
    $root = makeRoot();
    $parent = makeChild($svc, $root, 'Parent');
    $child = makeChild($svc, $parent, 'Child');

    expect(fn () => $svc->move([$parent->id], $child, isMasterList: true))
        ->toThrow(ValidationException::class);
});

test('the chart of accounts listing shows only the final account in each path', function () {
    $accountService = new AccountService;
    $longPathRoot = makeRoot('Long path');
    $middle = makeChild($accountService, $longPathRoot, 'Middle');
    $longPathLeaf = makeChild($accountService, $middle, 'Long path leaf');

    $shortPathRoot = makeRoot('Short path');
    $shortPathLeaf = makeChild($accountService, $shortPathRoot, 'Short path leaf');

    $this->get(route('portal.chart-accounts.index'))
        ->assertOk()
        ->assertViewHas('chart_accounts', function ($accounts) use (
            $longPathRoot,
            $middle,
            $longPathLeaf,
            $shortPathRoot,
            $shortPathLeaf
        ) {
            $ids = $accounts->getCollection()->modelKeys();

            return $ids === [$longPathLeaf->id, $shortPathLeaf->id]
                && ! in_array($longPathRoot->id, $ids, true)
                && ! in_array($middle->id, $ids, true)
                && ! in_array($shortPathRoot->id, $ids, true);
        });
});

test('one batch saves creates updates moves and archives together', function () {
    $accountService = new AccountService;
    $root = makeRoot();
    $node = makeChild($accountService, $root, 'Original');
    $toArchive = makeChild($accountService, $root, 'To archive');

    $this->postJson(route('portal.chart-accounts.save-changes'), [
        'creates' => [
            [
                'id' => 'new_child',
                'parent_id' => 'new_parent',
                'name' => 'New child',
                'description' => null,
            ],
            [
                'id' => 'new_parent',
                'parent_id' => (string) $root->id,
                'name' => 'New parent',
                'description' => null,
            ],
        ],
        'updates' => [[
            'id' => (string) $node->id,
            'name' => 'Updated',
            'description' => null,
        ]],
        'moves' => [[
            'ids' => [(string) $node->id],
            'parent_id' => 'new_child',
        ]],
        'archives' => [['id' => (string) $toArchive->id]],
    ])->assertOk()->assertJson(['message' => 'Changes saved.']);

    $createdParent = ChartAccount::where('label_name', 'New parent')->firstOrFail();
    $createdChild = ChartAccount::where('label_name', 'New child')->firstOrFail();

    expect($node->fresh()->label_name)->toBe('Updated')
        ->and($node->fresh()->parent_id)->toBe($createdChild->id)
        ->and($createdChild->parent_id)->toBe($createdParent->id)
        ->and(ChartAccount::withTrashed()->findOrFail($toArchive->id)->trashed())->toBeTrue();
});

test('a Level 2 account type is saved and inherited by lower-level accounts', function () {
    $root = makeRoot('Expenses');

    $this->postJson(route('portal.chart-accounts.save-changes'), [
        'creates' => [
            [
                'id' => 'new_costs_of_sales',
                'parent_id' => (string) $root->id,
                'name' => 'Costs of Sales',
                'description' => null,
                'account_type' => 'Direct Cost',
            ],
            [
                'id' => 'new_raw_materials',
                'parent_id' => 'new_costs_of_sales',
                'name' => 'Raw Materials',
                'description' => null,
            ],
        ],
        'updates' => [],
        'moves' => [],
        'archives' => [],
    ])->assertOk();

    $costsOfSales = ChartAccount::where('label_name', 'Costs of Sales')->firstOrFail();
    $rawMaterials = ChartAccount::where('label_name', 'Raw Materials')->firstOrFail();

    expect($costsOfSales->account_type)->toBe('Direct Cost')
        ->and($rawMaterials->account_type)->toBeNull();

    $this->get(route('portal.chart-accounts.index'))
        ->assertOk()
        ->assertSee('Account Type')
        ->assertSee('Direct Cost');
    $this->get(route('portal.organization.chart-accounts.index'))
        ->assertOk()
        ->assertSee('Account Type')
        ->assertSee('Direct Cost');
});

test('an account type must match its root category', function () {
    $root = makeRoot('Assets');

    expect(fn () => (new AccountService)->create([
        'name' => 'Costs of Sales',
        'account_type' => 'Direct Cost',
    ], $root, isMasterList: true))->toThrow(ValidationException::class);
});

test('a failed batch reports every archived account referenced by posted journal entries', function () {
    $accountService = new AccountService;
    $root = makeRoot();
    $cash = makeChild($accountService, $root, 'Cash in Bank');
    $receivables = makeChild($accountService, $root, 'Accounts Receivable');
    $now = now();

    $journalEntryId = DB::table('journal_entries')->insertGetId([
        'organization_id' => auser()->active_organization_id,
        'code' => 'JE-ARCHIVE-TEST',
        'description' => 'Archive validation test',
        'journal_date' => $now->toDateString(),
        'journable_type' => ChartAccount::class,
        'journable_id' => $cash->id,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('status_flags')->insert([
        'flaggable_type' => JournalEntry::class,
        'flaggable_id' => $journalEntryId,
        'name' => 'Posted',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('journal_entry_lines')->insert([
        [
            'organization_id' => auser()->active_organization_id,
            'code' => 'JEI-ARCHIVE-TEST-1',
            'journal_entry_id' => $journalEntryId,
            'chart_of_account_id' => $cash->id,
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'organization_id' => auser()->active_organization_id,
            'code' => 'JEI-ARCHIVE-TEST-2',
            'journal_entry_id' => $journalEntryId,
            'chart_of_account_id' => $receivables->id,
            'created_at' => $now,
            'updated_at' => $now,
        ],
    ]);

    $exception = null;
    try {
        $this->postJson(route('portal.chart-accounts.save-changes'), [
            'creates' => [],
            'updates' => [],
            'moves' => [],
            'archives' => [
                ['id' => (string) $cash->id],
                ['id' => (string) $receivables->id],
            ],
        ]);
    } catch (ValidationException $error) {
        $exception = $error;
    }

    expect($exception)->toBeInstanceOf(ValidationException::class)
        ->and($exception->errors()['message'][0])
        ->toBe("Archiving failed: this account/group is referenced in at least one Journal Entry that has already been posted.\n- Cash in Bank\n- Accounts Receivable");

    expect(ChartAccount::withTrashed()->findOrFail($cash->id)->trashed())->toBeFalse()
        ->and(ChartAccount::withTrashed()->findOrFail($receivables->id)->trashed())->toBeFalse();
});

test('organization chart-account changes save through one batch', function () {
    $accountService = new AccountService;
    $root = makeRoot();
    $parent = makeChild($accountService, $root, 'Parent');
    $node = makeChild($accountService, $parent, 'Node');

    $this->postJson(route('portal.organization.chart-accounts.save-changes'), [
        'creates' => [[
            'id' => 'new_org_child',
            'parent_id' => (string) $parent->id,
            'name' => 'New organization group',
            'description' => null,
        ]],
        'updates' => [],
        'moves' => [[
            'ids' => [(string) $node->id],
            'parent_id' => 'new_org_child',
        ]],
        'archives' => [],
    ])->assertOk();

    $created = ChartAccount::where('label_name', 'New organization group')->firstOrFail();
    expect($created->parent_id)->toBe($parent->id)
        ->and($node->fresh()->parent_id)->toBe($created->id);
});

test('a failed batch rolls back every staged change', function () {
    $accountService = new AccountService;
    $root = makeRoot();
    $node = makeChild($accountService, $root, 'Node');

    expect(fn () => $this->postJson(route('portal.chart-accounts.save-changes'), [
        'creates' => [[
            'id' => 'new_rollback',
            'parent_id' => (string) $root->id,
            'name' => 'Should roll back',
            'description' => null,
        ]],
        'updates' => [],
        'moves' => [[
            'ids' => [(string) $node->id],
            'parent_id' => (string) $node->id,
        ]],
        'archives' => [],
    ]))->toThrow(ValidationException::class);

    expect(ChartAccount::where('label_name', 'Should roll back')->exists())->toBeFalse();
});

test('chart account stores manual account code on create', function () {
    $root = makeRoot('Asset');

    $this->postJson(route('portal.chart-accounts.store'), [
        'name' => 'Cash on Hand',
        'description' => null,
        'parent_id' => $root->id,
        'account_code' => '1000001',
    ])->assertOk();

    $account = ChartAccount::where('label_name', 'Cash on Hand')->firstOrFail();
    expect($account->account_code)->toBe('1000001')
        ->and($account->display_code)->toBe('1000001');
});

test('chart account display code falls back to system code', function () {
    $root = makeRoot('Asset');
    $account = makeChild(new AccountService, $root, 'No Manual Code');

    expect($account->account_code)->toBeNull()
        ->and($account->display_code)->toBe($account->code);
});

test('chart account code is unique per organization', function () {
    $root = makeRoot('Asset');

    $this->postJson(route('portal.chart-accounts.store'), [
        'name' => 'Cash',
        'description' => null,
        'parent_id' => $root->id,
        'account_code' => '1000001',
    ])->assertOk();

    expect(fn () => $this->postJson(route('portal.chart-accounts.store'), [
        'name' => 'Bank',
        'description' => null,
        'parent_id' => $root->id,
        'account_code' => '1000001',
    ]))->toThrow(ValidationException::class, 'This account code is already used in this organization.');
});

test('moving account across root categories adjusts account code prefix for node and descendants', function () {
    $svc = new AccountService;
    $asset = makeRoot('Asset');
    $liability = makeRoot('Liability');

    $group = $svc->create([
        'name' => 'Receivables',
        'description' => null,
        'account_code' => '1000100',
    ], $asset, isMasterList: true);
    $child = $svc->create([
        'name' => 'Trade Receivables',
        'description' => null,
        'account_code' => '1000101',
    ], $group, isMasterList: true);

    $this->postJson(route('portal.chart-accounts.move'), [
        'ids' => [$group->id],
        'parent_id' => $liability->id,
    ])->assertOk();

    expect($group->fresh()->account_code)->toBe('2000100')
        ->and($child->fresh()->account_code)->toBe('2000101');
});

test('moving account across categories blocks on account code conflict', function () {
    $svc = new AccountService;
    $asset = makeRoot('Asset');
    $liability = makeRoot('Liability');

    $svc->create([
        'name' => 'Existing Liability',
        'description' => null,
        'account_code' => '2000100',
    ], $liability, isMasterList: true);

    $group = $svc->create([
        'name' => 'Moving Asset',
        'description' => null,
        'account_code' => '1000100',
    ], $asset, isMasterList: true);

    expect(fn () => $this->postJson(route('portal.chart-accounts.move'), [
        'ids' => [$group->id],
        'parent_id' => $liability->id,
    ]))->toThrow(ValidationException::class);

    expect($group->fresh()->account_code)->toBe('1000100')
        ->and($group->fresh()->parent_id)->toBe($asset->id);
});

test('batch save create and update handle account code', function () {
    $svc = new AccountService;
    $root = makeRoot('Asset');
    $node = $svc->create([
        'name' => 'Old Name',
        'description' => null,
        'account_code' => '1000001',
    ], $root, isMasterList: true);

    $this->postJson(route('portal.chart-accounts.save-changes'), [
        'creates' => [[
            'id' => 'new_with_code',
            'parent_id' => (string) $root->id,
            'name' => 'New With Code',
            'description' => null,
            'account_code' => '1000002',
        ]],
        'updates' => [[
            'id' => (string) $node->id,
            'name' => 'Old Name',
            'description' => null,
            'account_code' => '1000099',
        ]],
        'moves' => [],
        'archives' => [],
    ])->assertOk();

    expect(ChartAccount::where('label_name', 'New With Code')->firstOrFail()->account_code)->toBe('1000002')
        ->and($node->fresh()->account_code)->toBe('1000099');
});
