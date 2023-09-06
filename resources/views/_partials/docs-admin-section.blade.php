<div class="admin-section no-print">
  <span>Admin Section</span>
</div>

<div id="btn-edit" class="d-flex no-print">
  <div class="ms-auto">
    <!-- button for opening the edit state of signatories -->
    <button id="btn-edit-sign" class="non-focus btn btn-outline-primary mt-3" type="button">
      <i class="ti ti-pencil icon"></i>
      Edit Signatories
    </button>
  </div>
</div>


<!------------------------------- Output Section ----------------------------->
<section {{-- id="invoice-footer" --}} class="signatories-output mt-4 mb-3">
  <div class="row d-flex justify-content-center text-center">
    <div class="signatory-entry col-4">
      <div class="sign-title">Created By:</div>
      <div class="fw-bold mt-4">Cyrix Joshua B. Corpuz</div>
      <div id="position">Consulting Associate</div>
    </div>
    <div class="signatory-entry col-4">
      <div class="sign-title">Approved By:</div>
      <div class="fw-bold mt-4">Mira Jhontana C. Reyes</div>
      <div id="position">Assistant Manager</div>
    </div>
    <div class="signatory-entry col-4">
      <div class="sign-title">Reviewed By:</div>
      <div class="fw-bold mt-4">Ricky F. Dela Cruz</div>
      <div id="position">Manager</div>
    </div>
    <div class="signatory-entry col-4">
      <div class="sign-title">Facilitated By:</div>
      <div class="fw-bold mt-4">John Robert D. Catalan</div>
      <div id="position">Manager</div>
    </div>
    <div class="signatory-entry col-4">
      <div class="sign-title">Overseered By:</div>
      <div class="fw-bold mt-4">Pamela-Ruth C. Esquivel</div>
      <div id="position">CEO/President</div>
    </div>
  </div>
</section>
<!------------------------------- Output Section End ------------------------->



<!---------------------------- Input/Edit Section ---------------------------->
<div id="signatories-input-settings" class="mt-4">
  <div class="signatories-header">
    <div class="d-flex align-items-center my-3">
      <div class="me-auto"><h4 class="mb-0">Signatories Settings</h4></div>
      <div>
        <!-- when this button is clicked, it will close the edit state section and will prompt a confimation modal if the user wants to exit without saving -->
        <button id="close-edit" class="btn btn-sm-new-variation btn-outline-danger me-2" type="button" data-bs-toggle="modal" data-bs-target="#modal-confirm">
          <span class="btn-title pe-0 me-0">Cancel</span>
        </button>
      </div>
      <div>
        <!-- when this button is clicked, it will save the edited signatories and will toggle from edit state to output view -->
        <button id="done-edit" class="btn btn-sm-new-variation btn-success" type="button">
          <span class="btn-title pe-0 me-0">Done</span>
        </button>
      </div>
    </div>
  </div>

  <form action="#">
    <div class="signatory-repeater">
      <div class="row d-flex justify-content-center text-center" data-repeater-list="multiple">
        <div class="signatory-entry col-4 row p-1 m-0" data-repeater-item>
          <div id="signatory-input" class="col p-0 mt-4">
            <div class="form-group d-block">
              <input type="text" class="form-control sign-title text-center" placeholder="Role Title">
            </div>
            <div class="form-group d-block">
              <input type="text" class="form-control text-center fw-bold mt-4" placeholder="Name">
            </div>
            <div class="form-group d-block">
              <input type="text" class="form-control text-center" placeholder="Position">
            </div>
          </div>
          <div class="col-auto p-0">
            <button class="btn btn-icon btn-ghost-danger mt-4" type="button" data-repeater-delete>
              <i class="ti ti-x icon"></i>                
            </button>
          </div>
        </div>
      </div>
      <div id class="col-auto mt-3">
        <button class="non-focus btn btn-outline-primary" type="button" data-repeater-create>ADD NEW</button>
      </div>
    </div>
  </form>
</div>
<!--------------------------- Input/Edit Section End -------------------------->

