<?php

use App\Livewire\Core\JournalEntry\Table\JournalBreakdown;
use App\Livewire\Core\JournalEntry\Table\JournalEntryCardFields;
use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use App\Models\Organization;
use App\Models\StatusFlag;
use App\Models\User;
use App\Services\Core\JournalEntry\JournalEntryLineService;
use App\Services\Core\JournalEntry\JournalEntryService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->user = $this->signIn();
    $this->organization = $this->user->organization;
    $this->user->active_organization_id = $this->organization->id;
    $this->user->save();

    $this->coaDebit = ChartAccount::create([
        'organization_id' => $this->organization->id,
        'slug_name' => 'test-debit-account',
        'label_name' => 'Test Debit Account',
    ]);

    $this->coaCredit = ChartAccount::create([
        'organization_id' => $this->organization->id,
        'slug_name' => 'test-credit-account',
        'label_name' => 'Test Credit Account',
    ]);
});

it('rejects a single-line amount edit when it makes the entry unbalanced', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $debitLine = $entry->lines->firstWhere('debit', '>', 0);

    expect(fn () => app(JournalEntryLineService::class)->updateLine(
        $entry,
        $debitLine,
        [
            'chart_of_account_id' => $this->coaDebit->id,
            'debit' => 150.00,
            'credit' => 0,
        ]
    ))->toThrow(ValidationException::class);
});

it('updates multiple lines when their projected totals remain balanced', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $debitLine = $entry->lines->firstWhere('debit', '>', 0);
    $creditLine = $entry->lines->firstWhere('credit', '>', 0);

    $result = app(JournalEntryLineService::class)->updateLines($entry, [
        $debitLine->id => [
            'chart_of_account_id' => $this->coaDebit->id,
            'debit' => 250.00,
            'credit' => 0,
        ],
        $creditLine->id => [
            'chart_of_account_id' => $this->coaCredit->id,
            'debit' => 0,
            'credit' => 250.00,
        ],
    ]);

    expect($result['debit'])->toBe(250.0)
        ->and($result['credit'])->toBe(250.0);

    $entry->refresh();
    expect((float) $entry->debit_amount)->toBe(250.0)
        ->and((float) $entry->credit_amount)->toBe(250.0)
        ->and((float) $debitLine->fresh()->debit)->toBe(250.0)
        ->and((float) $creditLine->fresh()->credit)->toBe(250.0);
});

it('allows changing an account when line totals remain unchanged', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $debitLine = $entry->lines->firstWhere('debit', '>', 0);

    $result = app(JournalEntryLineService::class)->updateLine(
        $entry,
        $debitLine,
        [
            'chart_of_account_id' => $this->coaCredit->id,
            'debit' => 100.00,
            'credit' => 0,
        ]
    );

    expect($result['debit'])->toBe(100.0)
        ->and($result['credit'])->toBe(100.0)
        ->and((int) $debitLine->fresh()->chart_of_account_id)->toBe($this->coaCredit->id);
});

it('loads latest status when the relation was not previously loaded', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $entry->unsetRelation('latestStatus');
    $debitLine = $entry->lines->firstWhere('debit', '>', 0);

    $result = app(JournalEntryLineService::class)->updateLine(
        $entry,
        $debitLine,
        [
            'chart_of_account_id' => $this->coaDebit->id,
            'debit' => 100.00,
            'credit' => 0,
        ]
    );

    expect($result['debit'])->toBe(100.0)
        ->and($result['credit'])->toBe(100.0);
});

