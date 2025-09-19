<div class="row">
  <div class="col-12" id="project-dd">
    <select id="project-select" class="projectselect form-select col" name="project_id" {{ isset($req) ? 'required' : '' }} data-cy="project-dropdown-select" 
    {{ isset($notDisabled) ? '' : 'disabled' }}>
      <option value="" disabled selected>--Select--</option>
    </select>
    @include('_partials.validation', [
      'invalid' => 'Select Project'
  ])
  </div>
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
    Can't find the project? <a href="{{ route('portal.projects.index') }}" class="" target="_blank">Click Here <i class="ti ti-external-link"></i></a> to create.
  </p>
</div>
