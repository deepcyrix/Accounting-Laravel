<?php

use App\Livewire\Core\JournalEntry\Table\JournalFlatRow;
use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use App\Models\StatusFlag;
use Illuminate\Support\Facades\Gate;

beforeEach(function () {
    $this->user = $this->signIn();
    $this->organization = $this->user->organization;
    $this->user->active_organization_id = $this->organization->id;
    $this->user->save();

    $this->coaDebit = ChartAccount::create([
        'organization_id' => $this->organization->id,
        'slug_name' => 'test-flat-debit',
        'label_name' => 'Flat Debit Account',
    ]);
    $this->coaCredit = ChartAccount::create([
        'organization_id' => $this->organization->id,
        'slug_name' => 'test-flat-credit',
        'label_name' => 'Flat Credit Account',
    ]);
});

function makeFlatJournalEntry($organization, $user, $debitAccount, $creditAccount, $statusName = 'Draft', $archived = false): JournalEntry
{
    $entry = JournalEntry::create([
        'organization_id' => $organization->id,
        'description' => 'Flat test entry',
        'journal_date' => now(),
        'debit_amount' => 100,
        'credit_amount' => 100,
        'ledger_amount' => 100,
        'creator_id' => $user->id,
    ]);

    JournalEntryLine::create([
        'organization_id' => $organization->id,
        'journal_entry_id' => $entry->id,
        'chart_of_account_id' => $debitAccount->id,
        'debit' => 100,
        'credit' => 0,
        'ledger_amount' => 100,
    ]);
    JournalEntryLine::create([
        'organization_id' => $organization->id,
        'journal_entry_id' => $entry->id,
        'chart_of_account_id' => $creditAccount->id,
        'debit' => 0,
        'credit' => 100,
        'ledger_amount' => -100,
    ]);

    StatusFlag::create([
        'flaggable_type' => JournalEntry::class,
        'flaggable_id' => $entry->id,
        'name' => $statusName,
        'remarks' => 'test',
        'creator_id' => $user->id,
    ]);

    if ($archived) {
        $entry->delete();
    }

    return $entry->refresh()->load('latestStatus', 'lines');
}

it('renders one rowspan row per journal line in the flat grid', function () {
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit);

    $html = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $entry->id,
        'archived' => false,
    ])->call('loadFlatRow')->html();

    expect($html)->toContain('rowspan="2"')
        ->and($html)->toContain('je-flat-checkbox')
        ->and($html)->toContain('Flat Debit Account')
        ->and($html)->toContain('Flat Credit Account');
});

it('renders archived flat rows as read-only and non-editable', function () {
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit, archived: true);

    $html = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $entry->id,
        'archived' => true,
    ])->call('loadFlatRow')->html();

    expect($html)->toContain('je-flat-row')
        ->and($html)->not->toContain('Edit Fields');
});

it('edits flat-grid metadata and lines inline and saves atomically', function () {
    Gate::before(fn ($user, $ability) => $ability === 'update' ? true : null);
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit);

    $component = new JournalFlatRow;
    $component->mount($entry->id, false);
    $component->loadFlatRow();
    $component->startEdit();
    $component->draft['description'] = 'Updated from the flat grid';
    $component->draft['remarks'] = 'Flat edit test';
    $component->lineDrafts[$entry->lines[0]->id]['debit'] = '1,150.00';
    $component->lineDrafts[$entry->lines[1]->id]['credit'] = '1,150.00';
    $component->saveEdit();

    $entry->refresh();
    expect($component->editError)->toBeNull()
        ->and($component->editing)->toBeFalse()
        ->and($entry->description)->toBe('Updated from the flat grid')
        ->and($entry->remarks)->toBe('Flat edit test')
        ->and((float) $entry->debit_amount)->toBe(1150.0)
        ->and((float) $entry->credit_amount)->toBe(1150.0)
        ->and((float) $entry->lines[0]->debit)->toBe(1150.0)
        ->and((float) $entry->lines[1]->credit)->toBe(1150.0);
});

it('rejects unbalanced flat-grid edits and rolls back the metadata', function () {
    Gate::before(fn ($user, $ability) => $ability === 'update' ? true : null);
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $debitLine = $entry->lines->firstWhere('debit', '>', 0);

    $component = new JournalFlatRow;
    $component->mount($entry->id, false);
    $component->loadFlatRow();
    $component->startEdit();
    $component->draft['description'] = 'Must not be saved';
    $component->lineDrafts[$debitLine->id]['debit'] = '150.00';
    $component->saveEdit();

    $entry->refresh();
    expect($component->editing)->toBeTrue()
        ->and($component->editError)->not->toBeNull()
        ->and($entry->description)->toBe('Flat test entry')
        ->and((float) $entry->debit_amount)->toBe(100.0)
        ->and((float) $entry->credit_amount)->toBe(100.0);
});

it('refuses to enter edit mode on an archived entry', function () {
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit, archived: true);

    $component = new JournalFlatRow;
    $component->mount($entry->id, true);
    $component->loadFlatRow();
    $component->startEdit();

    expect($component->editing)->toBeFalse()
        ->and($component->editError)->not->toBeNull();
});

