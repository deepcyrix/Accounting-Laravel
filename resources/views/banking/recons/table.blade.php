<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter table-hover">
      <thead class="thead-dark">
        <tr>
          <th class="dtheader" width="40">
            <input type="checkbox" class="form-check-input checkAll" id="check-all">
          </th>
          <th class="dtheader">Recon Code</th>
          <th class="dtheader">Bank Account</th>
          <th class="dtheader">Transactions</th>
          <th class="dtheader text-end">Created</th>
          {{-- <th width="120" class="dtheader text-center">Actions</th> --}}
        </tr>
      </thead>

      <tbody id="entitybody">
        @forelse ($bankRecons as $recon)
          <tr>
            {{-- Checkbox --}}
            <td>
              <input type="checkbox" 
                class="form-check-input row-checkbox"
                value="{{ $recon->id }}">
            </td>

            {{-- Code --}}
            <td>
              <div class="fw-semibold text-primary">
                <a href="{{ route('portal.bank-recons.show', encrypt($recon?->code)) }}">
                  <i class="ti ti-external-link me-1"></i>
                  {{ $recon->code }}
                </a>
              </div>
            </td>

            {{-- Bank Account --}}
            <td>
              <div class="text-body">
                @if(optional($recon->bankAccount)->status == 'active')
                <a href="{{ route(userside(). '.bank-transactions.index', encrypt($recon->bankAccount->id)) }}">
                  <span class="badge bg-lime-lt">{{ $recon->bankAccount->bank_filter }}</span></a>
                @endif
                @if(optional($recon->bankAccount)->status == 'inactive')
                <a href="{{ route(userside(). '.bank-transactions.index', encrypt($recon->bankAccount->id)) }}">
                  <span class="badge bg-muted-lt">{{ $recon->bankAccount->bank_filter }}</span></a>
                @endif
                @if(optional($recon->bankAccount)->status == 'closed')
                <a href="{{ route(userside(). '.bank-transactions.index', encrypt($recon->bankAccount->id)) }}">
                  <span class="badge bg-pink-lt">{{ $recon->bankAccount->bank_filter }}</span></a>
                @endif
              </div>
            </td>

            {{-- Transactions Count --}}
            <td>
              <span class="badge bg-blue-lt">
                @php
                  $total_linked_record = $recon->payment_requests_count +
                    $recon->invoices_count +
                    $recon->cash_vouchers_count +
                    $recon->check_vouchers_count +
                    $recon->telex_vouchers_count +
                    $recon->disbursement_vouchers_count +
                    $recon->budget_allocations_count +
                    $recon->sli_transactions_count +
                    $recon->ar_count +
                    $recon->other_inflows_count;
                @endphp
                {{ $total_linked_record ?? 0 }} Transactions
              </span>
            </td>

            {{-- Created --}}
            <td class="text-end text-muted">
              {{ $recon->created_at->format('M d, Y') }}
            </td>

            {{-- Actions --}}
            {{-- <td class="text-center">
              <div class="btn-list justify-content-center flex-nowrap">

                <a href="{{ route(userside().'.bank-recons.show', encrypt($recon->code)) }}"
                   class="btn btn-sm btn-outline-primary">
                  View
                </a>

                @can('delete bank-transactions')
                  <button class="btn btn-sm btn-outline-danger"
                          onclick="confirmDelete('{{ route(userside().'.bank-recons.destroy', encrypt($recon->code)) }}')">
                    Delete
                  </button>
                @endcan

              </div>
            </td> --}}
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center text-muted py-4">
              No bank reconciliations found.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination --}}
  <div class="card-footer">
    {!! $bankRecons->appends(request()->input())->render() !!}
  </div>
</div>