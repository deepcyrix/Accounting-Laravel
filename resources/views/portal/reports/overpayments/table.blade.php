<div class="card mb-3">
  <div class="table-responsive">
    <table class="table  table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader ps-3">@sortablelink('code','Invoice ID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('customer_id','Customer')<x-sorter/></th>
          <th class="dtheader">Date Collected<x-sorter/></th>
          <th class="dtheader text-end">Amount</th>
          <th class="dtheader text-center">Status</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader w-1 pe-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($invoices as $invoice)
        <tr>
          <td>{{ $invoice->code }}</td>
          <td>{{ $invoice->customer?->entry }}</td>
          <td>{{ date('M j, Y', strtotime($invoice->histories()->first()?->created_at)) }}</td>
          <td class="text-end">{{ numReport($invoice->histories->sum('credit')) }}</td>
          <td class="text-center">
            <a class="badge badge-outline text-muted text-capitalize fw-normal fs-6 mb-2">Unapplied</a>
          </td>
          <td></td>
          <td class="text-center pe-3">
            <span class="text-nowrap">
              <a class="me-1 update-co" data-bs-toggle="modal" data-bs-target="#modal-edit-co" role="button"><i class="ti ti-edit"></i>
              </a>
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center">
            @include('_partials.empty-table')
          </td>
        </tr>
        @endforelse
        {{-- <tr>
          <td>231122000002</td>
          <td>Ricky Dela Cruz</td>
          <td>Aug 12, 2023</td>
          <td class="text-end">20000</td>
          <td class="text-center"><a href="#" class="badge badge-outline text-pink text-capitalize fw-normal fs-6 mb-2">Refund</a></td>
          <td></td>
          <td class="text-center pe-3">
            <span class="text-nowrap">
              <a class="me-1 update-co" data-bs-toggle="modal" data-bs-target="#modal-edit-co" role="button"><i class="ti ti-edit"></i>
              </a>
            </span></td>
        </tr>
        <tr>
          <td>231122000002</td>
          <td>Cyrix Joshua Corpuz</td>
          <td>Nov 25, 2023</td>
          <td class="text-end">1</td>
          <td class="text-center"><a href="#" class="badge badge-outline text-yellow bg-yellow-lt text-capitalize fw-normal fs-6 mb-2">Unclaimed</a></td>
          <td></td>
          <td class="text-center pe-3">
            <span class="text-nowrap">
              <a class="me-1 update-co" data-bs-toggle="modal" data-bs-target="#modal-edit-co" role="button"><i class="ti ti-edit"></i>
              </a>
            </span></td>
        </tr> --}}
      </tbody>

      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="3" class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ numReport($invoices->flatMap(function ($invoice) { return $invoice->histories->pluck('credit'); })->sum()) }}
            </div>
          </td>
          <td></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
    </div>
</div>
