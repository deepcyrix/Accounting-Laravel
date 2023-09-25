<div class="row">
  <div class="col-12" id="project-dd">
    <select id="project-select" class="projectselect col-" name="project_id" required>
      <option value="" disabled selected>--Select--</option>
    </select>
  </div>
  <div class="col d-flex align-items-center">
    <a href="#" id="project-edit" class="d-none"  data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-pencil"></i> Edit</a>
  </div>
  <p class="text-muted form-text">
    Can't find the project? <a href="#" data-bs-toggle="modal" data-bs-target="#project-create-modal" id="project-create">Click Here</a> to create.
  </p>
  <div class="fs-5">
    <div class="mb-1">
      <span class="me-1">Contract Amount:</span>
      <span id="span-amt" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No Contract Amount found</span>
    </div>
  </div>
</div>
