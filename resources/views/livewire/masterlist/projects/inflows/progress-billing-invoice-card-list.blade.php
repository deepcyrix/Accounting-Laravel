<div>
  <div class="col-lg-12 mb-3">
    <div class="card mb-3">
      <div class="card-header d-flex py-2">
        <h3 class="card-title">Billing and Payment Info (Progress Billing)</h3>
        <a class="btn btn-sm-new-variation btn-outline-primary text-decoration-none ms-auto" type="button" href="{{ route('portal.progress-billing-invoices.create', ['customer_id' => encrypt($project->customer_id), 'project_id' => encrypt($project->id)]) }}">
          <i class="ti ti-plus fs-3 me-1"></i> Create Invoice
        </a>
      </div>

      <div class="table-responsive">
        <table id="tbl-billing-payment" class="table card-table text-nowrap table-bordered">
          <thead>
            <tr>
              <th rowspan="2" class="dtheader w-1"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
              <th rowspan="2" class="dtheader text-end align-middle" >Contract Term %</th>
              <th rowspan="2" class="dtheader text-end align-middle">Amount</th>
              <th colspan="3" class="dtheader text-center">Billing</th>
              <th colspan="4" class="dtheader text-center">Payment</th>
            </tr>
            <tr class="sub-tblheader">
              <th>INVID</th>
              <th>Invoice Date</th>
              <th>Invoice Due Date</th>
              <th>Invoice Status</th>
              <th class="text-end">Paid to Date</th>
              <th class="text-end">Outstanding Balance</th>
              <th class="text-center">Aging Days</th>
            </tr>
          </thead>
          <tbody id="entitybody">
            @php
              $totalPercent = 0;
              $totalAmount = 0;
              $totalPtd = 0;
              $totalOb = 0;
            @endphp
            @forelse ($termDrafts->where('status','!=','Draft') as $term)
              @php
                $totalPercent += $term['term']->percentage;
                $totalAmount += $term['term']->amount;
                $totalPtd += $term['invoice']?->ptd;
                $totalOb += $term['invoice']?->balance;
              @endphp
              <tr>
                <td></td>
                <td class="text-end">
                  <div>
                    {{$term['term']->term}} : {{$term['term']->percentage}}%
                  </div>
                  {{-- <span class="text-primary truncate-toggle">read more</span> --}}
                </td>
                <td class="text-end">{{ format2Dec($term['term']->amount) }}</td>
                <td><a href="{{ route(userside().'.progress-billing-invoices.show',encrypt($term['invoice']?->code)) }}" target="_blank">{{ $term['invoice']?->code }}</a></td>
                <td class="text-center">{{ date('M d, Y', strtotime($term['invoice']?->inv_date)) }}</td>
                <td class="text-center">{{ date('M d, Y', strtotime($term['invoice']?->due_date)) }}</td>
                <td>
                  @switch($term['status'])
                    @case('Sent to client')
                      <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Sent to client</span>
                      @break
                    @case('Partially collected')
                      <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Partially collected</span>
                      @break
                    @case('Fully collected')
                      <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">{{ $term['invoice']->tax_code_id? 'Tax Certificate Receivable': 'Fully collected'}}</span>
                      @break
                    @case('Tax certificate on-hand')
                      <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Tax certificate on-hand</span>
                      @break
                    @default
                      <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">Draft</span>
                  @endswitch
                  {{-- <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">
                    {{ $term['status'] }}
                  </span> --}}
                </td>
                <td class="text-end">
                  {{ format2Dec($term['invoice']?->ptd) }}
                </td>
                <td class="text-end">{{ format2Dec($term['invoice']?->balance) }}</td>
                <td class="text-center">
                  @if ($term['status'] == 'Fully collected' || $term['status'] == 'Tax certificate on-hand')
                    <span class="badge badge-link bg-green-lt text-capitalize fw-normal fs-6">Fully Paid</span>
                  @else
                    {{ daysPastDue($term['invoice']?->due_date, date('Y-m-d')) ?? 0 }}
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

            {{-- ====== If empty: =======
            <tr>
              <td colspan="10">
                @include('portal.organization.master-lists.projects.empty-table')
              </td>
            </tr>
              ====== If empty end ==== --}}
          </tbody>
          <tbody class="total-billed">
            @php
              $textClass = 'text-muted';
              if ($totalPercent == 0) {
                  $textClass = 'text-muted';
              } elseif ($totalPercent > 0.01 && $totalPercent <= 99.99) {
                  $textClass = 'text-yellow';
              }
              elseif ($totalPercent >= 100) {
                  $textClass = 'text-green';
              }
            @endphp
            <tr>
              <th></th>
              <th class="{{ $textClass }} text-end">{{ $totalPercent }}%</th>
              <th class="{{ $textClass }} text-end">{{ format2Dec($totalAmount) }}</th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th class="text-muted text-end">{{ format2Dec($totalPtd) }}</th>
              <th class="text-muted text-end pe-2">{{ format2Dec($totalOb) }}</th>
              <th></th>
            </tr>
          </tbody>

          {{-- ====== !!! NOTES NOTES NOTES !!!
              *
              * For Billing and Info totals color coding (tbody with class="total-billed" above),
              * Applied to Contract Term% and Amount columns:
              *
              * Default: 0.00% (text-muted)
              *
              * 0.01-99.99% or any value above 0.00 and below 100.00 (text-yellow)
              *
              * 100% (text-green)
              *
            ====== NOTES end ==== --}}
          <tbody class="draft-section">
            @foreach($termDrafts->where('status','Draft') as $term)
            <tr>
              <td></td>
              <td class="text-end">
                  <div>
                    {{$term['term']->term}} : {{$term['term']->percentage}}%
                  </div>
                  {{-- <span class="text-primary truncate-toggle">read more</span> --}}
              </td>
              <td class="text-muted text-end">{{ format2dec($term['term']->amount) }} </td>
              <td><a href="{{ route(userside().'.progress-billing-invoices.show',encrypt($term['invoice']?->code)) }}" target="_blank">{{ $term['invoice']?->code }}</a></td>
              <td class="text-muted text-center">{{ date('M d, Y', strtotime($term['invoice']?->inv_date)) }}</td>
              <td class="text-muted text-center">{{ date('M d, Y', strtotime($term['invoice']?->due_date)) }}</td>
              <td><span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">{{ $term['status'] }}</span></td>
              <td class="text-end"><span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
              </td>
              <td class="text-end">
                <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
              </td>
              <td class="text-center">
                <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
              </td>
            </tr>
            @endforeach
        </table>
      </div>
    </div>
  </div>
</div>
