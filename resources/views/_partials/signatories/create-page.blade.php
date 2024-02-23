<style>
.sign-position[type="text"] {
  background-color : white; 
}
</style>
{{-- @if($isAdmin ?? false) --}}
<div class="admin-section no-print">
  <span>Admin Section</span>
</div>
{{-- @endif --}}

<div id="btn-edit" class="d-flex no-print">
  <div class="ms-auto">
    <!-- button for opening the edit state of signatories -->
    <button id="btn-edit-sign" class="non-focus btn btn-outline-primary mt-3" type="button" data-cy="signatories-edit-btn">
      <i class="ti ti-pencil icon"></i>
      Edit Signatories
    </button>
  </div>
</div>

<!------------------------------- Output Section ----------------------------->
<section class="signatories-output mt-4 mb-3">
  <div class="row d-flex justify-content-center text-center" id="signatories-output-div">
    {{-- content loading via ajax --}}
  </div>
</section>
<!------------------------------- Output Section End ------------------------->

<!---------------------------- Input/Edit Section ---------------------------->
<div id="signatories-input-settings" class="mt-4">
  <div class="signatories-header">
    <div class="d-flex align-items-center my-3 mb-0">
      <div class="me-auto"><h4 class="mb-0">Signatories Settings</h4></div>
      <div>
        <!-- when this button is clicked, it will close the edit state se ction and will prompt a confimation modal if the user wants to exit without saving -->
        <button id="close-edit" class="btn btn-sm-new-variation btn-outline-danger me-2" type="button" data-bs-toggle="modal" data-bs-target="#modal-confirm" data-cy="signatories-cancel-btn">
          <span class="btn-title pe-0 me-0">Cancel</span>
        </button>
      </div>
      <div>
        <!-- when this button is clicked, it will save the edited signatories and will toggle from edit state to output view -->
        <button id="done-edit" class="btn btn-sm-new-variation btn-success" type="button" data-cy="signatories-done-btn">
          <span class="btn-title pe-0 me-0">Done</span>
        </button>
      </div>
    </div>
  </div>

  {{-- <form action="#" method="post">
    @csrf --}}
    <div class="signatory-repeater">
      <div class="row d-flex justify-content-center text-center" id="repeater-div" data-repeater-list="signatories">
        {{-- this is blueprint for repeater item --}}
        <div class="signatory-entry col-4 row p-1 m-0" data-repeater-item id="repeater-blueprint" style="display: none;">
          <div class="col p-0 mt-4 signatory-input">
            <div class="form-group d-block">
              <input type="text" class="form-control sign-title text-center" name="signatories[0][sign_title]" placeholder="Signatory Role Title" data-cy="signatories-title">
               <small class="form-hint">example: Prepared By, Approved By, etc.</small>
            </div>
            <div class="form-group d-block my-2">
              {{-- <input type="text" class="form-control sign-name text-center fw-bold mt-4" name="signatories[0][sign_name]" placeholder="Name" data-cy="signatories-name"> --}}
              <select  name="signatories[0][sign_name]" class="form-select selectApprover sign-name" id="" data-cy="signatories-name" required>
              </select>
              @include('_partials.validation', [
                'invalid' => 'select signatory'
              ])
            </div>
            <div class="form-group d-block">
              <input type="text" class="form-control sign-position text-center" name="signatories[0][sign_position]" placeholder="Position" data-cy="signatories-position" readonly>
            </div>
          </div>
          <div class="col-auto p-0">
            <button class="btn btn-icon btn-ghost-danger mt-4" type="button" data-repeater-delete data-cy="signatories-remove-btn">
              <i class="ti ti-x icon"></i>
            </button>
          </div>
        </div>
        {{-- other signatory items loading via ajax from default signatory setting --}}
      </div>
      <div class="col-auto mt-3">
        <button id="add-item" class="non-focus btn btn-outline-primary" type="button" data-repeater-create data-cy="signatories-add-btn">New</button>
      </div>
    </div>
  {{-- </form> --}}
</div>
<!--------------------------- Input/Edit Section End -------------------------->