it('saves card metadata and balanced line edits together', function () {
    Gate::before(fn ($user, $ability) => $ability === 'update' ? true : null);
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);

    $component = new JournalEntryCardFields;
    $component->mount($entry->id, 'Manual Journal');
    $component->startEdit();
    $component->draft['description'] = 'Updated from the card';
    $component->draft['journal_date'] = '2026-10-28';
    $component->draft['remarks'] = 'Card edit test';
    $component->lineDrafts[$entry->lines[0]->id]['debit'] = '1,150.00';
    $component->lineDrafts[$entry->lines[1]->id]['credit'] = '1,150.00';
    $component->saveEdit();

    $entry->refresh();
    expect($component->editError)->toBeNull()
        ->and($entry->description)->toBe('Updated from the card')
        ->and($entry->journal_date->format('Y-m-d'))->toBe('2026-10-28')
        ->and($entry->remarks)->toBe('Card edit test')
        ->and((float) $entry->debit_amount)->toBe(1150.0)
        ->and((float) $entry->credit_amount)->toBe(1150.0)
        ->and((float) $entry->lines[0]->debit)->toBe(1150.0)
        ->and((float) $entry->lines[1]->credit)->toBe(1150.0);
});

it('makes the debit field read-only when a line has a credit amount', function () {
    Gate::before(fn ($user, $ability) => $ability === 'update' ? true : null);
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $creditLine = $entry->lines->firstWhere('credit', '>', 0);

    $html = Livewire::test(JournalEntryCardFields::class, [
        'journalEntryId' => $entry->id,
        'moduleLabel' => 'Manual Journal',
    ])->call('startEdit')->html();
    $debitInput = 'wire:model.blur="lineDrafts.'.$creditLine->id.'.debit"';

    expect(preg_match('/'.preg_quote($debitInput, '/').'\s+readonly/', $html))->toBe(1);
});

it('updates account and vendor drafts from task select events for its own journal entry', function () {
    $component = new JournalEntryCardFields;
    $component->journalEntryId = 123;
    $component->lineDrafts = [
        456 => [
            'chart_of_account_id' => 1,
            'vendor_id' => null,
        ],
    ];

    $component->updateLineSelect([[
        'name' => 'je-card-123-line-456-account',
        'value' => '7',
    ]]);
    $component->updateLineSelect([[
        'name' => 'je-card-123-line-456-vendor',
        'value' => '9',
    ]]);
    $component->updateLineSelect([[
        'name' => 'je-card-999-line-456-vendor',
        'value' => '10',
    ]]);

    expect($component->lineDrafts[456]['chart_of_account_id'])->toBe('7')
        ->and($component->lineDrafts[456]['vendor_id'])->toBe('9');
});

it('does not save card metadata when line edits make the entry unbalanced', function () {
    Gate::before(fn ($user, $ability) => $ability === 'update' ? true : null);
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $debitLine = $entry->lines->firstWhere('debit', '>', 0);

    $component = new JournalEntryCardFields;
    $component->mount($entry->id, 'Manual Journal');
    $component->startEdit();
    $component->draft['description'] = 'Must not be saved';
    $component->lineDrafts[$debitLine->id]['debit'] = '150.00';
    $component->saveEdit();

    $entry->refresh();
    expect($component->editing)->toBeTrue()
        ->and($component->editError)->toBe('Entry would become unbalanced: Dr 150.00 ≠ Cr 100.00')
        ->and($entry->description)->toBe('Test entry')
        ->and((float) $entry->debit_amount)->toBe(100.0)
        ->and((float) $entry->credit_amount)->toBe(100.0);
});

it('hides and restores the read-only breakdown during card editing', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $component = new JournalBreakdown;
    $component->mount($entry->id);

    $component->setCardEditing(true);
    expect($component->hiddenDuringCardEdit)->toBeTrue();

    $component->setCardEditing(false);
    expect($component->hiddenDuringCardEdit)->toBeFalse();
});

it('renders archived journal entries as read-only cards', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $entry->delete();

    $component = new JournalEntryCardFields;
    $component->mount($entry->id, 'Manual Journal', archived: true);
    $view = $component->render();
    $viewData = $view->getData();

    expect($viewData['journalEntry']->trashed())->toBeTrue()
        ->and($viewData['canEdit'])->toBeFalse();
});

it('rejects line edits when the entry is posted', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit, 'Posted');
    $debitLine = $entry->lines->firstWhere('debit', '>', 0);

    expect(fn () => app(JournalEntryLineService::class)->updateLine(
        $entry,
        $debitLine,
        [
            'chart_of_account_id' => $this->coaDebit->id,
            'debit' => 100.00,
            'credit' => 0,
        ]
    ))->toThrow(ValidationException::class);
});

