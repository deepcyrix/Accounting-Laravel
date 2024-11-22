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
          <th class="dtheader">@sortablelink('code','FUID')</th>
          <th class="dtheader">@sortablelink('custodian_id','Custodian') </th>
          <th class="dtheader">@sortablelink('category')</th>
          <th class="dtheader">@sortablelink('purpose','Purpose')</th>
          <th class="dtheader text-end">Current Balance</th>
          <th class="dtheader">@sortablelink('replenishment_threshold','Replenishment Threshold')</th>
          <th class="dtheader">@sortablelink('max_limit','Maximum Limit')</th>
          <th class="dtheader">Balance Status</th>
          <th class="dtheader text-center">@sortablelink('currency_id', 'Currency')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($fundAccounts as $record)
        <tr>
          <td>
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
            <a href="{{ route(userside(). '.fund-transactions.index', encrypt($record->id)) }}">{{ $record->label }}</a></td>
          <td class="text-primary">
            <a href="javascript:void(0);">{{ $record->code }}</a>
          </td>
          <td>{{ $record->custodian->name ?? '' }}</td>
          <td>
            @switch($record->category)
              @case('revolving')
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Revolving</span>
                @break
              @case('petty-cash')
                <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">Petty Cash</span>
                @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          <td>{{ $record->purpose }}</td>
          {{-- !! Current balance - just added indicator icons --}}
          <td class="text-end"><a href="{{ route(userside(). '.fund-transactions.index', encrypt($record->id)) }}">{{ decimy($record->latest_entry?->balance) }} 
            {{-- if balance status is 'Needs Replenishment': --}}
              <i class="ti ti-trending-down text-red"></i>          
            {{-- if balance status is 'Approaching Threshold': --}} 
              {{-- <i class="ti ti-alert-triangle text-yellow"></i> --}}        
            {{-- if balance status is 'Good Levels': --}}  
              {{-- <i class="ti ti-checks text-green"></i>  --}}        
            {{-- if balance status is 'Exceeded Limit': --}} 
              {{-- <i class="ti ti-trending-up text-orange"></i> --}}
            </a>
          </td>
          {{-- !! Add Here: 'Replenishment Threshold' column --}}
          <td class="text-end">20,000.00</td>
          {{-- !! Add Here: 'Maximum Limit' column --}}
          <td class="text-end">20,000.00</td>
          {{-- !! Add this: 'Balance Status' --}}
          <td class="text-center w-100">
            <div class="d-flex align-items-center" style="width:120px">
            {{-- Needs Replenishment Progress Bar start --}}
              <div class="progress progress-sm">
                <div class="progress-bar bg-red" style="width: 5%" role="progressbar" aria-valuenow=5 aria-valuemin="0" aria-valuemax="100">
                  <span class="visually-hidden">5% Current Amount</span>
                </div>
              </div>
              <div class="ms-2 fs-5 text-red">
                5%
              </div>
            {{-- Needs Replenishment Progress Bar end --}}
            {{-- Approaching Threshold Progress Bar start --}}
              {{-- <div class="progress progress-sm">
                <div class="progress-bar bg-yellow" style="width: 11%" role="progressbar" aria-valuenow=11 aria-valuemin="0" aria-valuemax="100">
                  <span class="visually-hidden">11% Current Amount</span>
                </div>
              </div>
              <div class="ms-2 fs-5 text-yellow">
                11%
              </div> --}}
            {{-- Approaching Threshold Progress Bar end --}}
            {{-- Good Levels Progress Bar start --}}
              {{-- <div class="progress progress-sm">
                <div class="progress-bar bg-green" style="width: 50%" role="progressbar" aria-valuenow=50 aria-valuemin="0" aria-valuemax="100">
                  <span class="visually-hidden">50% Current Amount</span>
                </div>
              </div>
              <div class="ms-2 fs-5 text-green">
                50%
              </div> --}}
            {{-- Good Levels Progress Bar end --}}
            {{-- Exceed Limit Progress Bar start --}}
             {{--  <div class="progress progress-sm">
                <div class="progress-bar bg-orange" style="width: 125%" role="progressbar" aria-valuenow=125 aria-valuemin="0" aria-valuemax="100">
                  <span class="visually-hidden">125% Current Amount</span>
                </div>
              </div>
              <div class="ms-2 fs-5 text-orange">
                125%
              </div> --}}
            {{-- Exceed Limit Progress Bar end --}}
            </div>
          </td>
          <td style="max-width: 300px;" class="text-center">{{ $record->currency->name }}</td>
          <td>{{ date('M j, Y h:i A', strtotime($record->created_at)) }}</td>
          <td>{{ $record->creator?->full_name }}</td>
          <td class="text-end">
            @if(!$record->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @can('update fund-accounts')
              <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="{{ $record->id }}" data-code="{{ encrypt($record->code) }}" data-bs-toggle="modal" data-bs-target="#entity-add"><i class="ti ti-edit"></i>
              </a>
              @endcan
              @cannot('update fund-accounts')
              <a style="cursor:not-allowed;" class="me-1 update-record disabled-tbl-action"><i class="ti ti-edit"></i>
              </a>
              @endcannot
              @can('delete fund-accounts')
              <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.fund-accounts.destroy', $record->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
              @cannot('delete fund-accounts')
              <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              @endcannot
            </span>
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              @can('view fund-transactions')
              <li><a class="dropdown-item text-decoration-none" href="{{ route(userside(). '.fund-transactions.index', encrypt($record->id)) }}"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              @endcan
              @cannot('view fund-transactions')
              <li><a class="dropdown-item disabled-tbl-action cursor-not-allowed"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              @endcannot
              <li>
                @php
                  $modelClass = addslashes(get_class($record->getModel()));
                @endphp
                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#entity-activity-logs"
                onclick='handleActivityLog("{{ $modelClass }}", {{ $record->id }})'>
                  <i class="ti ti-notebook me-1"></i>
                  View Activity Log
                </a>
              </li>
            </ul>
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete fund-accounts')
                <a class="me-1 text-hover delete-record" href="javascript:void(0);"
                  data-url="{{ route(userside().'.other-inflows.forceDelete', $record->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash icon"></i>
                </a>
                @endcan
                @can('restore fund-accounts')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route(userside().'.other-inflows.restore', $record->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat icon"></i>
                </a>
                @endcan
              </span>
              <!--End of Archive Actions -->
            @endif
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
      {!! $fundAccounts->render() !!}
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
