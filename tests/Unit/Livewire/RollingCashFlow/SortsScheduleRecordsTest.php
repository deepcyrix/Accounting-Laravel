<?php

use App\Livewire\Reports\RollingCashFlow\Concerns\SortsScheduleRecords;
use Livewire\Component;
use Livewire\WithPagination;

class SortsScheduleRecordsTestDouble extends Component
{
    use WithPagination;
    use SortsScheduleRecords;

    public $sortBy;

    public function sortValue($record, $column)
    {
        return $record->{$column} ?? null;
    }
}

it('keeps input order when sortBy is null', function () {
    $component = new SortsScheduleRecordsTestDouble();
    $component->sortBy = null;

    $records = collect([
        (object) ['name' => 'Beta'],
        (object) ['name' => 'Alpha'],
    ]);

    expect($component->applySort($records)->pluck('name')->all())->toBe(['Beta', 'Alpha']);
});

it('sorts ascending by default', function () {
    $component = new SortsScheduleRecordsTestDouble();
    $component->sortBy = 'name';

    $records = collect([
        (object) ['name' => 'Beta'],
        (object) ['name' => 'Alpha'],
    ]);

    expect($component->applySort($records)->pluck('name')->all())->toBe(['Alpha', 'Beta']);
});

it('sorts descending when direction is desc', function () {
    $component = new SortsScheduleRecordsTestDouble();
    $component->sortBy = 'amount';
    $component->sortDirection = 'desc';

    $records = collect([
        (object) ['amount' => 100],
        (object) ['amount' => 300],
        (object) ['amount' => 200],
    ]);

    expect($component->applySort($records)->pluck('amount')->all())->toBe([300, 200, 100]);
});

it('toggles direction on the same column', function () {
    $component = new SortsScheduleRecordsTestDouble();
    $component->sortBy = 'name';
    $component->sortDirection = 'asc';

    $component->sort('name');
    expect($component->sortDirection)->toBe('desc');

    $component->sort('name');
    expect($component->sortDirection)->toBe('asc');
});

it('resets direction to asc when switching columns', function () {
    $component = new SortsScheduleRecordsTestDouble();
    $component->sortBy = 'name';
    $component->sortDirection = 'desc';

    $component->sort('amount');
    expect($component->sortBy)->toBe('amount');
    expect($component->sortDirection)->toBe('asc');
});
