<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code')</th>
          <th class="dtheader">@sortablelink('name', 'Project Name')</th>
          <th class="dtheader text-end">@sortablelink('currency')</th>
          <th class="dtheader text-end">@sortablelink('amount', 'Contract Price')</th>
          <th class="dtheader">Customer</th>
          <th class="dtheader">Vendors</th>
          <th class="dtheader">@sortablelink('status')</th>
          <th class="dtheader">@sortablelink('remarks')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($projects as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td>
            <a href="{{ route('portal.projects.show', encrypt($record->code)) }}">
              {{ $record->code }}
            </a>
          </td>
          <td>{{ $record->name }}</td>
          <td style="max-width: 50px;" class="text-end">
            {{ $item->moneyable?->iso_code ?? 'PHP' }}
          </td>
          <td class="text-end">{{ decimy($record->amount) }}</td>
          <td>{{ $record->customer?->entry }}</td>
          <td>
            @foreach($record->vendors as $vendor)
              <div class="badge bg-primary">{{ $vendor->entry }}</div>
              {{-- @if(!$loop->last),@endif --}}
            @endforeach
          </td>
          <td>{{ kebabToWords($record->status) }}</td>
          <td>{{ $record->remarks }}</td>
          <td>{{ date('M j, Y h:i A', strtotime($record->created_at)) }}</td>
          <td class="text-end">
            <span class="text-nowrap">
              @can('update projects')
                <a class="me-1 project-edit text-decoration-none cursor-pointer" id="project-edit" data-id="{{ $record->id }}" data-cipher="{{ encrypt($record->code) }}" data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @cannot('update projects')
                <a class="me-1 project-edit disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
              @endcannot
              @can('delete projects')
                <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.projects.destroy', $record->id) }}"><i class="ti ti-trash"></i>
                </a>
              @endcan
              @cannot('delete projects')
                <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
              @endcannot
            </span>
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
      {!! $projects->render() !!}
    </div>
</div>

