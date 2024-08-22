<style>
  .table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
  }
  th:nth-child(1),
  td:nth-child(1) {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 10;
    border-right: 0px solid #ccd6e6;
    color: #2487c8;
    font-weight: normal;
    background: white;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
</style>
<div class="card">
  <div class="table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all records">@sortablelink('label')</th>
          <th class="dtheader">@sortablelink('bank_id','Bank')</th>
          <th class="dtheader">@sortablelink('code', 'Code')</th>
          <th class="dtheader">@sortablelink('account_number','Account Number')</th>
          <th class="dtheader">@sortablelink('routing_number','Routing Number')</th>
          <th class="dtheader">@sortablelink('currency_id', 'Currency')</th>
          <th class="dtheader text-end">@sortablelink('balance')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($bankAccounts as $bankAccount)
        <tr>
          <td>
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="{{ $bankAccount->id }}">
            <a href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">{{ $bankAccount->label }}</a></td>
          <td>{{ $bankAccount->bank->name }}</td>
          <td>
            @if($bankAccount->status == 'active')
            <a href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">
              <span class="badge bg-lime-lt">{{ $bankAccount->bank_filter }}</span></a>
            @endif
            @if($bankAccount->status == 'inactive')
            <a href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">
              <span class="badge bg-muted-lt">{{ $bankAccount->bank_filter }}</span></a>
            @endif
            @if($bankAccount->status == 'closed')
            <a href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">
              <span class="badge bg-pink-lt">{{ $bankAccount->bank_filter }}</span></a>
            @endif
          </td>
          <td>{{ '*****' . substr(decrypt($bankAccount->account_number), -4) }}</td>
          <td>{{ $bankAccount->routing_number }}</td>
          <td>{{ $bankAccount->currency?->country_symbol }}</td>
          <td class="text-end"><a href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">{{ decimy($bankAccount->latest_entry?->balance) }}</a></td>
          <td>
            {{ date('M j, Y h:i A', strtotime($bankAccount->created_at)) }}
          </td>
          <td>{{ $bankAccount->creator?->full_name }}</td>
          <td class="text-end">
            <span class="text-nowrap">
              @can('update bank-accounts')
              <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="{{ $bankAccount->id }}" data-bs-toggle="modal" data-bs-target="#entity-add"><i class="ti ti-edit"></i>
              </a>
              @endcan
              @cannot('update bank-accounts')
              <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
              </a>
              @endcannot
              @can('delete bank-accounts')
              <a class="text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.bank-accounts.destroy', $bankAccount->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
              @cannot('delete bank-accounts')
              <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              @endcannot
            </span>
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              @can('view bank-transactions')
              <li><a class="dropdown-item" href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              @endcan
              @cannot('view bank-transactions')
              <li><a class="dropdown-item disabled-tbl-action cursor-not-allowed"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              @endcannot
              @can('view bank-transactions')
              <li><a class="dropdown-item" href="{{ route(userside(). '.bank-balances.index', encrypt($bankAccount->id)) }}"><i class="ti ti-file-report me-1"></i>Balance History</a></li>
              @endcan
              @cannot('view bank-transactions')
              <li><a class="dropdown-item disabled-tbl-action cursor-not-allowed" href="{{ route(userside(). '.bank-balances.index', encrypt($bankAccount->id)) }}"><i class="ti ti-file-report me-1"></i>Balance History</a></li>
              @endcannot
              <li>
                @php
                  $modelClass = addslashes(get_class($bankAccount->getModel()));
                @endphp
                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#entity-activity-logs"
                onclick='handleActivityLog("{{ $modelClass }}", {{ $bankAccount->id }})'>
                  <i class="ti ti-notebook me-1"></i>
                  View Activity Log
                </a>
              </li>
              <li>
                <hr class="dropdown-divider">
              </li>
              @can('update bank-accounts')
              <li>
                <form action="{{ route(userside() . '.bank-accounts.' . ($bankAccount->status == 'active' ? 'deactivate' : 'activate'), encrypt($bankAccount->id)) }}" id="toggle-redirect-{{ $bankAccount->id }}" method="post">
                  @csrf
                  @method('PATCH')
                  <a href="javascript:void(0);" class="dropdown-item" style="color: {{ $bankAccount->status == 'active'? 'red':'green' }} !important;" onclick="$('#toggle-redirect-{{ $bankAccount->id }}').submit()"><i class="ti ti-file-symlink me-1"></i>{{ $bankAccount->status == 'active'? 'Deactivate': 'Reactivate' }} Account</a>
                </form>
              </li>
                @if($bankAccount->status != 'closed')
                <li>
                  <form action="{{ route(userside(). '.bank-accounts.close', encrypt($bankAccount->id)) }}" id="toggle-redirectx-{{ $bankAccount->id }}" method="post">
                    @csrf
                    @method('PATCH')
                    <a href="javascript:void(0);" class="dropdown-item" style="color: red !important;" onclick="$('#toggle-redirectx-{{ $bankAccount->id }}').submit()"><i class="ti ti-file-symlink me-1"></i>Close Account</a>
                  </form>
                </li>
                @endif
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

@push('scripts')
<script>
  // document.addEventListener('livewire:init', function () {
    function handleActivityLog(model, modelId) {
        if (typeof Livewire !== 'undefined') {
            Livewire.dispatch('showActivityLog', [model, modelId]);
        } else {
            console.error('Livewire is not loaded.');
        }
    }
  // });
</script>
@endpush
