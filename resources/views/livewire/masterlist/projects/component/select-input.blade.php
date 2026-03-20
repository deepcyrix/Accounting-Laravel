<div>
    <div class="row">

        @livewire('task-select', [
            'name' => 'project_id',
            'placeholder' => 'Select project/client...',
            'required' => true,
            'searchable' => true,
            'clearable' => true,
            'options' => $options,
            'preselected' => old('project_id', $defaultValue),
        ])
        {{-- <div class="col-12" id="project-dd">
      <select id="project-select" class="projectselect form-select col" name="project_id" @if (isset($req)) {{ $req == true ? 'required' : '' }} @endif data-cy="project-dropdown-select"
      {{ isset($notDisabled) ? '' : 'disabled' }}>
        <option value="" disabled selected>--Select--</option>
        @foreach ($options as $option)
          <option value="{{ $option->id }}"
            @selected($option->id === $defaultValue)>
            {{ $option->name }}
          </option> 
        @endforeach
      </select>
      @include('_partials.validation', [
        'invalid' => 'Select Project'
    ])
    </div> --}}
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
            $(".projectselect").on('select2:select', function(e) {
                let value = $(this).val();
                Livewire.dispatch('fetchProject', {
                    project_id: value
                });
            });

            document.addEventListener('livewire:init', function() {
                var projElmt = $('#project-select');

                Livewire.on('render_select2', function() {
                    projElmt.select2({
                        dropdownAutoWidth: true,
                        width: '100%',
                        placeholder: "Select Project",
                    });
                });

                Livewire.on('project_amount', function(data) {
                    $(".projectselect").trigger('change');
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
