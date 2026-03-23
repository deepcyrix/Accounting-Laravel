<div>
    <div class="row">

      @if (!$is_customer_dependent)
        @livewire('task-select', [
          'name' => 'project_id',
          'placeholder' => 'Select project...',
          'required' => true,
          'searchable' => true,
          'clearable' => true,
          'options' => $options,
          'preselected' => old('project_id', $defaultValue),
        ])
      @else <!-- FOR PROGRESS BILLING -->
        @if ($options)
          @livewire('task-select', [
            'name' => 'project_id',
            'placeholder' => 'Select project...',
            'required' => true,
            'searchable' => true,
            'clearable' => true,
            'options' => $options,
            'preselected' => old('project_id', $defaultValue),
          ])
        @else
          <span class="text-warning fs-4">
            <i class="ti ti-alert-triangle"></i>
            Select a Customer that have contract project first
          </span>
        @endif
      @endif
        @isset($note)
            <p class="text-primary form-text my-0">
                <b>
                    NOTE:
                </b>
                {{-- Please select a customer before choosing a project. --}}
                {{ $note }}
            </p>
        @endisset
        <p class="text-muted form-text mb-0">
            {{-- Can't find the project? <a href="#" data-bs-toggle="modal" data-bs-target="#project-create-modal" id="project-create" data-cy="project-dropdown-create">Click Here</a> to create. --}}
            Can't find the project? <a href="{{ route('portal.projects.index') }}" class="" target="_blank">Click
                Here <i class="ti ti-external-link"></i></a> to create.
        </p>
    </div>
</div>

@push('scripts')
    <!-- PROGRESS BILLING SCRIPTS START -->
    @if ($is_customer_dependent)
        <script>

            document.addEventListener('livewire:init', function() {
                var projElmt = $('#project-select');

                Livewire.on('taskSelectChanged', function (payload) {
                  const data = Array.isArray(payload) ? payload[0] : payload;
                  if (data.name !== 'project_id') return;
                  let value = data.value;
                  Livewire.dispatch('fetchProject', {
                      project_id: value
                  });
                })

                Livewire.on('project_amount', function(data) {
                    $('select[name="project_id"]').trigger('change');
                    getServiceItems(data.id);
                    $('#project_amt').val(data.amount);
                    $('#project_amt').change();
                    $('.project_amt').val(data.amount);
                    $('.project_amt').change();
                });
            });
        </script>
    @endif
    <!-- PROGRESS BILLING SCRIPTS END -->

    <script>
        var projElmt = $('#project-select');
        projElmt.select2({
            dropdownAutoWidth: true,
            width: '100%',
            placeholder: "Select Project",
        });
    </script>
@endpush
