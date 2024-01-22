<div class="">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code')<x-sorter/></th>
          <th class="dtheader">@sortablelink('start_date')<x-sorter/></th>
          <th class="dtheader">@sortablelink('end_date')<x-sorter/></th>
          <th class="dtheader text-end">@sortablelink('status')<x-sorter/></th>
          <th class="dtheader text-center">@sortablelink('filesize')<x-sorter/></th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($exportRequests as $exp)
        <tr>
          <td>
            <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $exp->id }}">
          </td>
          <td>
            <span class="text-primary">{{ $exp->code }}</span>
            {{-- @foreach(json_decode($exp->modules) as $module)
              {{ kebabToWords($module) }}@if(!$loop->last),<br>@endif
            @endforeach --}}
          </td>
          <td class="text-center">
            {{  date('M d, Y', strtotime($exp->start_date))  }}
          </td>
          <td class="text-center">
            {{  date('M d, Y', strtotime($exp->end_date))  }}
          </td>
          <td>
            {{ ucfirst($exp->status) }}
          </td>
          <td>
            {{ formatBytes($exp->filesize) }}
          </td>
          <td class="text-center">{{ $exp->created_at?->diffForHumans() }}</td>
          <td class="text-center">
            <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.organization.data-management.destroy', $exp->id) }}"><i class="ti ti-trash"></i>
            </a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $exportRequests->render() !!}
    </div>
</div>
