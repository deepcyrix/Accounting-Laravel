<div class="mb-3">
    @livewire('task-select', [
        'name'        => $name,
        'label'       => $label_name,
        'options'     => $years,
        'selected'    => $selected,
        'placeholder' => '-- Select ' . $label_name . ' --',
        'searchable'  => true,
        'clearable'   => false,
        'allowClear'  => false,
    ], key('year-select-' . $name))
</div>
