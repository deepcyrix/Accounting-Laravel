<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('label')</th>
          <th class="dtheader">@sortablelink('bank_id','Bank')</th>
          <th class="dtheader">@sortablelink('code', 'Code')</th>
          <th class="dtheader">@sortablelink('account_number','Account Number')</th>
          <th class="dtheader">@sortablelink('routing_number','Routing Number')</th>
          <th class="dtheader">@sortablelink('currency_id', 'Currency')</th>
          <th class="dtheader text-end">Balance</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($bankAccounts as $bankAccount)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $bankAccount->id }}">
          </td>
          <td><a href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">{{ $bankAccount->label }}</a></td>
          <td>{{ $bankAccount->bank->name }}</td>
          <td><span class="badge bg-{{ $bankAccount->is_active? 'success':'danger' }}-lt">{{ $bankAccount->bank_filter }}</span></td>
          <td>{{ '*****' . substr(decrypt($bankAccount->account_number), -4) }}</td>
          <td>{{ $bankAccount->routing_number }}</td>
          <td>{{ $bankAccount->currency?->country_symbol }}</td>
          {{-- <td class="text-end"><a href="/portal/banking/bank-transactions?bank_account_id={{ encrypt($bankAccount->id) }}">{{ decimy($bankAccount->latest_entry?->balance) }}</a></td> --}}
          <td class="text-end"><a href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">{{ decimy($bankAccount->latest_entry?->balance) }}</a></td>
          <td class="text-center">{{ $bankAccount->created_at?->diffForHumans() }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              @can('update bankaccounts')
              <a class="me-1 update-record" data-id="{{ $bankAccount->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              @endcan
              @can('delete bankaccounts')
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.bank-accounts.destroy', $bankAccount->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              @can('view banktransactions')
              <li><a class="dropdown-item" href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              @endcan
              @can('view banktransactions')
              <li><a class="dropdown-item" href="{{ route(userside(). '.bank-balances.index', encrypt($bankAccount->id)) }}"><i class="ti ti-file-report me-1"></i>Balance History</a></li>
              @endcan
              <li>
                <hr class="dropdown-divider">
              </li>
              @can('update bankaccounts')
              <li>
                <form action="{{ route(userside(). '.bank-accounts.toggleActive', encrypt($bankAccount->id)) }}" id="toggle-redirect" method="post">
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
          <td colspan="11" class="text-center">
            @include('_partials.empty-with-add')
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
