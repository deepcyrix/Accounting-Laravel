<div>
  <div>
    <!-- Preview -->
    {{-- <div class="mb-3 d-flex justify-content-center">
      <span class="badge badge-outline text-capitalize fw-normal fs-5" style="color: {{ $color }}; padding: 6px 12px;">
        {{ $name ?: 'Chart Of Account preview' }}
      </span>
    </div> --}}

    <div class="mb-3">
      <label class="form-label required">Name</label>
      <input type="text" 
        class="form-control @error('name') is-invalid @enderror" 
        name="name"
        maxlength="30"
        wire:model.live="name" 
        placeholder="Label name"
        required>
      @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea class="form-control @error('description') is-invalid @enderror" name="description" wire:model="description" placeholder="Optionally add a description"></textarea>
      @error('description') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
      {{-- <label class="form-check form-switch">
        <input 
          class="form-check-input" 
          type="checkbox" 
          wire:model.live="hasParent"
        >
        <span class="form-check-label">Has Parent COA</span>
      </label> --}}
    </div>

    <div class="mb-3">
      <label class="form-label required">Parent COA</label>
      @livewire('components.searchable-select', [
        'options' => $chartAccounts,
        // 'disabled' => !$hasParent,
        'name' => 'parent_id'
      ])
    </div>
  </div>
</div>

@script
<script>
  $wire.on('init_select2', (value) => {
    let parent = value[0].parent_id;
    $('#parent_id').val(value[0].parent_id).trigger('change');
  });
</script>
@endscript

@push('scripts')
  <script>
    document.addEventListener('livewire:init', function () {
      Livewire.on('render_select2', function(){
        initSelect2();
      });

      Livewire.on('enable_parent_select', function(){
        $('.select2').attr('disabled', false);
      });

      Livewire.on('disable_parent_select', function(){
        $('.select2').attr('disabled', true);
      });

      // Livewire.on('select2_readonly', function(){
      //   setSelect2Readonly();
      // });
    });
    function initSelect2() {
        $('.select2').select2({
            dropdownAutoWidth: true,
            dropdownParent: $('#modal-coa-form'),
            width: '100%',
            placeholder: "Select ATC",
        }).on('change', function (e) {
            // Sync to Livewire
            const value = $(this).val();
            Livewire.find($('.select2').closest('[wire\\:id]').attr('wire:id'))
                .set('parent_id', value);
            // Livewire.dispatch('computeTotalEwt');
        });
    }
  </script>
@endpush
