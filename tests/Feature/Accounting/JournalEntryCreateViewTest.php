<?php

test('journal entry create view uses single-table layout with all fields', function () {
    $view = file_get_contents(resource_path('views/accounting/journal-entries/create.blade.php'));

    expect($view)
        ->toContain('core.journal-entry.form.journal-entry-line-repeater')
        ->toContain('id="draft-btn"')
        ->toContain('journalEntryForm')
        ->toContain('je-shared-journal_date')
        ->toContain('je-shared-description')
        ->not->toContain('More details');
});

test('journal entry create view keeps required shared field names', function () {
    $view = file_get_contents(resource_path('views/accounting/journal-entries/create.blade.php'));

    foreach ([
        'name="description"',
        'name="journal_date"',
        'name="tax_date"',
        'name="vat_category"',
        'name="deductibility"',
        'name="receipt_date"',
        'name="expense_type"',
        'name="vat_quarter_filled"',
        'name="itr_quarter"',
        'name="ewt_quarter"',
        'name="remarks"',
        'name="supporting_document"',
    ] as $field) {
        expect($view)->toContain($field);
    }
});

test('manual journal entry create view uses single-table layout with all fields', function () {
    $view = file_get_contents(resource_path('views/accounting/manual-journal-entries/create.blade.php'));

    expect($view)
        ->toContain('core.journal-entry.form.journal-entry-line-repeater')
        ->toContain('id="draft-btn"')
        ->toContain('id="submit-btn"')
        ->toContain('journalEntryForm')
        ->toContain('project_id')
        ->not->toContain('More details');
});

test('journal entry repeater shows editable shared fields on first row and display text on following rows', function () {
    $view = file_get_contents(resource_path('views/livewire/core/journal-entry/form/journal-entry-line-repeater.blade.php'));

    expect($view)
        ->toContain('Journal Entry Table')
        ->toContain('id="addRow"')
        ->toContain('data-shared="journal_date"')
        ->toContain('data-shared="description"')
        ->toContain('data-shared="tax_date"')
        ->toContain('je-shared-display')
        ->toContain('$isFirst')
        ->not->toContain('je-fill-suggestion');
});
