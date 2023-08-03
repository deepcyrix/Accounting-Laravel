<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('bank_id','Bank')</th>
          <th class="dtheader">@sortablelink('code', 'Code')</th>
          <th class="dtheader">@sortablelink('account_number','Account Number')</th>
          <th class="dtheader">@sortablelink('routing_number','Routing Number')</th>
          {{-- <th class="dtheader">@sortablelink('account_type_id','Account Type')</th> --}}
          <th class="dtheader">@sortablelink('label')</th>
          <th class="dtheader">@sortablelink('currency_id', 'Currency')</th>
          <th class="dtheader">Balance</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($bankAccounts as $bankAccount)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $bankAccount->id }}">
          </td>
          <td>{{ $bankAccount->bank->name }}</td>
          <td><span class="badge bg-{{ $bankAccount->is_active? 'success':'danger' }}-lt">{{ $bankAccount->bank_filter }}</span></td>
          <td>{{ '*****' . substr(vaultout($bankAccount->account_number), -4) }}</td>
          <td>{{ $bankAccount->routing_number }}</td>
          {{-- <td>{{ $bankAccount->accountType->name }}</td> --}}
          <td>{{ $bankAccount->label }}</td>
          <td>{{ $bankAccount->currency->country_symbol }}</td>
          <td><a href="/portal/banking/bank-transactions?bank_account_id={{ vaultin($bankAccount->id) }}">{{ decimy($bankAccount->latest_entry->balance) }}</a></td>
          <td class="text-center">{{ $bankAccount->created_at->diffForHumans() }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              @can('update bankaccounts')
              <a class="me-1 update-record" data-id="{{ $bankAccount->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              @endcan
              @can('delete bankaccounts')
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.bank-accounts.destroy', $bankAccount->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              @can('view banktransactions')
              <li><a class="dropdown-item" href="/portal/banking/bank-transactions?bank_account_id={{ vaultin($bankAccount->id) }}"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              @endcan
              <li>
                <hr class="dropdown-divider">
              </li>
              {{-- <li>
                <a class="dropdown-item" href="javascript:void(0);" style="color: {{ $bankAccount->is_active? 'red':'green' }} !important;"><i class="ti ti-file-symlink me-1"></i>{{ $bankAccount->is_active? 'Close':'Reactivate' }} Account</a>
              </li> --}}
              @can('update bankaccounts')
              <li>
                <form action="{{ route('portal.bank-accounts.toggleActive', vaultin($bankAccount->id)) }}" id="toggle-redirect" method="post">
                  @csrf
                  @method('PATCH')
                  <a href="javascript:void(0);" class="dropdown-item" style="color: {{ $bankAccount->is_active? 'red':'green' }} !important;" onclick="$('#toggle-redirect').submit()"><i class="ti ti-file-symlink me-1"></i>{{ $bankAccount->is_active? 'Close':'Reactivate' }} Account</a>
                </form>
              </li>
              @endcan
            </ul>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9" class="text-center">
            <div class="empty">
              <div class="mb-3">
                <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
              </div>
              <p class="empty-title">No results found</p>
              <p class="empty-subtitle text-muted">
                Try adjusting your search or filter to find what you're looking for.
              </p>
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $bankAccounts->render() !!}
    </div>
</div>
