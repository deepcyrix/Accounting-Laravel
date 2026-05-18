<div class="mb-3">
    @livewire('task-select', [
        'name'        => $name,
        'label'       => $label_name . (!empty($valueColumnBadge)
            ? ' <span class="small text-muted ms-1"><i class="ti ti-info-circle"></i> ' . $valueColumnBadge . '</span>'
            : ''),
        'options'     => collect($displayValues)
                            ->mapWithKeys(fn ($item) => [(string) $item['id'] => $item['label']])
                            ->toArray(),
        'selected'    => $selectedValue,
        'placeholder' => '-- Select ' . $label_name . ' --',
        'searchable'  => true,
        'clearable'   => true,
        'allowClear'  => true,
    ], key('entity-select-' . $name))
</div>