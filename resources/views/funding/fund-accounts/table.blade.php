<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('label')</th>
          <th class="dtheader">@sortablelink('code','FUID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('custodian_id','Custodian') <x-sorter/></th>
          <th class="dtheader">@sortablelink('category')<x-sorter/></th>
          <th class="dtheader">@sortablelink('purpose','Purpose')<x-sorter/></th>
          <th class="dtheader text-center ">@sortablelink('currency_id', 'Currency')<x-sorter/></th>
          <th class="dtheader text-end">Balance</th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')<x-sorter /></th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($fundAccounts as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td><a href="{{ route(userside(). '.fund-transactions.index', encrypt($record->id)) }}">{{ $record->label }}</a></td>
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
          <td style="max-width: 300px;" class="text-center">{{ $record->currency->name }}</td>
          <td class="text-end"><a href="{{ route(userside(). '.fund-transactions.index', encrypt($record->id)) }}">{{ decimy($record->latest_entry?->balance) }}</a></td>
          <td class="text-center">{{ $record->created_at?->diffForHumans() }}</td>
          <td class="text-center">{{ $record->creator_id == auser()->id ? 'You' : $record->creator?->full_name }}</td>
          <td class="text-center">
            @if(!$record->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @can('update fund-accounts')
              <a class="me-1 update-record" data-id="{{ $record->id }}" data-code="{{ encrypt($record->code) }}" data-bs-toggle="modal" data-bs-target="#entity-add"><i class="ti ti-edit"></i>
              </a>
              @endcan
              @can('delete fund-accounts')
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.fund-accounts.destroy', $record->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              @can('view fund-transactions')
              <li><a class="dropdown-item" href="{{ route(userside(). '.fund-transactions.index', encrypt($record->id)) }}"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              @endcan
              @can('view fund-transactions')
              <li><a class="dropdown-item" href="{{ route(userside(). '.fund-balances.index', encrypt($record->id)) }}"><i class="ti ti-file-report me-1"></i>Balance History</a></li>
              @endcan
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
            </ul>
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete fund-accounts')
                <a class="me-1 delete-record" href="javascript:void(0);"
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
