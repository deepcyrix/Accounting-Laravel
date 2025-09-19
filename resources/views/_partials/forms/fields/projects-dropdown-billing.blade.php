<div class="row">
  <div class="col-12" id="project-dd">
    <select id="project-select" class="projectselect col-" name="project_id" required
    data-progress='true'
    data-edit='true'>
      <option value="" disabled selected>--Select--</option>
    </select>
    @include('_partials.validation', [
      'invalid' => 'Select project that have contract payment terms',
     ])
  </div>
  <div class="col d-flex align-items-center">
    {{-- <a href="#" id="project-edit" class="d-none"  data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-pencil"></i> Edit</a> --}}
    <a href="#" id="project-edit" class="d-none" ><i class="ti ti-pencil"></i> Edit</a>
  </div>
  <p class="text-muted form-text">
    Can't find the project? <a href="{{ route('portal.projects.index') }}" class="" target="_blank">Click Here <i class="ti ti-external-link"></i></a> to create.
    {{-- Can't find the project?<br><a href="#" data-bs-toggle="modal" data-bs-target="#project-create-modal" id="project-create">Click Here</a> to create. --}}
    <a href="#" id="term-add" class="d-none">Add Term? <i class="ti ti-external-link"></i></a>
  </p>
</div>
