<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Code</th>
          <th class="dtheader">Name</th>
          <th class="dtheader text-end">Amount</th>
          <th class="dtheader">Start</th>
          <th class="dtheader">Completion</th>
          <th class="dtheader">Customer</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($projects as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td>
            <a href="{{ route('portal.projects.show', vaultin($record->code)) }}">
              PRJ{{ $record->code }}
            </a>
          </td>
          <td>{{ $record->name }}</td>
          <td class="text-end">{{ monefy($record->amount) }}</td>
          <td>{{ date('d-M-y', strtotime($record->start_date)) ?? '' }}</td>
          <td>{{ date('d-M-y', strtotime($record->completion_date)) ?? '' }}</td>
          <td>{{ $record->customer?->entry }}</td>
          <td>{{ kebabToWords($record->status) }}</td>
          <td>{{ $record->remarks }}</td>
          <td class="text-center">{{ $record->created_at->diffForHumans() }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 project-edit" id="project-edit" data-id="{{ $record->id }}" data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.projects.destroy', $record->id) }}"><i class="ti ti-trash"></i>
              </a>
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="11" class="text-center">
            @include('_partials.empty-table')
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

