<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code', 'Code')</th>
          <th class="dtheader">@sortablelink('date', 'Date')</th>
          <th class="dtheader text-end">@sortablelink('balance')</th>
          <th class="dtheader text-center">@sortablelink('status','Status')</th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($balances as $balance)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $balance->id }}">
          </td>
          <td>{{ $balance->code }}</td>
          <td>{{ date('M j, Y', strtotime($balance->date)) }}</td>
          <td class="text-end">{{ $balance->balance }}</td>
          <td class="text-center">{{ $balance->status }}</td>
          <td class="text-center">{{ date('M j, Y h:m A', strtotime($balance->created_at)) }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              @can('update bank-accounts')
              <a class="me-1 update-record" data-id="{{ $balance->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              @endcan
              @can('delete bank-accounts')
              {{-- <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.bank-balances.destroy', $balance->id) }}"><i class="ti ti-trash"></i>
              </a> --}}
              @endcan
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $balances->render() !!}
    </div>
</div>
