<?php

namespace App\Livewire\SearchSelectVault\CreateFragment;

use App\Models\Vendor;
use Livewire\Component;

class CreateVendor extends Component
{
    /** Name of the search-select instance this fragment belongs to. */
    public $searchSelectName;

    /** Text already typed by the user. */
    public $text = '';

    /** Vendor shape being created. Mirrors MasterlistController::store(). */
    public $vendor_type = 'corporate';

    public $company_name = '';
    public $first_name = '';
    public $middle_name = '';
    public $last_name = '';

    /** Similar existing vendors that may be linked instead. */
    public $duplicates = [];

    /** True when an identical vendor already exists and must be linked, not duplicated. */
    public $hasExactMatch = false;

    public function mount()
    {
        $this->company_name = trim((string) $this->text);
    }

    public function updatedVendorType()
    {
        if ($this->isIndividual()) {
            $this->company_name = '';
        } else {
            $this->first_name = '';
            $this->middle_name = '';
            $this->last_name = '';
        }

        $this->reset(['duplicates', 'hasExactMatch']);
        $this->resetValidation();
    }

    public function updatedCompanyName()
    {
        $this->reset(['duplicates', 'hasExactMatch']);
    }

    public function updatedFirstName()
    {
        $this->reset(['duplicates', 'hasExactMatch']);
    }

    public function updatedMiddleName()
    {
        $this->reset(['duplicates', 'hasExactMatch']);
    }

    public function updatedLastName()
    {
        $this->reset(['duplicates', 'hasExactMatch']);
    }

    public function create()
    {
        $this->validateName();

        if ($this->isIndividual()) {
            $this->createFromNames();

            return;
        }

        $this->createFromCompanyName();
    }

    protected function createFromCompanyName()
    {
        $name = trim($this->company_name);

        $exact = Vendor::organizationWide()
            ->whereRaw('LOWER(TRIM(company_name)) = ?', [mb_strtolower($name)])
            ->first();

        if ($exact) {
            $this->flagDuplicate($exact);

            return;
        }

        $this->duplicates = Vendor::organizationWide()
            ->where('company_name', 'like', '%'.$name.'%')
            ->whereRaw('LOWER(TRIM(company_name)) <> ?', [mb_strtolower($name)])
            ->limit(5)
            ->get()
            ->map(fn ($vendor) => ['id' => $vendor->id, 'text' => $vendor->entry])
            ->all();

        $this->hasExactMatch = false;

        if ($this->duplicates === []) {
            $this->store();
        }
    }

    protected function createFromNames()
    {
        $first = mb_strtolower(trim($this->first_name));
        $middle = trim($this->middle_name);
        $last = mb_strtolower(trim($this->last_name));

        $exact = Vendor::organizationWide()
            ->whereNull('company_name')
            ->whereRaw('LOWER(TRIM(first_name)) = ?', [$first])
            ->whereRaw('LOWER(TRIM(last_name)) = ?', [$last])
            ->where(function ($query) use ($middle) {
                $middle === ''
                    ? $query->where(fn ($q) => $q->whereNull('middle_name')->orWhereRaw('TRIM(middle_name) = ?', ['']))
                    : $query->whereRaw('LOWER(TRIM(middle_name)) = ?', [mb_strtolower($middle)]);
            })
            ->first();

        if ($exact) {
            $this->flagDuplicate($exact);

            return;
        }

        $this->duplicates = [];
        $this->hasExactMatch = false;

        $this->store();
    }

    protected function flagDuplicate(Vendor $vendor)
    {
        $this->duplicates = [['id' => $vendor->id, 'text' => $vendor->entry]];
        $this->hasExactMatch = true;
    }

    public function createAnyway()
    {
        $this->validateName();
        $this->store();
    }

    public function link($id)
    {
        $linked = collect($this->duplicates)->firstWhere('id', $id);

        if (! $linked) {
            return;
        }

        $this->dispatch('searchSelectCreated', [
            'name' => $this->searchSelectName,
            'id' => $linked['id'],
            'text' => $linked['text'],
        ]);
    }

    public function render()
    {
        return view('livewire.search-select-vault.create-fragment.create-vendor');
    }

    protected function validateName()
    {
        if ($this->isIndividual()) {
            $this->validate(
                [
                    'first_name' => 'required|string|max:255',
                    'middle_name' => 'nullable|string|max:255',
                    'last_name' => 'required|string|max:255',
                ],
                [
                    'first_name.required' => 'Please enter the first name.',
                    'last_name.required' => 'Please enter the last name.',
                ]
            );

            return;
        }

        $this->validate(
            ['company_name' => 'required|string|max:255'],
            ['company_name.required' => 'Please enter a vendor name.']
        );
    }

    protected function isIndividual(): bool
    {
        return $this->vendor_type === 'individual';
    }

    protected function store()
    {
        $attributes = [
            'organization_id' => auser()->active_organization_id,
            'is_active' => true,
            'company_name' => null,
            'first_name' => null,
            'middle_name' => null,
            'last_name' => null,
        ];

        if ($this->isIndividual()) {
            $attributes['first_name'] = trim($this->first_name);
            $attributes['middle_name'] = trim($this->middle_name) ?: null;
            $attributes['last_name'] = trim($this->last_name);
        } else {
            $attributes['company_name'] = trim($this->company_name);
        }

        $vendor = Vendor::create($attributes);

        $this->dispatch('searchSelectCreated', [
            'name' => $this->searchSelectName,
            'id' => $vendor->id,
            'text' => $vendor->entry,
        ]);
    }
}
