<?php $__env->startSection('title', 'Index Tagging'); ?>

<?php $__env->startSection('page-styles'); ?>
<style type="text/css">
	/*body {
		padding-top:50px;
		background-color:#34495e;
	}*/

	/*.hiddenRow {
	  padding: 0 !important;
	}*/

	/*tr.hide-table-padding td {
  padding: 0;
  }

  .expand-button {
    position: relative;
  }

  .accordion-toggle .expand-button:after
  {
    position: absolute;
    left:.75rem;
    top: 50%;
    transform: translate(0, -50%);
    content: '-';
  }
  .accordion-toggle.collapsed .expand-button:after
  {
    content: '+';
  }*/

.collapsible {
  background-color: #777;
  color: white;
  cursor: pointer;
  padding: 18px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 15px;
}

.active, .collapsible:hover {
  background-color: #555;
}

.content {
  padding: 0 18px;
  display: none;
  overflow: hidden;
  background-color: #f1f1f1;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
	<div class="container-fluid">
		<div class="row">

			<p>Collapsible Set:</p>
<button type="button" class="collapsible">Open Section 1</button>
<div class="content">
  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
</div>
<button type="button" class="collapsible">Open Section 2</button>
<div class="content">
  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
</div>
<button type="button" class="collapsible">Open Section 3</button>
<div class="content">
  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
</div>
			<div class="card px-0 mb-3">
			  <div class="table-responsive">
			    <table class="table card-table table-vcenter text-nowrap datatable">
			      <thead>
			        <tr>
			        	<th class="dtheader"></th>
			          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
			          <th class="dtheader">ID</th>
			          <th class="dtheader">Invoice Date</th>
			          <th class="dtheader">Project/Client</th>
			          <th class="dtheader">Payee</th>
			          <th class="dtheader">Total</th>
			          <th class="dtheader text-center">Tags</th>
			        </tr>
			      </thead>
			      <tbody id="entitybody">
			        <tr >
			        	<td class="w-1">
      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
      					</td>
			          <td>
			          	<input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
			          </td>
			          <td class="text-primary"><a href="">230117000001</a></td>
			          <td>Jul 03, 2022</td>
			          <td>Supplier 1</td>
			          <td>Scarlet Snow Reyes</td>
			          <td class="text-end pe-2">&#8369;270.00</td>
			          <td class="text-center">
			          </td>
			        </tr>
			      </tbody>
			      <tbody>
			      	<tr class="accordion-body">
				      	<tr>
				      		<td colspan="6">
					      		<table class="w-100">
					      			<thead>
						        		<th></th>
						        		<th></th>
						        		<th>Item</th>
					        			<th>Description</th>
					        			<th>Quantity</th>
					        			<th>Unit Cost</th>
					        			
					      			</thead>
					      			<tbody>
					      				<tr>
							        		<td></td>
							        		<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value=""></td>
							        		<td>Line Item 0</td>
					        				<td>This is just a description</td>
					        				<td>1</td>
					        				<td>110.00</td>
								        </tr>
					      			</tbody>
					      		</table>
					      	</td>
				        	<td class="text-end pe-2">&#8369;110.00</td>
				        	<td class="text-center"><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Cash</span></td>
				        </tr>
				      </tr>

			      </tbody>
			    </table>
			  </div>
			</div>

			<div class="card px-0 mb-3">
			  <div class="table-responsive">
			    <table class="table card-table table-vcenter text-nowrap datatable">
			      <thead>
			        <tr>
			        	<th class="dtheader"></th>
			          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
			          <th class="dtheader">ID</th>
			          <th class="dtheader">Invoice Date</th>
			          <th class="dtheader">Project/Client</th>
			          <th class="dtheader">Payee</th>
			          <th class="dtheader">Total</th>
			          <th class="dtheader text-center">Tags</th>
			        </tr>
			      </thead>
			      <tbody id="entitybody">
			        <tr data-bs-toggle="collapse" data-bs-target="#SO1" class="accordion-item">
			        	<td class="w-1">
      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
			          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
			          </td>
			          <td class="text-primary"><a href="">230117000001</a></td>
			          <td>Jul 03, 2022</td>
			          <td>Supplier 1</td>
			          <td>Scarlet Snow Reyes</td>
			          <td class="text-end pe-2">&#8369;270.00</td>
			          <td class="text-center">
			           
			          </td>
			        </tr>
			      </tbody>
			      <tbody class="accordion-collapse collapse show" id="SO1">
		        	<tr class="accordion-body">
				      	<tr colspan="4">
			        		<th></th>
			        		<th></th>
			        		<th>Item</th>
		        			<th>Description</th>
		        			<th>Quantity</th>
		        			<th>Unit Cost</th>
				        	<th></th>
				        	<th></th>
				        </tr>
				        <tr>
			        		<td></td>
			        		<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value=""></td>
			        		<td>Line Item 0</td>
	        				<td>This is just a description</td>
	        				<td>1</td>
	        				<td>110.00</td>
				        	<td class="text-end pe-2">&#8369;110.00</td>
				        	<td class="text-center"><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Cash</span></td>
				        </tr>
				        <tr>
			        		<td></td>
			        		<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value=""></td>
			        		<td>Line Item 2</td>
	        				<td>This is just a another description</td>
	        				<td>2</td>
	        				<td>50.00</td>
				        	<td class="text-end pe-2">&#8369;100.00</td>
				        	<td class="text-center"><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Cash</span></td>
				        </tr>
				        <tr>
			        		<td></td>
			        		<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value=""></td>
			        		<td>Line Item 1</td>
	        				<td>This is just a sample description</td>
	        				<td>3</td>
	        				<td>20.00</td>
				        	<td class="text-end pe-2">&#8369;60.00</td>
				        	<td class="text-center"><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Online Sales</span></td>
				        </tr>
				      </tr>
			      </tbody>

			      <tbody id="entitybody">
			        <tr data-bs-toggle="collapse" data-bs-target="#SO2" class="accordion-item">
			        	<td class="w-1">
      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
			          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
			          </td>
			          <td class="text-primary"><a href="">230117000001</a></td>
			          <td>Jul 03, 2022</td>
			          <td colspan="2">Scarlet Snow Reyes</td>
			          <td class="text-end pe-2">&#8369;270.00</td>
			          <td class="text-center">
			            
			          </td>
			        </tr>
			      </tbody>
			      <tbody class="accordion-collapse collapse show" id="SO2">
			        	<tr class="accordion-body">
					      	<tr>
				        		<th></th>
				        		<th></th>
				        		<th>Item</th>
			        			<th>Desc</th>
			        			<th>Quantity</th>
			        			<th>Unit Cost</th>
					        	<th></th>
					        	<th></th>
					        </tr>
					        <tr>
				        		<td></td>
				        		<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value=""></td>
				        		<td>Line Item 1</td>
		        				<td>This is just a sample description</td>
		        				<td>2</td>
		        				<td>50.00</td>
					        	<td class="text-end pe-2">100.00</td>
					        	<td class="text-center">
			            <a href="#" data-bs-toggle="modal" data-bs-target="#remove-tag">
      							<span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Gift Card</span>
						      </a></td>
					        </tr>
					      </tr>
			      </tbody>
			    </table>
		    </div>
			</div>

      <div class="card px-0 mb-3">
			  <div class="table-responsive">
			    <table class="table card-table table-vcenter text-nowrap datatable">
			      <thead>
			        <tr>
			        	<th class="dtheader"></th>
			          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
			          <th class="dtheader">ID</th>
			          <th class="dtheader">Invoice Date</th>
			          <th class="dtheader">Project/Client</th>
			          <th class="dtheader">Payee</th>
			          <th class="dtheader pe-2" style="width:5rem">Total</th>
			          <th class="dtheader text-center" style="width:8rem">Tags</th>
			        </tr>
			      </thead>
			      <tbody id="entitybody">
			        <tr data-bs-toggle="collapse" data-bs-target="#demo1" class="accordion-item">
			        	<td class="w-1">
      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
    						</td>
			          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
			          </td>
			          <td class="text-primary"><a href="">230117000001</a></td>
			          <td>Jul 03, 2022</td>
			          <td>Supplier 1</td>
			          <td>Scarlet Snow Reyes</td>
			          <td class="text-end pe-3">&#8369;270.00</td>
			          <td class="text-center">
			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sample</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Tag</span>
			          </td>
			        </tr>
			        <tr>
			        	<td colspan="12" class="hiddenRow">
			        	<div class="accordion-collapse collapse show" id="demo1">
				        	<table class="table accordion-body">
				        		<thead>
				        			<tr>
					        			<th>Item</th>
					        			<th>Desc</th>
					        			<th>Quantity</th>
					        			<th>Unit Cost</th>
				        				<th style="width:5rem">Amount</th>
				        				<th style="width:8rem"></th>
				        			</tr>
				        		</thead>
				        		<tbody>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>2</td>
				        				<td>50.00</td>
				        				<td>100.00</td>
				        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
				        			</tr>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>1</td>
				        				<td>110.00</td>
				        				<td>110.00</td>
				        				<td></td>
				        			</tr>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>3</td>
				        				<td>20.00</td>
				        				<td>60.00</td>
				        				<td></td>
				        			</tr>
				        		</tbody>
				        	</table>
				        </div></td>
			        </tr>
			        
			      </tbody>
			    </table>
		    </div>
		   
			</div>

			<table class="table">
			  <thead>
			    <tr>
			      <th>Invoice ID</th>
			      <th>Date</th>
			      <th>Payee</th>
			      <th>Description</th>
			      <th>Total Amount</th>
			    </tr>
			  </thead>
			  <tbody>
			    <tr class="collapsible">
			      <td>001</td>
			      <td>2022-01-01</td>
			      <td>John Doe</td>
			      <td>Website Development</td>
			      <td>$1,000.00</td>
			    </tr>
			    <tr class="content">
			      <td colspan="5">
			        <table>
			          <thead>
			            <tr>
			              <th>Item</th>
			              <th>Description</th>
			              <th>Amount</th>
			            </tr>
			          </thead>
			          <tbody>
			            <tr>
			              <td>Design</td>
			              <td>Design and layout of website</td>
			              <td>$500.00</td>
			            </tr>
			            <tr>
			              <td>Development</td>
			              <td>Building and coding of website</td>
			              <td>$500.00</td>
			            </tr>
			          </tbody>
			        </table>
			      </td>
			    </tr>
			    <tr class="collapsible">
			      <td>002</td>
			      <td>2022-02-15</td>
			      <td>Jane Smith</td>
			      <td>Marketing Campaign</td>
			      <td>$2,500.00</td>
			    </tr>
			    <tr class="content">
			      <td colspan="5">
			        <table>
			          <thead>
			            <tr>
			              <th>Item</th>
			              <th>Description</th>
			              <th>Amount</th>
			            </tr>
			          </thead>
			          <tbody>
			            <tr>
			              <td>Advertisement</td>
			              <td>Ad space in local newspaper</td>
			              <td>$1,000.00</td>
			            </tr>
			            <tr>
			              <td>Email Campaign</td>
			              <td>Email marketing campaign to potential customers</td>
			              <td>$1,200.00</td>
			            </tr>
			            <tr>
			              <td>Social Media</td>
			              <td>Creation and management of social media pages</td>
			              <td>$300.00</td>
			            </tr>
			          </tbody>
			        </table>
			      </td>
			    </tr>
			  </tbody>
			</table>

			<!--div class="card px-0 mb-3">
			  <div class="table-responsive">
			    <table class="table card-table table-vcenter text-nowrap datatable">
			      <thead>
			        <tr>
			        	<th class="dtheader" colspan="1">
				        	<th class="dtheader"></th>
				          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
				          <th class="dtheader">SOID</th>
				          <th class="dtheader">Date</th>
				          <th class="dtheader" colspan="2">Customer</th>
				        </th>
			          <th class="dtheader">Amount</th>
			          <th class="dtheader text-center">Tags</th>

			         
			          

			          
			          
			         

			          
			        </tr>
			      </thead>
			      <tbody id="entitybody">
			        <tr data-bs-toggle="collapse" data-bs-target="#demo1" class="accordion-item">
			        	<td colspan="1">
				        	<td class="w-1">
	      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
				          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
				          </td>
				          <td class="text-primary"><a href="">230117000001</a></td>
				          <td>Jul 03, 2022</td>
				          <td colspan="2">Scarlet Snow Reyes</td>
			        	</td>
			          <td class="text-end pe-2">&#8369;270.00</td>
			          <td class="text-center">
			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sample</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Tag</span>
			          </td>
			        </tr>
			      </tbody>
			      <tbody>
			        <tr>
			        	<td colspan="1">
			        		<th></th>
			        		<th></th>
			        		<th>Item</th>
		        			<th>Desc</th>
		        			<th><th>Quantity</th>
		        			<th>Unit Cost</th></th>
			        	</td>
			        	<th></th>
			        	<th></th>
			        </tr>
			        <tr>
			        	<td>
			        		<td></td>
			        		<td></td>
			        		<td>Line Item 1</td>
	        				<td>This is just a sample description</td>
	        				<td><td>2</td>
	        				<td>50.00</td></td>
			        	</td>
			        	<td>100.00</td>
			        	<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
			        </tr>
			      </tbody>


			        	
			        
			    </table>
		    </div>
		   
			</div-->

			<div class="card px-0 mb-3">
			  <div class="table-responsive">
			    <table class="table card-table table-vcenter text-nowrap datatable">
			      <thead>
			        <tr>
			        	<th class="dtheader"></th>
			          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
			          <th class="dtheader">SOID</th>
			          <th class="dtheader">Date</th>
			         
			          <th class="dtheader">Customer</th>
			          <th class="dtheader">Amount</th>
			          <th class="dtheader text-center">Tags</th>
			          

			          
			          
			         

			          
			        </tr>
			      </thead>
			      <tbody id="entitybody">
			        <tr data-bs-toggle="collapse" data-bs-target="#demo1" class="accordion-item">
			        	<td class="w-1">
      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
    						</td>
			          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
			          </td>
			          <td class="text-primary"><a href="">230117000001</a></td>
			          <td>Jul 03, 2022</td>
			          <td>Scarlet Snow Reyes</td>
			          <td class="text-end pe-2">&#8369;270.00</td>
			          <td class="text-center">
			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sample</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Tag</span>
			          </td>
			        </tr>
			        <tr>
			        	<td colspan="12" class="hiddenRow">
			        	<div class="accordion-collapse collapse show" id="demo1">
				        	<table class="table accordion-body">
				        		<thead>
				        			<tr>
					        			<th>Item</th>
					        			<th>Desc</th>
					        			<th>Quantity</th>
					        			<th>Unit Cost</th>
				        				<th>Amount</th>
				        				<th></th>
				        			</tr>
				        		</thead>
				        		<tbody>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>2</td>
				        				<td>50.00</td>
				        				<td>100.00</td>
				        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
				        			</tr>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>1</td>
				        				<td>110.00</td>
				        				<td>110.00</td>
				        				<td></td>
				        			</tr>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>3</td>
				        				<td>20.00</td>
				        				<td>60.00</td>
				        				<td></td>
				        			</tr>
				        		</tbody>
				        	</table>
				        </div></td>
			        </tr>
			        
			      </tbody>
			    </table>
		    </div>
		   
			</div>

			<div class="card card-table">
				<table class="table borderless table-condensed">
					<tr class="text-danger">
						<td colspan='3'>1 laptop was not added because there were no unique identifiers (hostname, asset tag or serial).</td>
					</tr>
					<tr class="text-danger">
						<td colspan='3'>6 laptops were not added because of duplicated input: </td>
					</tr>
				</table>

  			<table class="table table-bordered table-condensed no-bottom-pad" style="width:100%;">
					<thead class="bg-danger">
  					<tr>
  						<th>Hostname</th>
  						<th>Asset Tag</th>
  						<th>Serial</th>
  					</tr>
  				</thead>
					<tbody>
			      <tr>
				      <td>TCN-L-W7P-467</td>
				      <td>467</td>
				      <td></td>
				    </tr>
			      <tr>
				      <td>TCN-L-W7P-467</td>
				      <td>468</td>
				      <td></td>
				    </tr>
				      <tr>
				      <td>TCN-L-W7P-480</td>
				      <td>480</td>
				      <td>46778978</td>
				    </tr>
				      <tr>
				      <td>TCN-L-W7P-480</td>
				      <td>480</td>
				      <td>46778978</td>
				    </tr>
				      <tr>
				      <td>TCN-L-W7P-469</td>
				      <td>468</td>
				      <td></td>
				    </tr>
				      <tr>
				      <td>TCN-L-W7P-</td>
				      <td></td>
				      <td>46778978</td>
				    </tr>
					</tbody>
					<tbody>
					  <tr class="text-danger">
					  	<td colspan='3'>1 laptop was not added because it is  already in the database: </td>
					  </tr>

				    <tr><th>Hostname</th><th>Asset Tag</th><th>Serial</th></tr>
				      <tr>
				      <td>TCN-L-W7P-466</td>
				      <td>466</td>
				      <td>46857421LKJ</td>
				    </tr>
					</tbody>
					<tbody>
					  <tr class="text-success"><td colspan='3'>1 laptop was added to the database: </td></tr>
						<tr>
						  <th>Hostname</th><th>Asset Tag</th><th>Serial</th></tr>
						    <tr>
						    <td>TCN-L-W7P-470</td>
						    <td>470</td>
						    <td></td>
						  </tr>
					</tbody>
				</table>

			</div>
			<div class="col-md-12">
		  	<div class="panel panel-default">
					<div class="panel-heading">
						Employee
					</div>
		      <div class="panel-body">
						<table class="table table-condensed table-striped">
					    <thead>
				        <tr>
									<th></th>
				          <th>Fist Name</th>
				          <th>Last Name</th>
				          <th>City</th>
				          <th>State</th>
				          <th>Status</th>
				        </tr>
					    </thead>

					    <tbody>
				        <tr data-bs-toggle="collapse" data-bs-target="#demo1" class="accordion-item">
				          <td><button class="btn btn-default btn-xs"><i class="ti ti-eye"></i></button></td>
			            <td>Carlos</td>
			            <td>Mathias</td>
			            <td>Leme</td>
			            <td>SP</td>
			          	<td>new</td>
				        </tr>
					        <tr>
				            <td colspan="12" class="hiddenRow">
											<div class="accordion-collapse collapse show" id="demo1">
				              <table class="table table-striped accordion-body">
	                      <thead>
	                        <tr class="info">
														<th>Job</th>
														<th>Company</th>
														<th>Salary</th>
														<th>Date On</th>
														<th>Date off</th>
														<th>Action</th>
													</tr>
												</thead>

												<tbody>

				                        <tr data-bs-toggle="collapse" data-bs-target="#demo10"  class="accordion-item">
																	<td> <a href="#">Enginner Software</a></td>
																	<td>Google</td>
																	<td>U$8.00000 </td>
																	<td> 2016/09/27</td>
																	<td> 2017/09/27</td>
																	<td>
																		<a href="#" class="btn btn-default btn-sm">
				                 								 <i class="ti ti-settings"></i>
																			</a>
																	</td>
																</tr>

																 <tr>
				            <td colspan="12" class="hiddenRow">
											<div  class="accordion-collapse collapse show" id="demo10">
					              <table class="table table-striped accordion-body">
		                      <thead>
		                        <tr>
															<td><a href="#"> XPTO 1</a></td>
															<td>XPTO 2</td>
															<td>Obs</td>
														</tr>
		                        <tr>
															<th>item 1</th>
															<th>item 2</th>
															<th>item 3 </th>
															<th>item 4</th>
															<th>item 5</th>
															<th>Actions</th>
														</tr>
		                      </thead>
		                      <tbody>
		                        <tr>
															<td>item 1</td>
															<td>item 2</td>
															<td>item 3</td>
															<td>item 4</td>
															<td>item 5</td>
															<td>
																	<a href="#" class="btn btn-default btn-sm">
		                  							<i class="ti ti-settings"></i>
																	</a>
															</td>
														</tr>
		                      </tbody>
					              </table>
					            </div>
					          </td>
					        </tr>

                  <tr>
										<td>Scrum Master</td>
										<td>Google</td>
										<td>U$8.00000 </td>
										<td> 2016/09/27</td>
										<td> 2017/09/27</td>
										<td>
											<a href="#" class="btn btn-default btn-sm">
           							<i class="ti ti-settings"></i>
											</a>
										</td>
									</tr>

                  <tr>
										<td>Back-end</td>
										<td>Google</td>
										<td>U$8.00000 </td>
										<td> 2016/09/27</td>
										<td> 2017/09/27</td>
										<td>
											<a href="#" class="btn btn-default btn-sm">
           							<i class="ti ti-settings"></i>
											</a>
										</td>
									</tr>
                  <tr>
										<td>Front-end</td>
										<td>Google</td>
										<td>U$8.00000 </td>
										<td> 2016/09/27</td>
										<td> 2017/09/27</td>
										<td>
											<a href="#" class="btn btn-default btn-sm">
           							<i class="ti ti-settings"></i>
											</a>
										</td>
									</tr>
								</tbody>
           		</table>
	          </div>
					</td>
				</tr>
				        <tr data-toggle="collapse" data-target="#demo2" class="accordion-toggle">
				          <td><button class="btn btn-default btn-xs"><i class="ti ti-eye"></i></span></button></td>
				          <td>Silvio</td>
				          <td>Santos</td>
				          <td>São Paulo</td>
				          <td>SP</td>
				          <td>new</td>
				        </tr>
				        <tr>
				          <td colspan="6" class="hiddenRow"><div id="demo2" class="accordian-body collapse">Demo2</div></td>
				        </tr>
				        <tr data-toggle="collapse" data-target="#demo3" class="accordion-toggle">
			            <td><button class="btn btn-default btn-xs"><i class="ti ti-eye"></i></button></td>
			            <td>John</td>
			            <td>Doe</td>
			            <td>Dracena</td>
			            <td>SP</td>
				          <td> New</td>
				        </tr>
				        <tr>
				          <td colspan="6" class="hiddenRow"><div id="demo3" class="accordian-body collapse">Demo3 sadasdasdasdasdas</div></td>
				        </tr>
					    </tbody>
						</table>
		      </div>
		    </div>
		  </div>
		  
		  

			



      <div class="card px-0 mb-3">
			  <div class="table-responsive">
			    <table id="tbl-mainHeader" class="table card-table table-vcenter text-nowrap datatable">
			      <thead>
			        <tr>
			        	<th class="dtheader"></th>
			          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
			          <th class="dtheader">ID</th>
			          <th class="dtheader">Invoice Date</th>
			          <th class="dtheader">Project/Client</th>
			          <th class="dtheader">Payee</th>
			          <th class="dtheader pe-2" style="width:5rem">Total</th>
			          <th class="dtheader text-center" style="width:8rem">Tags</th>
			        </tr>
			      </thead>
			      <tbody id="invoice-1">
				        <tr data-bs-toggle="collapse" data-bs-target="#demo1" class="accordion-item">
				        	<td class="w-1">
	      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
	    						</td>
				          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
				          </td>
				          <td class="text-primary"><a href="">230117000001</a></td>
				          <td>Jul 03, 2022</td>
				          <td>Supplier 1</td>
				          <td>Scarlet Snow Reyes</td>
				          <td class="text-end pe-3">&#8369; 200,000,000,000,000,000,000,000.00</td>
				          <td class="text-center">
				            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span>

				            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sample</span>

				            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Tag</span>
				          </td>
				        </tr>
				        <tr>
				        	<td colspan="12" class="hiddenRow">
					        	<div class="accordion-collapse collapse show" id="demo1">
						        	<table id="tbl-subdetails" class="table accordion-body">
						        		<thead>
						        			<tr>
						        				<th></th>
							        			<th>Item</th>
							        			<th>Desc</th>
							        			<th>Quantity</th>
							        			<th>Unit Cost</th>
						        				<th>Amount</th>
						        				<th></th>
						        			</tr>
						        		</thead>
						        		<tbody class="subdetails">
						        			<tr>
					          				<td class="checkbox-row" style="width:10px">
					          					<input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
					          				</td>
						        				<td>Line Item 1</td>
						        				<td>This is just a sample description</td>
						        				<td>2</td>
						        				<td>50.00</td>
						        				<td>100.00</td>
						        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
						        			</tr>
						        			<tr>
					          				<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
					          				</td>
						        				<td>Line Item 1</td>
						        				<td>This is just a sample description</td>
						        				<td>1</td>
						        				<td>110.00</td>
						        				<td>110.00</td>
						        				<td></td>
						        			</tr>
						        			<tr>
									          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
									          </td>
						        				<td>Line Item 1</td>
						        				<td>This is just a sample description</td>
						        				<td>3</td>
						        				<td>20.00</td>
						        				<td>60.00</td>
						        				<td></td>
						        			</tr>
						        		</tbody>
						        	</table>
						        </div>
						      </td>
				        </tr>
				    
			        <tr data-bs-toggle="collapse" data-bs-target="#demo2" class="accordion-item">
			        	<td class="w-1">
      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
    						</td>
			          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
			          </td>
			          <td class="text-primary"><a href="">230117000001</a></td>
			          <td>Jul 03, 2022</td>
			          <td>Supplier 1</td>
			          <td>Scarlet Snow Reyes</td>
			          <td class="text-end pe-3">&#8369;270.00</td>
			          <td class="text-center">
			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sample</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Tag</span>
			          </td>
			        </tr>
			        <tr>
			        	<td colspan="12" class="hiddenRow">
			        	<div class="accordion-collapse collapse" id="demo2">
				        	<table class="table accordion-body">
				        		<thead>
				        			<tr>
				        				<th></th>
					        			<th>Item</th>
					        			<th>Desc</th>
					        			<th>Quantity</th>
					        			<th>Unit Cost</th>
				        				<th style="width:5rem">Amount</th>
				        				<th style="width:8rem"></th>
				        			</tr>
				        		</thead>
				        		<tbody>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>2</td>
				        				<td>50.00</td>
				        				<td>100.00</td>
				        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
				        			</tr>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>1</td>
				        				<td>110.00</td>
				        				<td>110.00</td>
				        				<td></td>
				        			</tr>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>3</td>
				        				<td>20.00</td>
				        				<td>60.00</td>
				        				<td></td>
				        			</tr>
				        		</tbody>
				        	</table>
				        </div></td>
			        </tr>
			        
			      </tbody>
			    </table>
		    </div>
		   
			</div>
		</div>
	</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script>
	var coll = document.getElementsByClassName("collapsible");
	var i;

	for (i = 0; i < coll.length; i++) {
	  coll[i].addEventListener("click", function() {
	    this.classList.toggle("active");
	    var content = this.nextElementSibling;
	    if (content.style.display === "block") {
	      content.style.display = "none";
	    } else {
	      content.style.display = "block";
	    }
	  });
	}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/categories-tagging/tag-playground.blade.php ENDPATH**/ ?>