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
<div class="tab-pane {{ request()->get('tab') !== 'endingBalancePerMonth' ? 'active' : '' }}">
  <div class="card">
    <div class="table-scroll">
      <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
        <thead>
          <tr>
            <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all records">@sortablelink('label')</th>
            <th class="dtheader">@sortablelink('bank_id','Bank')</th>
            <th class="dtheader">@sortablelink('code', 'Code')</th>
            <th class="dtheader">@sortablelink('description', 'Purpose')</th>
            <th class="dtheader">@sortablelink('account_number','Account Number')</th>
            <th class="dtheader">@sortablelink('routing_number','Routing Number')</th>
            <th class="dtheader">@sortablelink('currency_id', 'Currency')</th>
            <th class="dtheader text-end">@sortablelink('balance')</th>
            <th class="dtheader text-end">Transaction Date</th>
            <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
            <th class="dtheader">Created By</th>
            <th class="dtheader text-end">Actions</th>
          </tr>
        </thead>
        <tbody id="entitybody">
          @forelse ($bankAccounts as $bankAccount)
          <tr>
            {{-- Code column --}}
            <td>
              <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="{{ $bankAccount->id }}">
              <a href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">{{ $bankAccount->label }}</a>
            </td>
            {{-- Bank name --}}
            <td>{{ $bankAccount->bank->name }}</td>
            {{-- Bank Code --}}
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
            <!-- Purpose -->
            <td class="wrap-requestor">
              {{ $bankAccount->description }}
            </td>
            {{-- Account Number --}}
            <td>{{ '*****' . substr(decrypt($bankAccount->account_number), -4) }}</td>
            {{-- Routing Number --}}
            <td>{{ $bankAccount->routing_number }}</td>
            {{-- Currency --}}
            <td>{{ $bankAccount->currency?->country_symbol }}</td>
            {{-- Balance amount --}}
            <td class="text-end">
              <a href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">
                {{ decimy($bankAccount->previous_balance) }}
              </a>
            </td>
            <td class="text-end">
              {{ date('M j, Y', strtotime($bankAccount->previous_transaction_date)) }}
            </td>
            {{-- Created at --}}
            <td>
              {{ date('M j, Y h:i A', strtotime($bankAccount->created_at)) }}
            </td>
            {{-- Creator name --}}
            <td>{{ $bankAccount->creator?->full_name }}</td>
            {{-- Actions --}}
            @if(!$bankAccount->deleted_at)

              <td class="text-end">
                <span class="text-nowrap">
                  {{-- Update action start --}}
                  @can('update bank-accounts')
                  <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="{{ $bankAccount->id }}" data-bs-toggle="modal" data-bs-target="#entity-add"><i class="ti ti-edit"></i>
                  </a>
                  @endcan
                  @cannot('update bank-accounts')
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                  @endcannot
                  {{-- Update action end --}}
                  {{-- Delete action start --}}
                  @can('delete bank-accounts')
                  <a class="text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.bank-accounts.destroy', $bankAccount->id) }}"><i class="ti ti-trash"></i>
                  </a>
                  @endcan
                  @cannot('delete bank-accounts')
                  <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                  </a>
                  @endcannot
                  {{-- Delete action end --}}
                </span>
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  {{-- View Bank transaction start --}}
                  @can('view bank-transactions')
                  <li><a class="dropdown-item" href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
                  @endcan
                  @cannot('view bank-transactions')
                  <li><a class="dropdown-item disabled-tbl-action cursor-not-allowed"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
                  @endcannot
                  {{-- View Bank transaction end --}}
                  {{-- View activity log start --}}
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
                  {{-- View activity log end --}}
                  <li>
                    <hr class="dropdown-divider">
                  </li>
                  @can('update bank-accounts')
                  {{-- Deactivate/Close Bank account start --}}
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
                  {{-- Deactivate/Close Bank account end --}}
                  @endcan
                </ul>
              </td>
            
            @else
              <td class="text-end">
                <!--Start of Archive Actions -->
                <span class="text-nowrap">
                  @can('permanent-delete bank-accounts')
                    <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer"
                      data-url="{{ route('portal.bank-accounts.forceDelete', $bankAccount->id) }}"
                      data-bs-toggle="modal" data-bs-target="#entity-delete"
                      data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                      <i class="ti ti-trash"></i>
                    </a>
                  @endcan
                  @cannot('permanent-delete bank-accounts')
                    <a class="me-1 delete-record disabled-tbl-action"><i class="ti ti-trash"></i></a>
                  @endcannot
                  @can('restore bank-accounts')
                    <a class="me-1 restore-record text-decoration-none cursor-pointer"
                      data-url="{{ route('portal.bank-accounts.restore', $bankAccount->id) }}"
                      data-bs-toggle="modal" data-bs-target="#entity-restore"
                      data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                      <i class="ti ti-repeat"></i>
                    </a>
                  @endcan
                  @cannot('restore bank-accounts')
                    <a class="me-1 delete-record disabled-tbl-action"><i class="ti ti-repeat"></i></a>
                  @endcannot
                </span>
                <!--End of Archive Actions -->
              </td>
            @endif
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
</div>

@push('scripts')
<script>
  function handleActivityLog(model, modelId) {
      if (typeof Livewire !== 'undefined') {
          Livewire.dispatch('showActivityLog', [model, modelId]);
      } else {
          console.error('Livewire is not loaded.');
      }
  }
</script>
@endpush
