@extends('__layouts.page-layouts.content')

@section('title', 'Basic Invoice')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/invoices/invoice-print.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
@endsection


@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9">
      <div id="salesorder-doc" class="doc-preview card border-0 mb-3">
        <div class="card-body" id="form-printable">

        	<section id="company-header">
            <div class="row mb-0">
              <div id="company-identity" class="col-xs-6 d-flex align-items-center my-2 pe-5">

              	{{-- !! Note !! If there is logo set up in Invoice Settings, show this --}}
                <img id="print-logo" class="client-logo" src="{{ asset('doi/images/branding/doi-logo.png') }}">

                {{-- If there is no image set up in Invoice Settings, set this as default: --}}
                {{-- <span id="company-name">DeepOffice, Inc.</span> --}}


              </div>
              <div id="company-info" class="col-xs-6 my-2">
                <div>TIN: <strong>010-088-875</strong></div>
                <div>https://deepofficegroup.com</div>
                <div>cfo@deepofficegroup.com</div>
                <div>+632 683 7565</div>
              </div>
              <div id="company-address" class="col-xs-6 my-2">
                <div>7th Flr 8 Rockwell, Hidalgo Drive, Rockwell Center</div>
                <div>Makati, Metro Manila 1210</div>
                <div>Philippines</div>
              </div>
            </div>
				  </section>

				  <hr class="mt-2">

				  <section id="doc-header">
				  	<div class="d-flex justify-content-between">
					  	<div class="invoice-to px-4">
	              <p class="fw-bold fs-3 mb-1 subtitle">Invoice To:</p>
	              <p id="customer-name" class="fw-bold mb-1">Thomas Shelby</p>
	              <div class="mb-1">
	                <span class="me-1">Address:</span>
	                <span id="customer-address1"  class="fw-semibold">Shelby Company Limited</span>
	                <div id="customer-address2" class="fw-semibold" style="">Small Heath, B10 0HF, UK</div>
	              </div>
	              <div class="mb-1">
	                 <span class="me-1">TIN:</span>
	                 <span id="customer-tin">718-986-606</span>
	              </div>
	              <div class="mb-1">
	                 <span class="me-1">Email:</span>
	                 <span id="customer-email">peakyFBlinders@gmail.com</span>
	              </div>
	              <div class="mb-1">
	                 <span class="me-1">Contact:</span>
	                 <span id="customer-contact">0929-123-3456</span>
	              </div>
	            </div>
	            <div class="invoice-info px-4" style="margin-top:-6px;">
	              <span class="fw-bold form-title">SALES INVOICE</span>
	              <p id="form-control-no" class="subtitle mb-2"><strong>SLI#221005000001</strong></p>
	              <div class="mb-2">
	                <span class="me-1">Date Issued:</span>
	                <span class="fw-semibold">25/08/2021</span>
	              </div>
	              <div class="mb-2">
	                <span class="me-1">Date Due:</span>
	                <span class="fw-semibold">29/08/2021</span>
	              </div>
	              <div class="mb-2">
	                <span class="me-1">Project:</span>
	                <span class="fw-semibold">New Era University</span>
	              </div>


	            </div>
	          </div>
				  </section>

				  <section id="doc-items" class="pt-4">
				  	<div class="table-responsive px-2">
		          <table id="doc-items-list" class="table border-top">
		            <thead{{--  class="bg-primary-lt" --}}>
		              <tr>
		                <th>Item</th>
		                <th>Description</th>
		                <th class="text-center">Qty</th>
		                <th class="text-center">Unit Price</th>
		                <th class="text-center">Amount</th>
		              </tr>
		            </thead>
		            <tbody>
		              <tr>
		                <td class="fw-bold">12960</td>
		                <td>
		                	<div class="main-item fw-bold">12.96kWp Solar Grid-tied System</div>
		                	<div class="sub-item">Jinko Solar 530-540Wp</div>
		                	<div class="sub-item">Growatt 5000X</div>
		                	<div class="sub-item">Mounting System Clenergy</div>
		                	<div class="sub-item">Online Monitoring</div>
		                	<div class="sub-item">DC & AC Components</div>
		                	<div class="sub-item">Design, Engineering, Installation</div>
		                	<div class="sub-item">Rapid Shutdown Components</div>
		                </td>
		                <td class="text-center">
		                	<div class="main-item">1</div>
		                	<div class="sub-item">24</div>
		                	<div class="sub-item">2</div>
		                	<div class="sub-item">LOT</div>
		                	<div class="sub-item">LOT</div>
		                	<div class="sub-item">LOT</div>
		                	<div class="sub-item">LOT</div>
		                	<div class="sub-item">LOT</div>
		                </td>
		                <td class="text-center">₱600,000</td>
		                <td class="text-end">₱600,000</td>
		              </tr>
		              <tr>
		                <td>Frest Admin Template</td>
		                <td>Angular Admin Template</td>
		                <td class="text-center">1</td>
		                <td class="text-center">$22</td>
		                <td class="text-end">$22.00</td>
		              </tr>
		              <tr>
		                <td>Apex Admin Template</td>
		                <td>HTML Admin Template</td>
		                <td class="text-center">2</td>
		                <td class="text-center">$17</td>
		                <td class="text-end">$34.00</td>
		              </tr>
		              <tr>
		                <td>Robust Admin Template</td>
		                <td>React Admin Template</td>
		                <td class="text-center">1</td>
		                <td class="text-center">$66</td>
		                <td class="text-end">$66.00</td>
		              </tr>
		            </tbody>
		          </table>
		        </div>
				  </section>

				  <section id="payment-info">
				  	<div class="d-flex justify-content-between">
					  	<div id="doc-notes" class="mt-5 ps-3 pe-4">
						  	<p>
						  		<strong>Payment Options:</strong>
									<p>*Cash : deposit to Asian United Bank (AUB): SolarNRG Philippines Inc. - 059-01-000063-1 <br>
									**Check : please make checks payable to SOLARNRG PHILIPPINES INC.</p>
						  	</p>
						  </div>

						  <div id="total-breakdown" class="ms-auto pt-4 px-2">
			          <table id="breakdowns" class="table text-end ps-5 mb-5">
			          	<tbody>
			          		<tr>
			          			<td>Subtotal:</td> 
			          			<td>₱11,078.00</td>
			          		</tr>
			          		<tr>
			          			<td>VAT Sales:</td> 
			          			<td>₱5,337.50</td>
			          		</tr>
			          		<tr>
			          			<td>VAT Zero-Rated:</td> 
			          			<td>₱5,100.00</td>
			          		</tr>
			          		<tr>
			          			<td>VAT Exempt:</td> 
			          			<td>₱0.00</td>
			          		</tr>
			          		<tr>
			          			<td>Subtotal Sales:</td> 
			          			<td>₱10,437.00</td>
			          		</tr>
			          		<tr>
			          			<td>VAT:</td> 
			          			<td>₱640.50</td>
			          		</tr>
			          		<tr id="total-1">
			          			<td>Total Amount Due for Non withholding Tax Agent:</td> 
			          			<td>₱11,078.00</td>
			          		</tr>
			          		<tr>
			          			<td id="less-withholding-title">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong>WV050: 12%</strong>):</td> 
			          			<td>₱3,948.00</td>
			          		</tr>
			          		<tr id="total-2">
			          			<td>Total Amount Due For Withholding Tax Agent:</td> 
			          			<td>₱9,825.50</td>
			          		</tr>
			          	</tbody>
			          </table>
						  </div>
						</div>
				  </section>
        </div>
      </div>
    </div>
    <div class="col-md-5 col-lg-3">
      <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <div class="mt-1">
                <div class="form-label">Print Options</div>
              </div>
              <button id="btn-print" class="btn btn-primary">
			          <span id="button-text">
									<i class="ti ti-printer icon"></i>
			            Print Document
			          </span>
			          <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
			        </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')

  <div class="modal modal-blur fade" id="modal-confirm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>

          <h3>Your changes are not yet saved</h3>
          <div class="text-muted">Are you sure you want to exit without saving your changes?</div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col">
              	<a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a>
              </div>
              <div class="col">
              	<a id="exit-nosave" href="#" class="btn btn-danger w-100" data-bs-dismiss="modal">
              		Exit without saving
              	</a>
             	</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
