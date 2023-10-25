{{-- <div class="modal modal-blur fade" id="project-create-modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project-title">Create Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="project-create-form" method="POST" enctype="multipart/form-data" action="{{ route('core.projects.ajaxStore') }}">
        @csrf
        <div class="modal-body">
          <div class="row">
            <div class="col-12 mb-3">
              <label for="project-name" class="form-label required">Name</label>
              <input type="text" name="name" id="project-name" class="form-control" placeholder="Name">
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter name
              </div>
            </div>
            <div class="col mb-3">
              <label class="form-label" for="project-start-date">Start Date</label>
              <input type="date" class="form-control
                @error('start') is-invalid @enderror"
                name="start"
                id="project-start-date"
                required value="{{ date('Y-m-d') }}" required>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter start date
              </div>
            </div>
            <div class="col mb-3">
              <label class="form-label" for="project-due-date">Expected Completion Date</label>
              <input type="date" class="form-control
                @error('due') is-invalid @enderror"
                name="due"
                id="project-due-date"
                required value="{{ date('Y-m-d') }}" required>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter due date
              </div>
            </div>
            <div class="col-12 mb-3">
              <label for="organization" class="form-label">Customer</label>
              <select name="organization_id" class="form-select" readonly id="organization">
                <option value="{{ auser()->organization->id }}" selected>{{ auser()->organization->name }}</option>
              </select>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Contract Amount <span class="text-small">(Optional)</span></label>
					    <input type="number" name="amount" id="amount" placeholder="Enter Total amount of the Project" class="form-control">
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Remarks <span class="text-small">(Optional)</span></label>
					    <textarea id="remarks" class="form-control" name="remarks" rows="4" placeholder="Enter Remarks"></textarea>
            </div>
          </div>
          <button type="submit" id="project-submit-btn" class="btn btn-primary ms-auto">
            Create Project
          </button>
        </div>
      </form>
    </div>
  </div>
</div> --}}

 <div class="modal modal-blur fade" id="project-create-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="project-title">Create Project</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <form id="project-create-form" method="POST" enctype="multipart/form-data" action="{{ route('core.projects.ajaxStore') }}">
          @csrf
          <div class="modal-body">
            <div class="row">
              <div class="col-12 mb-3">
                <label for="project-name" class="form-label required">Name</label>
                <input type="text" name="name" id="project-name" class="form-control" placeholder="Name">
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please enter name
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Create Project</button>
          </div>
        </form>
      </div>
    </div>
  </div>
