<?php

use App\Livewire\Core\JournalEntry\Table\JournalFlatRow;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use App\Models\StatusFlag;
use Illuminate\Support\Facades\DB;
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

it('renders archived flat rows as read-only', function () {
    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit, archived: true);

    $html = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $entry->id,
        'archived' => true,
    ])->call('loadFlatRow')->html();

    expect($html)->toContain('je-flat-row')
        ->and($html)->not->toContain('startEdit')
        ->and($html)->not->toContain('Edit');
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

it('shows vat category and deductibility dropdowns when editing a bank transaction journal entry', function () {
    Gate::before(fn () => true);

    $bankAccount = BankAccount::factory()->create([
        'organization_id' => $this->organization->id,
    ]);

    $bankTransactionId = DB::table('bank_transactions')->insertGetId([
        'organization_id' => $this->organization->id,
        'creator_id' => $this->user->id,
        'bank_account_id' => $bankAccount->id,
        'code' => 'BT-TEST-001',
        'level' => 1,
        'desc' => 'Test bank transaction',
        'date' => now()->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $entry = makeFlatJournalEntry($this->organization, $this->user, $this->coaDebit, $this->coaCredit);
    $entry->journable_type = BankTransaction::class;
    $entry->journable_id = $bankTransactionId;
    $entry->save();

    $component = Livewire::test(JournalFlatRow::class, [
        'journalEntryId' => $entry->id,
        'archived' => false,
    ])->call('loadFlatRow')->call('startEdit');

    expect($component->get('editError'))->toBeNull();
    expect($component->get('editing'))->toBeTrue();

    $html = $component->html();

    expect($html)->toContain('draft.vat_category')
        ->and($html)->toContain('draft.deductibility');
});
