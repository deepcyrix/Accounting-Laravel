<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Module</th>
          <th class="dtheader">Code</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Title</th>
          <th class="dtheader">Position</th>
          <th class="dtheader">Level</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($signatories as $signatory)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $signatory->id }}">
          </td>
          <td>
            {{ class_basename($signatory->signatoryable?->getMorphClass()) }}
          </td>
          <td>
            {{ $signatory->signatoryable?->code }}
          </td>
          <td>
            {{ $signatory->name }}
          </td>
          <td>{{ $signatory->title }}</td>
          <td>{{ $signatory->position }}</td>
          <td>{{ $signatory->level }}</td>
          <td class="text-center">{{ date('M j, Y H:m A', strtotime($signatory->created_at)) }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $signatory->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('core.signatories.destroy', $signatory->id) }}"><i class="ti ti-trash"></i>
              </a>
            </span>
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
      {!! $signatories->render() !!}
    </div>
</div>