it('rejects negative line amounts', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $debitLine = $entry->lines->firstWhere('debit', '>', 0);

    expect(fn () => app(JournalEntryLineService::class)->updateLine(
        $entry,
        $debitLine,
        [
            'chart_of_account_id' => $this->coaDebit->id,
            'debit' => -10,
            'credit' => 0,
        ]
    ))->toThrow(ValidationException::class);
});

it('rejects a journal line with both debit and credit amounts', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $debitLine = $entry->lines->firstWhere('debit', '>', 0);

    expect(fn () => app(JournalEntryLineService::class)->updateLine(
        $entry,
        $debitLine,
        [
            'chart_of_account_id' => $this->coaDebit->id,
            'debit' => 100,
            'credit' => 1,
        ]
    ))->toThrow(ValidationException::class, 'A journal line cannot have both debit and credit amounts.');
});

it('rejects a line that belongs to a different journal entry', function () {
    $entryA = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $entryB = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $lineFromB = $entryB->lines->firstWhere('debit', '>', 0);

    expect(fn () => app(JournalEntryLineService::class)->updateLine(
        $entryA,
        $lineFromB,
        [
            'chart_of_account_id' => $this->coaDebit->id,
            'debit' => 100.00,
            'credit' => 0,
        ]
    ))->toThrow(ValidationException::class);
});

it('normalizes masked amount strings in multi-line edits', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit, amount: 1000.00);
    $debitLine = $entry->lines->firstWhere('debit', '>', 0);
    $creditLine = $entry->lines->firstWhere('credit', '>', 0);

    $result = app(JournalEntryLineService::class)->updateLines($entry, [
        $debitLine->id => [
            'chart_of_account_id' => $this->coaDebit->id,
            'debit' => '1,250.00',
            'credit' => '0',
        ],
        $creditLine->id => [
            'chart_of_account_id' => $this->coaCredit->id,
            'debit' => '0',
            'credit' => '1,250.00',
        ],
    ]);

    expect($result['debit'])->toBe(1250.0)
        ->and($result['credit'])->toBe(1250.0);
});

it('delegates line updates through the journal entry service', function () {
    $entry = makeJournalEntryWithStatus($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $creditLine = $entry->lines->firstWhere('credit', '>', 0);

    $result = app(JournalEntryService::class)->updateLine(
        $entry,
        $creditLine,
        [
            'chart_of_account_id' => $this->coaCredit->id,
            'debit' => 0,
            'credit' => 100.00,
        ]
    );

    expect($result['debit'])->toBe(100.0)
        ->and($result['credit'])->toBe(100.0)
        ->and($result['ledger'])->toBe(100.0);
});

function makeJournalEntryWithStatus(
    Organization $organization,
    User $user,
    ChartAccount $debitAccount,
    ChartAccount $creditAccount,
    string $statusName = 'Draft',
    float $amount = 100.00
): JournalEntry {
    $entry = JournalEntry::create([
        'organization_id' => $organization->id,
        'description' => 'Test entry',
        'journal_date' => now(),
        'debit_amount' => $amount,
        'credit_amount' => $amount,
        'ledger_amount' => $amount,
        'creator_id' => $user->id,
    ]);

    JournalEntryLine::create([
        'organization_id' => $organization->id,
        'journal_entry_id' => $entry->id,
        'chart_of_account_id' => $debitAccount->id,
        'debit' => $amount,
        'credit' => 0,
        'ledger_amount' => $amount,
    ]);

    JournalEntryLine::create([
        'organization_id' => $organization->id,
        'journal_entry_id' => $entry->id,
        'chart_of_account_id' => $creditAccount->id,
        'debit' => 0,
        'credit' => $amount,
        'ledger_amount' => -$amount,
    ]);

    StatusFlag::create([
        'flaggable_type' => JournalEntry::class,
        'flaggable_id' => $entry->id,
        'name' => $statusName,
        'remarks' => 'test',
        'creator_id' => $user->id,
    ]);

    return $entry->refresh()->load('latestStatus', 'lines');
}
