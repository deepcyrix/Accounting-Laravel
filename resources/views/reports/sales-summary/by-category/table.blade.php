<div class="card">
  <!-- TAB HEADER -->
  <ul class="nav nav-tabs" data-bs-toggle="tabs">

    <!-- Far Right Nav -->
    <li class="nav-item ms-auto d-flex gap-1">

      <a href="#report-plus" 
        class="nav-link" 
        title="Create Report" 
        data-bs-toggle="tab"
        {{-- {{ $scenarios->count() == 5 ? 'disabled' : '' }} --}}
        >
        <i class="ti ti-plus icon"></i>
      </a>

      <a href="#scenario-list" 
        class="nav-link" 
        title="All Reports" 
        data-bs-toggle="tab">
        <i class="ti ti-layout-list icon"></i>
      </a>

    </li>
  </ul>
  
  <!-- TAB CONTENT -->
  <div class="card-body">
    <div class="tab-content">


      <!-- Create Report -->
      <div class="tab-pane" id="report-plus">
        <div class="card">

          <div class="card-header">
            <h3 class="card-title">Create New Report</h3>
          </div>

          <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data">
              @csrf

              <!-- Name -->
              <div class="mb-3">
                <label class="form-label required">Name</label>
                <input type="text" class="form-control" name="label_name" placeholder="e.g. By Geographical" required>
              </div>

              <!-- Description -->
              <div class="mb-3">
                <label class="form-label">Description <span class="form-label-description">(optional)</span></label>
                <textarea class="form-control" name="description" rows="3" placeholder="Describe this report's categorization..."></textarea>
              </div>

              <!-- Category -->
              <div class="mb-3">
                <label class="form-label required">Categories <span class="form-label-description">(Select at least one category)</span></label>
                @livewire('core.category.forms.checkbox-select')
              </div>


              <!-- Buttons -->
              <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                  <i class="ti ti-check icon"></i> Save Report
                </button>
              </div>

            </form>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>