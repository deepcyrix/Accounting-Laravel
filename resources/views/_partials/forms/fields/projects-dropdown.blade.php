<div class="row">
  <div class="col-12" id="project-dd">
    <select id="project-select" class="projectselect form-select col" name="project_id" {{ isset($req) ? 'required' : '' }} data-cy="project-dropdown-select">
      <option value="" disabled selected>--Select--</option>
    </select>
    @include('_partials.validation', [
      'invalid' => 'Select Project'
    ])
  </div>
  <div class="col d-flex align-items-center">
    {{-- <a href="#" id="project-edit" class="d-none"  data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-pencil"></i> Edit</a> --}}
    <a href="#" id="project-edit" class="d-none" ><i class="ti ti-pencil"></i> Edit</a>
  </div>
  {{-- <p class="text-muted form-text mb-0"> --}}
  <small class="form-hint mt-1">
    Can't find the project? <a href="#" data-bs-toggle="modal" data-bs-target="#project-create-modal" id="project-create" data-cy="project-dropdown-create">Click Here</a> to create.
  </small>
 {{--  </p> --}}
</div>
