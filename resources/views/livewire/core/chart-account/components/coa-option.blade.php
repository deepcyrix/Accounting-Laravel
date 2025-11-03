<!-- THIS COMPONENT DOES NOT HAVE CLASS -->

@foreach ($chartAccounts as $chartAccount)
  <option value="{{ $chartAccount->id }}" @selected((old('parent_id') ?? $selectedParentId ?? null) == $chartAccount->id)>
    {!! str_repeat('-', $depth) !!} {{ $chartAccount->label_name }}
  </option>

  @if ($chartAccount->childrens->isNotEmpty())
    @include('livewire.core.chart-account.components.coa-option', [
        'chartAccounts' => $chartAccount->children,
        'depth' => $depth + 1,
        'selectedParentId' => $selectedParentId ?? null,
    ])
  @endif
@endforeach
