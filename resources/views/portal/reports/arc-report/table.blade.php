<div class="card mb-3">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader">@sortablelink('code','ProjectID')<x-sorter/></th>
          {{-- <th class="dtheader text-start">
            @sortablelink('inv_date', 'Invoice Date')<x-sorter/>
          </th>
          <th class="dtheader text-end">Project Code<x-sorter/></th> --}}
          <th class="dtheader">@sortablelink('customer_id','Customer')<x-sorter/></th>
          <th class="dtheader">Contract ID{{-- @sortablelink('due_date', 'Due Date') --}}<x-sorter/></th>
          <th class="dtheader">Contract Tax Type<x-sorter/></th>
          <th class="dtheader">Contract Date{{-- @sortablelink('due_date', 'Due Date') --}}<x-sorter/></th>
          <th class="dtheader ar-item text-end">Unit Price ex.VAT</th>
          <th class="dtheader text-end">Unit Price VAT</th>
          <th class="dtheader text-end">Contract Price</th>
          <th class="dtheader text-end">Invoice Ex. of VAT</th>
          <th class="dtheader text-end">Invoice VAT</th>
          <th class="dtheader text-end">Invoice Amount</th>
          <th class="dtheader text-end">Collection</th>
          <th class="dtheader text-end">EWT(2%)</th>
          <th class="dtheader text-end">Amount Collected</th>
          <th class="dtheader text-end">AR per Invoice(billed, not yet collected)</th>
          <th class="dtheader text-end">AR per Contract</th>
          <th class="dtheader text-end">Unbilled Amount Per Contract (for billing, not yet collected)</th>
          <th class="dtheader text-end">Expected Date of Collection</th>
          <th class="dtheader text-end">Percentage of Completion</th>
          <th class="dtheader text-end">Tax Credit Receivable</th>
          <th class="dtheader">Remarks</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        {{-- @forelse ($invoices as $item) --}}
        <tr>
          <td class="text-primary">
            <a class="show-record" href="">2016SBPI01</a>
          </td>
          <td class="text-start">SOLEWIND BUILDERS PHIL INC</td>
          <td class="text-start">C2016SBP0001</td>
          <td {{-- style="max-width: 300px;" --}}>NON-VAT</td>
          <td>03/03/2016</td>
          <td class="ar-item text-end">494,000</td>
          <td class="text-end">0</td>
          <td class="text-end">494,000</td>
          <td class="text-end">494,000</td>
          <td class="text-end">0</td>
          <td class="text-end">494,000 </td>
          <td class="text-end">60,000</td>
          <td class="text-end">0</td>
          <td class="text-end">60,000</td>
          <td class="text-end">434,000</td>
          <td class="text-end">434,000</td>
          <td class="text-end">0</td>
          <td>June - Sept 2023</td>
          <td class="text-end">100%</td>
          <td class="text-end">0</td>
          <td></td>
        </tr>
        <tr>
          <td class="text-primary">
            <a class="show-record" href="">2022LI01</a>
          </td>
          <td class="text-start">LOGICORE INC</td>
          <td class="text-start">C2016SBP0001</td>
          <td style="max-width: 300px;">VAT</td>
          <td>02/17/2022</td>
          <td class="ar-item text-end">390,000</td>
          <td class="text-end">29,400</td>
          <td class="text-end">274,400</td>
          <td class="text-end">245,000</td>
          <td class="text-end">29,400</td>
          <td class="text-end">274,400</td>
          <td class="text-end">110,000</td>
          <td class="text-end">2,000</td>
          <td class="text-end">112,000</td>
          <td class="text-end">162,400</td>
          <td class="text-end">162,400</td>
          <td class="text-end">0</td>
          <td>June - Sept 2023</td>
          <td class="text-end">100%</td>
          <td class="text-end">0</td>
          <td></td>
        </tr>
        <tr>
          <td class="text-primary">
            <a class="show-record" href="">2022HAG01</a>
          </td>
          <td class="text-start">HENRICUS ABRAHAM GEERS</td>
          <td class="text-start">C2016SBP0001</td>
          <td style="max-width: 300px;">NON-VAT</td>
          <td>03/29/2022</td>
          <td class="ar-item text-end">765,000</td>
          <td class="text-end">0</td>
          <td class="text-end">765,000</td>
          <td class="text-end">382,500</td>
          <td class="text-end">0</td>
          <td class="text-end">382,500</td>
          <td class="text-end">382,500</td>
          <td class="text-end">0</td>
          <td class="text-end">382,500</td>
          <td class="text-end">0</td>
          <td class="text-end">382,500</td>
          <td class="text-end">382,500</td>
          <td>June - Sept 2023</td>
          <td class="text-end">50%</td>
          <td class="text-end">0</td>
          <td>There is a collection record dated 2/13/23 for 287,500 but no invoice.</td>
        </tr>
        <tr>
          <td class="text-primary">
            <a class="show-record" href="">2022MVR01</a>
          </td>
          <td class="text-start">MANUEL VILLAROMAN</td>
          <td class="text-start">C2016SBP0001</td>
          <td style="max-width: 300px;">NON-VAT</td>
          <td>04/04/2022</td>
          <td class="ar-item text-end">1,850,000</td>
          <td class="text-end">0</td>
          <td class="text-end">1,850,000</td>
          <td class="text-end">1,665,000</td>
          <td class="text-end">0</td>
          <td class="text-end">1,665,000</td>
          <td class="text-end">1,665,000</td>
          <td class="text-end">0</td>
          <td class="text-end">1,665,000</td>
          <td class="text-end">0</td>
          <td class="text-end">1,665,000</td>
          <td class="text-end">185,000</td>
          <td>June - Sept 2023</td>
          <td class="text-end">90%</td>
          <td class="text-end">0</td>
          <td>Collected as of july 11, 2023</td>
        </tr>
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
          <td class="ar-total ar-item">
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
            <div class="ar-total-amt">{{ monefy('596,400') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('3001032') }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('596,400') }}</div>
          </td>
          <td></td>
          <td></td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy('0') }}</div>
          </td>
        </tr>
      </tfoot>
    </table>
    </div>
    <div class="px-3">
      {!! $invoices->render() !!}
    </div>
</div>