it('renders the editable inputs while editing', function () {
    Gate::before(fn ($user, $ability) => $ability === 'update' ? true : null);
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit);

    $html = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $entry->id,
        'archived' => false,
    ])->call('loadFlatRow')->call('startEdit')->html();

    expect($html)->toContain('wire:model.defer="draft.description"')
        ->and($html)->toContain('wire:model.blur="lineDrafts.')
        ->and($html)->toContain('Save Changes')
        ->and($html)->toContain('Cancel');
});

it('renders the save and cancel actions after the line cells in edit mode', function () {
    Gate::before(fn ($user, $ability) => $ability === 'update' ? true : null);
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit);

    $html = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $entry->id,
        'archived' => false,
    ])->call('loadFlatRow')->call('startEdit')->html();

    $firstRow = substr($html, 0, strpos($html, '</tr>'));
    expect(strpos($firstRow, 'saveEdit'))->toBeGreaterThan(strrpos($firstRow, 'lineDrafts'));
});

it('renders module-gated fields as editable for modules that define them', function () {
    Gate::before(fn ($user, $ability) => $ability === 'update' ? true : null);
    $manual = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit);

    $htmlManual = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $manual->id,
        'archived' => false,
    ])->call('loadFlatRow')->call('startEdit')->html();

    expect($htmlManual)->toContain('wire:model.defer="draft.receipt_date"')
        ->and($htmlManual)->toContain('wire:model.defer="draft.vat_category"')
        ->and($htmlManual)->toContain('wire:model.defer="draft.deductibility"')
        ->and($htmlManual)->toContain('wire:model.defer="draft.government_number"')
        ->and($htmlManual)->not->toMatch('/wire:model\.defer="draft\.expense_type"[^>]*disabled/')
        ->and($htmlManual)->not->toMatch('/wire:model\.defer="draft\.government_number"[^>]*disabled/');
});

it('renders module-gated fields as disabled inputs for modules that do not define them', function () {
    Gate::before(fn ($user, $ability) => $ability === 'update' ? true : null);
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $probe = StatusFlag::create([
        'flaggable_type' => \App\Models\StatusFlag::class,
        'flaggable_id' => $entry->id,
        'name' => 'Probe',
        'remarks' => 'test',
        'creator_id' => $this->user->id,
    ]);
    $entry->journable_type = \App\Models\StatusFlag::class;
    $entry->journable_id = $probe->id;
    $entry->save();

    $html = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $entry->id,
        'archived' => false,
    ])->call('loadFlatRow')->call('startEdit')->html();

    expect($html)->not->toContain('wire:model.defer="draft.receipt_date"')
        ->and($html)->not->toContain('wire:model.defer="draft.vat_category"')
        ->and($html)->not->toContain('wire:model.defer="draft.deductibility"')
        ->and($html)->toContain('je-card-')
        ->and($html)->toContain('wire:model.defer="draft.government_number"')
        ->and($html)->toMatch('/wire:model\.defer="draft\.government_number"[^>]*disabled/');
});

it('shows dashes for module-gated values in the flat grid view', function () {
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $entry->vat_category = 'domestic_purchase_of_goods';
    $entry->expense_type = 'hidden-expense-type';
    $entry->save();
    $probe = StatusFlag::create([
        'flaggable_type' => \App\Models\StatusFlag::class,
        'flaggable_id' => $entry->id,
        'name' => 'Probe',
        'remarks' => 'test',
        'creator_id' => $this->user->id,
    ]);
    $entry->journable_type = \App\Models\StatusFlag::class;
    $entry->journable_id = $probe->id;
    $entry->save();

    $html = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $entry->id,
        'archived' => false,
    ])->call('loadFlatRow')->html();

    expect($html)->not->toContain('Domestic Purchase of Goods')
        ->and($html)->not->toContain('hidden-expense-type');
});

it('renders read-only dates in the M d Y format on the flat grid', function () {
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    JournalEntry::whereKey($entry->id)->update(['journal_date' => '2026-11-04 10:00:00']);

    $html = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $entry->id,
        'archived' => false,
    ])->call('loadFlatRow')->html();

    expect($html)->toContain('Nov 04 2026');
});

it('opens the journal entry summary on the flat grid by default', function () {
    $toggle = file_get_contents(base_path('resources/views/reports/accounting/journal-entry-summary/_view-toggle.blade.php'));

    expect($toggle)->toContain("DEFAULT_VIEW = 'flat'");
});

it('keeps an empty-line fallback in the flat grid', function () {
    $entry = JournalEntry::create([
        'organization_id' => $this->organization->id,
        'description' => 'No lines',
        'journal_date' => now(),
        'debit_amount' => 0,
        'credit_amount' => 0,
        'ledger_amount' => 0,
        'creator_id' => $this->user->id,
    ]);
    StatusFlag::create([
        'flaggable_type' => JournalEntry::class,
        'flaggable_id' => $entry->id,
        'name' => 'Draft',
        'remarks' => 'test',
        'creator_id' => $this->user->id,
    ]);

    $html = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $entry->id,
        'archived' => false,
    ])->call('loadFlatRow')->html();

    expect($html)->toContain('No line items found');
});
