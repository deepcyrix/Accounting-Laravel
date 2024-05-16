<?php $__env->startSection('title', 'Invoices Tagging'); ?>

<?php $__env->startSection('page-styles'); ?>
<style type="text/css">
	#tbl-tagmode thead.main-header th {
    background: #fff;
    color: var(--tblr-primary);
  }
  .theme-dark #tbl-tagmode thead.main-header th {
    background: #1e293b !important;
    color: #a6b4ce !important;
  }
  /*.collapsible-row {
	  display: none;
  }
	.collapsible-row.active {
  	display: table-row !important;
	}*/

	a.toggle-button i.icon {
	  transition: transform 0.3s ease;
	}

	a.toggle-button.collapsed i.icon {
	  transform: rotate(-180deg);
	}
	.parent-row,
	.collapsible-row {
	  position: relative;
	}

/*.parent-row::before,
.collapsible-row::before {
  content: "";
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 4px;
  background-color: transparent;
}*/

/*.parent-row.active::before,
.collapsible-row.active::before {
  background-color: var(--tblr-primary);
}

.parent-row:nth-child(even)::before,
.collapsible-row:nth-child(even)::before {
  background-color: transparent;
}*/
	.parent-row {
	  border-left: 3px solid transparent;
	}
	/*.parent-row.active:nth-child(odd) {
	  display: table-row !important;
	  border-left-color: var(--tblr-primary);
	}
	.parent-row.active:nth-child(even) {
	  display: table-row !important;
	  border-left-color: var(--tblr-primary);
	}*/
	.parent-row.active:nth-child(4n+1),
	.collapsible-row.active:nth-child(4n+2) {
	  border-left-color: var(--tblr-primary);
	}
	.collapsible-row {
	  display: none;
	  border-left: 3px solid transparent;
	}
	.collapsible-row.active {
		display: table-row !important;
	}
	.parent-row.active:nth-child(4n+3),
	.collapsible-row.active:nth-child(4n+4) {
		border-left-color: #4399e1;
	}
	 /*.collapsible-row.active:nth-child(even) {
	  display: table-row !important;
	  border-left-color: var(--tblr-primary);
	}*/

	/*a.toggle-button i.icon {
	  transition: transform 0.3s ease;
	}

	a.toggle-button.collapsed i.icon {
	  transform: rotate(-180deg);
	}*/
  #tbl-tagmode tbody tr td:first-of-type {
  	padding-left: 0.8rem;
  	padding-right: 0.2rem;
  }
  .collapsible-row > td {
  	padding: 0;
  }
  .collapsible-row .table thead th {
  	background-color: #eef4f8 !important;
  }
  .row-content {
  	padding: 0.6rem 0.4rem 0.6rem 1.82rem;
  }
  #tbl-tagmode thead tr > th:nth-last-of-type(2),
	#tbl-tagmode tbody tr > td:nth-last-of-type(2),
	#tbl-subdetails thead tr > th:nth-last-of-type(2),
	#tbl-subdetails tbody tr > td:nth-last-of-type(2) {
		width: 280px !important;
	}
	#tbl-tagmode thead tr > th:last-of-type,
	#tbl-tagmode tbody tr > td:last-of-type,
	#tbl-subdetails thead tr > th:last-of-type,
	#tbl-subdetails tbody tr > td:last-of-type {
		width: 300px !important;
	}
	#tbl-tagmode thead tr th:nth-last-of-type(2),
	#tbl-tagmode thead tr th:last-of-type,
	#tbl-subdetails thead tr th:nth-last-of-type(2),
	#tbl-subdetails tbody tr > td:last-of-type {
		text-align: center;
	}
	#tbl-tagmode thead.main-header tr > th:nth-last-of-type(2),
	#tbl-tagmode tbody tr.parent-row > td:nth-last-of-type(2) {
		padding-right: 1.15rem;
	}
	#tbl-tagmode thead.main-header tr > th:last-of-type,
	#tbl-tagmode tbody tr.parent-row > td:last-of-type {
		padding-right: 2.595rem;
	}
	#tbl-subdetails thead tr th:nth-last-of-type(3) {
		text-align: center;
	}
	#tbl-subdetails thead tr th:nth-last-of-type(4) {
		text-align: center;
	}
	tr.parent-row td.total-amount {
		text-align: right;
	}
	tr.collapsible-row td.item-amount {
		text-align: right;
	}
	tr.collapsible-row td.unit-cost {
		text-align: right;
	}
	tr.collapsible-row td.quantity {
		text-align: center;
	}
	a.toggle-button {
		text-decoration: none;
	}
	a.toggle-button > i {
		font-size: 1.115rem;
	}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
	<div class="container-fluid">
		<div class="row row-cards">
      <div class="col-12">
        <div class="card">
          <div class="table-responsive">
            <table id="tbl-tagmode" class="table table-vcenter card-table">
              <thead class="main-header">
                <tr>
                	<th></th>
                	<th class="w-1"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
				          <th>ID</th>
				          <th>Status</th>
				          <th>Invoice Date</th>
				          <th>Project/Client</th>
				          <th>Payee</th>
				          <th>Total</th>
				          <th>Tags</th>
                </tr>
              </thead>
              <tbody>
              	<div id="invoice-id1">
					        <tr class="parent-row">
					        	<td style="width:1rem">
			    						<a href="#" class="toggle-button"><i class="ti ti-chevron-up icon"></i></a>
			  						</td>
					          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
					          </td>
					          <td class="text-primary"><a href="">230117000001</a></td>
					          <td>
					          	<span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sent</span>
					          </td>
					          <td>Jul 03, 2022</td>
					          <td>Supplier 1</td>
					          <td>Scarlet Snow Reyes</td>
					          <td class="total-amount">&#8369; 270.00</td>
					          <td class="text-center">
					            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span>
					          </td>
					        </tr>
					        <tr class="collapsible-row">
					        	<td colspan="12">
						        	<div class="row-content">
						        		<div class="card">
			          					<div class="table-responsive">
									        	<table id="tbl-subdetails" class="table table-vcenter card-table">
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
									        				<td class="quantity">2</td>
									        				<td class="unit-cost">50.00</td>
									        				<td class="item-amount">100.00</td>
									        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
									        			</tr>
									        			<tr>
								          				<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
								          				</td>
									        				<td>Line Item 1</td>
									        				<td>This is just a sample description</td>
									        				<td class="quantity">1</td>
									        				<td class="unit-cost">110.00</td>
									        				<td class="item-amount">110.00</td>
									        				<td></td>
									        			</tr>
									        			<tr>
												          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
												          </td>
									        				<td>Line Item 1</td>
									        				<td>This is just a sample description</td>
									        				<td class="quantity">3</td>
									        				<td class="unit-cost">20.00</td>
									        				<td class="item-amount">60.00</td>
									        				<td></td>
									        			</tr>
									        		</tbody>
									        	</table>
									        </div>
									      </div>
									    </div>
							      </td>
					        </tr>
					      </div>
              	<div id="invoice-id2">
					        <tr class="parent-row">
					        	<td style="width:1rem">
			    						<a href="#" class="toggle-button"><i class="ti ti-chevron-up icon"></i></a>
			  						</td>
					          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
					          </td>
					          <td class="text-primary"><a href="">230117000001</a></td>
					          <td>
					          	<span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sent</span>
					          </td>
					          <td>Jul 03, 2022</td>
					          <td>Supplier 1</td>
					          <td>Scarlet Snow Reyes</td>
					          <td class="total-amount">&#8369; 270.00</td>
					          <td class="text-center">
					            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span>
					          </td>
					        </tr>
					        <tr class="collapsible-row">
					        	<td colspan="12">
						        	<div class="row-content">
						        		<div class="card">
			          					<div class="table-responsive">
									        	<table id="tbl-subdetails" class="table table-vcenter card-table">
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
									        				<td class="quantity">2</td>
									        				<td class="unit-cost">50.00</td>
									        				<td class="item-amount">100.00</td>
									        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
									        			</tr>
									        			<tr>
								          				<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
								          				</td>
									        				<td>Line Item 1</td>
									        				<td>This is just a sample description</td>
									        				<td class="quantity">1</td>
									        				<td class="unit-cost">110.00</td>
									        				<td class="item-amount">110.00</td>
									        				<td></td>
									        			</tr>
									        			<tr>
												          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
												          </td>
									        				<td>Line Item 1</td>
									        				<td>This is just a sample description</td>
									        				<td class="quantity">3</td>
									        				<td class="unit-cost">20.00</td>
									        				<td class="item-amount">60.00</td>
									        				<td></td>
									        			</tr>
									        		</tbody>
									        	</table>
									        </div>
									      </div>
									    </div>
							      </td>
					        </tr>
					      </div>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
	</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
	<script type="text/javascript">

		$('.toggle-button').click(function() {
			const parentRow = $(this).closest('tr.parent-row');
			const collapsibleRow = parentRow.next('tr.collapsible-row');

			//collapsibleRow.toggle();
			collapsibleRow.toggleClass('active')
			parentRow.toggleClass('active');

			$(this).toggleClass('collapsed');
			const icon = $(this).find('i');
		  if ($(this).hasClass('collapsed')) {
		    icon.removeClass('ti-chevron-up').addClass('ti-chevron-down');
		  } else {
		    icon.removeClass('ti-chevron-down').addClass('ti-chevron-up');
		  }

			// code for development testing
			// parentRow.css('background-color', 'yellow');
			// collapsibleRow.css('background-color', 'green');
		});

		// $('.toggle-button').click(function() {
		//   const parentRow = $(this).closest('.parent-row');
		//   const collapsibleRow = parentRow.next('.collapsible-row');
		//   collapsibleRow.toggleClass('active');
		//   parentRow.toggleClass('active');
		//   $(this).toggleClass('collapsed');
		//   const icon = $(this).find('i');
		//   if ($(this).hasClass('collapsed')) {
		//     icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
		//   } else {
		//     icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
		//   }
		// });

		// $('.toggle-button').click(function() {
		// 	$('.collapsible-row').toggle();
		// });


	</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/categories-tagging/category-tagging.blade.php ENDPATH**/ ?>