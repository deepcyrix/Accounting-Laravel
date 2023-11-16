
<div class="card mb-3">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader">@sortablelink('code','ProjectID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('name','Name')<x-sorter/></th>
          <th class="dtheader">@sortablelink('customer_id','Customer')<x-sorter/></th>
          <th class="dtheader">Contract ID<x-sorter/></th>
          <th class="dtheader">Contract Tax Type<x-sorter/></th>
          <th class="dtheader">Contract Date<x-sorter/></th>
          <th class="dtheader text-end">Unit Price ex.VAT</th>
          <th class="dtheader text-end">Unit Price VAT</th>
          <th class="dtheader text-end">Contract Price</th>
          <th class="dtheader text-end">Invoice Ex. of VAT</th>
          <th class="dtheader text-end">Invoice VAT</th>
          <th class="dtheader text-end">Invoice Amount</th>
          <th class="dtheader text-end">Collection</th>
          <th class="dtheader text-end">CWT(2%)</th>
          <th class="dtheader text-end">Amount Collected</th>
          <th class="dtheader text-end">Tax Credit Receivable</th>
          <th class="dtheader text-end">AR per Invoice <br />(billed, not yet collected)</th>
          <th class="dtheader text-end">Unbilled Amount Per Contract  <br />(for billing, not yet collected)</th>
          <th class="dtheader text-wrap">Expected Date of Collection</th>
          <th class="dtheader text-end">Percentage of  <br /> Completion</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($projects as $project)
        <tr>
          <td class="text-primary">
            <a class="show-record" href="{{ route('portal.projects.show', vaultin($project->code)) }}">
              PRJ{{ $project->code }}
            </a>
          </td>
          <td class="text-start">{{ strtoupper($project->name) }}</td>
          <td class="text-start">{{ strtoupper($project->customer?->entry) }}</td>
          <td class="text-start">CTR{{ $project->customer?->code }}</td>
          <td>{{ strtoupper($project->tax_type ?? 'No info') }}</td>
          <td>
            {{ $project->contract_date? date('M d, Y', strtotime($project->contract_date)):'-' }}
          </td>
          <td class="text-end">{{ numReport($project->exvat) }}</td>
          <td class="text-end">{{ numReport($project->vat) }}</td>
          <td class="text-end">{{ numReport($project->amount) }}</td>
          <td class="text-end">{{ numReport($project->invoices()->sum('exvat')) }}</td>
          <td class="text-end">{{ numReport($project->invoices()->sum('vat')) }}</td>
          <td class="text-end">{{ numReport($project->invoices()->sum('total')) }}</td>
          <td class="text-end">
            {{ numReport($projectCollection[$project->id]) }}
          </td>
          <td class="text-end">
            {{ numReport($projectCwt[$project->id]) }}
          </td>
          <td class="text-end">
            {{ numReport($projectCollected[$project->id]) }}
          </td>
          <td class="text-end">{{ numReport($project->invoices()->sum('ewt')) }}</td>
          <td class="text-end">
            {{-- {{ numReport($projectBilled[$project->id]) }} --}}
            {{ numReport(floatval($project->invoices()->sum('total')) - floatval($project->invoices?->sum('ptd'))) }}
          </td>
          <td class="text-end">
            {{ numReport($project->invoices?->sum('ptd')) }}
          </td>
          <td></td>
          <td class="text-end">{{ numReport($projectPercent[$project->id]) }}%</td>
          <td class="text-wrap"></td>
          <td class="w-1 p-0 text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-bs-toggle="modal" data-bs-target="#modal-edit-arc" role="button">
                <i class="ti ti-edit"></i>
              </a>
            </span>
          </td>
        </tr>
        @endforeach
        {{-- <tr>
          <td class="text-primary">
            <a class="show-record" href="">PRJ231027000001</a>
          </td>
          <td class="text-start">SOLEWIND BUILDERS PHIL INC</td>
          <td class="text-start">CTR231027000012</td>
          <td>NON-VAT</td>
          <td>Mar 03, 2016</td>
          <td class="text-end">494,000</td>
          <td class="text-end">0</td>
          <td class="text-end">494,000</td>
          <td class="text-end">494,000</td>
          <td class="text-end">0</td>
          <td class="text-end">494,000</td>
          <td class="text-end">60,000</td>
          <td class="text-end">0</td>
          <td class="text-end">60,000</td>
          <td class="text-end">0</td>
          <td class="text-end">434,000</td>
          <td class="text-end">0</td>
          <td>June - Sept 2023</td>
          <td class="text-end">100%</td>
          <td class="text-wrap"></td>
          <td class="w-1 p-0 text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-bs-toggle="modal" data-bs-target="#modal-edit-arc" role="button">
                <i class="ti ti-edit"></i>
              </a>
            </span>
          </td>
        </tr>
        <tr>
          <td class="text-primary">
            <a class="show-record" href="">PRJ231027000002</a>
          </td>
          <td class="text-start">HENRICUS ABRAHAM GEERS</td>
          <td class="text-start">CTR231027000011</td>
          <td style="max-width: 300px;">NON-VAT</td>
          <td>Mar 29, 2022</td>
          <td class="text-end">765,000</td>
          <td class="text-end">0</td>
          <td class="text-end">765,000</td>
          <td class="text-end">382,500</td>
          <td class="text-end">0</td>
          <td class="text-end">382,500</td>
          <td class="text-end">382,500</td>
          <td class="text-end">0</td>
          <td class="text-end">382,500</td>
          <td class="text-end">0</td>
          <td class="text-end">0</td>
          <td class="text-end">382,500</td>
          <td>June - Sept 2023</td>
          <td class="text-end">50%</td>
          <td class="text-wrap">There is a collection record dated 2/13/23 for 287,500 but no invoice.</td>
          <td class="w-1 p-0 text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-bs-toggle="modal" data-bs-target="#modal-edit-arc" role="button">
                <i class="ti ti-edit"></i>
              </a>
            </span>
          </td>
        </tr>
        <tr>
          <td class="text-primary">
            <a class="show-record" href="">PRJ231027000003</a>
          </td>
          <td class="text-start">MANUEL VILLAROMAN</td>
          <td class="text-start">CTR231027000017</td>
          <td style="max-width: 300px;">NON-VAT</td>
          <td>Apr 04, 2022</td>
          <td class="text-end">1,850,000</td>
          <td class="text-end">0</td>
          <td class="text-end">1,850,000</td>
          <td class="text-end">1,665,000</td>
          <td class="text-end">0</td>
          <td class="text-end">1,665,000</td>
          <td class="text-end">1,665,000</td>
          <td class="text-end">0</td>
          <td class="text-end">1,665,000</td>
          <td class="text-end">0</td>
          <td class="text-end">0</td>
          <td class="text-end">185,000</td>
          <td>June - Sept 2023</td>
          <td class="text-end">90%</td>
          <td class="desc-wrap">Collected as of july 11, 2023</td>
          <td class="w-1 p-0 text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-bs-toggle="modal" data-bs-target="#modal-edit-arc" role="button">
                <i class="ti ti-edit"></i>
              </a>
            </span>
          </td>
        </tr>
        <tr>
          <td class="text-primary">
            <a class="show-record" href="">PRJ231027000004</a>
          </td>
          <td class="text-start">HI Q PRINTING PRESS COMPANY</td>
          <td class="text-start">CTR231027000014</td>
          <td style="max-width: 300px;">ZERO-RATED</td>
          <td>Apr 29, 2022</td>
          <td class="text-end">4,600,000.00</td>
          <td class="text-end">552,000.00</td>
          <td class="text-end">5,152,000.00</td>
          <td class="text-end">4,600,000.00</td>
          <td class="text-end">552,000.00 </td>
          <td class="text-end">5,152,000.00 </td>
          <td class="text-end">5,059,999.00 </td>
          <td class="text-end">92,000.00  </td>
          <td class="text-end">5,151,999.00 </td>
          <td class="text-end">73,767.00  </td>
          <td class="text-end">1.00</td>
          <td class="text-end">0</td>
          <td>June - Sept 2023</td>
          <td class="text-end">0%</td>
          <td class="text-wrap"></td>
          <td class="w-1 p-0 text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-bs-toggle="modal" data-bs-target="#modal-edit-arc" role="button">
                <i class="ti ti-edit"></i>
              </a>
            </span>
          </td>
        </tr> --}}
        {{-- @empty --}}
        {{--  <tr>
            <td colspan="13" class="text-center">
              @include('_partials.empty-table')
            </td>
          </tr> --}}
        {{--  @endforelse --}}
      </tbody>
      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('3001032') }}</div>
          </td>
          <td class="ar-total"><div class="ar-total-amt">{{ monefy('29400') }}</div></td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('3001032') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('3001032') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('29400') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('3001032') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('3001032') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('2000') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('3001032') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('73767') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('434001') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('567500') }}</div>
          </td>
          <td></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
    </div>
</div>
