
    <div id="tree">
      <div class="row">

        <div class="search-categories mb-3">
          <span class="input-icon">
            <input id="tree-search" type="text" class="form-control" placeholder="Search…">
            <span class="input-icon-addon me-3">
              <!-- Download SVG icon from http://tabler-icons.io/i/search -->
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
            </span>
          </span>
          <div class="search-conditions ms-2 mt-1">
            <label class="form-check form-check-inline">
              <input id="search-contains" class="form-check-input" type="radio" name="search-cond" checked>
              <span class="form-check-label">Contains</span>
            </label>
            <label class="form-check form-check-inline">
              <input id="search-exactmatch" class="form-check-input" type="radio" name="search-cond">
              <span class="form-check-label">Exact Match</span>
            </label>
          </div>
        </div>

        <div class="ms-2 mb-3">
          {{-- <a id="toggle-checkbox" href="#" class="btn btn-primary">
            Select
          </a> --}}
          <a id="toggle-checkbox" href="#">
            Multiple Select
          </a> | 
          <a id="collapse-tree" href="#">
            Collapse All
          </a> | 
          <a id="expand-tree" href="#" class="" onclick="$('#jstree-ajax').jstree('open_all');">
            Expand All
          </a>
        </div>

        

        <div class="col-sm-12">
          <div class="card">
            <div class="card-body p-3">
              <a id="add-main" href="" class="btn btn-primary mb-3">
                <i class="ti ti-plus me-1"></i> Add Main
              </a>
              <div id="tree-cfinflows-categories"></div>
            </div>
          </div>
        </div>

        {{-- <div id="tree-cf-categories"></div> --}}
        
      </div>
    </div>