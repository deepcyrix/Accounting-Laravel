@php
  $owner = $branchOwner ?? null;
  if (! $owner) {
      foreach (['invoice', 'order', 'receipt', 'ot', 'period', 'voucher', 'pr', 'advanceEntry', 'allocation'] as $var) {
          if (isset($$var)) {
              $owner = $$var;
              break;
          }
      }
  }
  $selected = old('organization_branch_id')
      ?? ($owner?->organization_branch_id
          ?? (isset($duplicate_invoice) ? $duplicate_invoice?->organization_branch_id : null));
  $branchOptions = \App\Models\OrganizationBranch::where('organization_id', auser()->active_organization_id)
      ->where('status', 'active')
      ->orderByDesc('is_head_office')
      ->orderBy('name')
      ->get()
      ->mapWithKeys(fn ($b) => [$b->id => "{$b->branch_code} - {$b->name}"])
      ->toArray();
@endphp
<div class="card border-0 mb-3">
  @livewire('task-select', [
    'name'        => 'organization_branch_id',
    'placeholder' => 'Select branch..',
    'options'     => $branchOptions,
    'preselected' => $selected,
    'searchable'  => false,
    'clearable'   => false,
  ])
</div>