<script>
/* Ensures all the styles && scripts are loaded before enabling print */
  $(document).ready(function() {
    var printButton = $('#btn-print');
    var spinner = $('#spinner');

    printButton.on('click', function() {

      spinner.show();

      printButton.prop('disabled', true);

      setTimeout(function() {
        $("#form-printable").print({
		      addGlobalStyles : true,
		      stylesheet : null,
		      rejectWindow : true,
		      noPrintSelector : ".no-print",
		      iframe : true,
		      append : null,
		      prepend : null,
		    });

        spinner.hide();

        printButton.prop('disabled', false);
      }, 500); 
    });
  });
</script>

<script>
	/* For resizing company name if it overflows the given max-height */
	$(document).ready(function() {
	  var fontSizeScreen = 25; 
	  var fontSizePrint = 17; 

	  adjustFontSize();

	  function adjustFontSize() {
	    var divHeight = $('#company-identity').height();
	    var textHeight = $('#company-name').height();
	    var currentFontSize = parseInt($('#company-name').css('font-size'));

	    // Check if the text exceeds the div height
	    if (textHeight > divHeight) {
	      while (textHeight > divHeight && currentFontSize > fontSizePrint) {
	        currentFontSize -= 0.5; // Reduce font size by 0.5 pixels at a time
	        $('#company-name').css('font-size', currentFontSize + 'px');
	        textHeight = $('#company-name').height();
	      }
	    } else if (currentFontSize < fontSizeScreen) {
	      while (textHeight <= divHeight && currentFontSize < fontSizeScreen) {
	        currentFontSize += 0.5; // Increase font size by 0.5 pixels at a time
	        $('#company-name').css('font-size', currentFontSize + 'px');
	        textHeight = $('#company-name').height();
	      }
	    } else if (textHeight <= divHeight && currentFontSize > fontSizeScreen) {
	      $('#company-name').css('font-size', fontSizeScreen + 'px');
	    }
	  }
	});
</script>
@endsection
