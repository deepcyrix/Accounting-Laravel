{{-- =============== Payment Instructions Card Start ===============  --}}
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="d-grid gap-2">
      <div class="mt-1">
        <div class="form-label">Payment Instuctions</div>
      </div>
      <button id="btn-print" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-paymentInstruct">
        <span id="button-text">
          <i class="ti ti-eye icon"></i>
          Show Payment Instructions
        </span>
        <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
      </button>
    </div>
  </div>
</div>
{{-- =============== Payment Instructions Card End ===============  --}}
@section('modals')
  {{-- Payment Instructions Modal --}}
  <div class="modal modal-right large fade" id="modal-paymentInstruct" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Payment Instructions</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
        	{{-- Output here the Payment Instructions from Invoice Settings --}}
            <div>
              {!! $organization->invoiceEmailSetting->instruction !!}
            </div>
        	{{-- <div>
			      <p>Please follow the instructions below to complete your payment:</p>
			      <ol>
			        <li>
			            <b>Bank Transfer:</b>
			            <ul>
			                <li>Bank Name: ABC Bank</li>
			                <li>Account Number: 123456789</li>
			                <li>Account Name: Alpha Corporation</li>
			                <li>SWIFT Code: ABCD1234</li>
			            </ul>
			        </li>
			        <li>
			            <b>Online Payment:</b>
			            <ul>
			                <li>Visit our payment portal at <a href="https://www.alphacorp.com/pay">www.alphacorp.com/pay</a></li>
			                <li>Enter your invoice number: [Invoice ID]</li>
			                <li>Follow the on-screen instructions to complete your payment.</li>
			            </ul>
			        </li>
			        <li>
			            <b>Checks:</b>
			            <ul>
			                <li>Make checks payable to: Alpha Corporation</li>
			                <li>Mail to: 123 Main Street, Suite 100, City, Country, 12345</li>
			            </ul>
			        </li>
			        <li>
			            <b>Contact Us:</b>
			            <ul>
		                <li>If you have any questions or need assistance, please contact our billing department at (123) 456-7890 or email us at billing@alphacorp.com.</li>
			            </ul>
			        </li>
			      </ol>
        	</div> --}}
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
@endsection