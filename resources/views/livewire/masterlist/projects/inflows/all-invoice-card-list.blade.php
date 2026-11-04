<div>
  <div class="col-lg-12 mb-3">
    <div class="card mb-3">
      <div class="card-header d-flex py-2">
        <h3 class="card-title">Billing and Payment Info (Sales and Service)</h3>
        <div class="dropdown ms-auto">
          <button id="create-dropdown" class="btn btn-sm-new-variation btn-outline-primary ms-auto dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
            <i class="ti ti-plus me-1 icon"></i>Create Invoice
          </button>
          <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" id="quick-create-dropdown" href="{{ route('portal.sales-invoices.create', ['customer_id' => encrypt($project->customer_id), 'project_id' => encrypt($project->id)]) }}" target="_blank">
              <i class="ti ti-comet me-2"></i>Sales Invoice
            </a>
            <a class="dropdown-item" id="full-create-dropdown" href="{{ route('portal.service-invoices.create', ['customer_id' => encrypt($project->customer_id), 'project_id' => encrypt($project->id)]) }}" target="_blank">
              <i class="ti ti-list-details me-2"></i>Service Billing
            </a>
          </div>
        </div>
        {{-- <a class="btn btn-sm-new-variation btn-outline-primary ms-auto" type="button" href="{{ route('portal.progress-billing-invoices.create', ['customer_id' => $project->customer_id, 'project_id' => $project->id]) }}">
          <i class="ti ti-plus fs-3 me-1"></i> Create Invoice
        </a> --}}
      </div>
      <div id="tag_container">
        <div class="table-responsive">
          <table id="tbl-billing-payment" class="table card-table text-nowrap table-bordered">
            <thead>
              <tr class="sub-tblheader">
                <th>INVID</th>
                <th>Category</th>
                <th>Invoice Date</th>
                <th>Invoice Due Date</th>
                <th>Invoice Status</th>
                <th class="text-end">Paid to Date</th>
                <th class="text-end">Outstanding Balance</th>
                <th class="text-center">Aging Days</th>
              </tr>
            </thead>
            <tbody id="entitybody">
              @forelse ($allInvoices as $inv)
                @php
                  $route = 'sales-invoices';
                  if($inv?->category == 'service'){
                    $route = 'service-invoices';
                  }
                @endphp
                <tr>
                  <td><a href="{{ route(userside().".$route.show",encrypt($inv->code)) }}">{{ $inv->code }}</a></td>
                  <td class="text-center">{{ ucfirst($inv->category) }}</td>
                  <td class="text-center">{{ date('M d, Y', strtotime($inv->inv_date)) }}</td>
                  <td class="text-center">{{ date('M d, Y', strtotime($inv->due_date)) }}</td>
                  <td>
                    @switch($inv->userFacingStatus()?->name)
                      @case('Sent to client')
                        <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Sent to client</span>
                        @break
                      @case('Partially collected')
                        <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Partially collected</span>
                        @break
                      @case('Fully collected')
                        <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">{{ $inv->tax_code_id? 'Tax Certificate Receivable': 'Fully collected'}}</span>
                        @break
                      @case('Tax certificate on-hand')
                        <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Tax certificate on-hand</span>
                        @break
                      @default
                        <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">Draft</span>
                    @endswitch
                  </td>
                  <td class="text-end">
                    @if ($inv->currentStatus()?->name == 'Draft')
                      <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                    @else
                      {{ format2dec($inv->ptd) }}
                    @endif
                  </td>
                  <td class="text-end">
                    @if ($inv->currentStatus()?->name == 'Draft')
                      <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                    @else
                      {{ format2dec($inv->balance) }}
                    @endif
                  </td>
                  <td class="text-center">
                    @if ($inv->currentStatus()?->name == 'Fully collected' || $inv->currentStatus()?->name == 'Tax certificate on-hand')
                      <span class="badge badge-link bg-green-lt text-capitalize fw-normal fs-6">Fully Paid</span>
                    @elseif($inv->currentStatus()?->name == 'Draft')
                      <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                    @else
                      {{ daysPastDue($inv->due_date, date('Y-m-d')) ?? 0 }}
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="10">
                    @include('portal.organization.master-lists.projects.empty-table')
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
          <div class="pt-2 m-1">
            {!! $allInvoices->render() !!}
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
