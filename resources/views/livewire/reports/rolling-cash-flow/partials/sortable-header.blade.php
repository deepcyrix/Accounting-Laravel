@props(['align' => 'start'])
<th class="dtheader {{ $align === 'end' ? 'text-end' : '' }}" wire:click="sort('{{ $column }}')" role="button" style="cursor:pointer">
  {{ $label }}
  <i class="ti {{ $sortBy === $column ? ($sortDirection === 'asc' ? 'ti-arrow-up' : 'ti-arrow-down') : 'ti-arrows-sort' }} {{ $sortBy === $column ? 'text-primary' : 'text-muted' }}"></i>
</th>
