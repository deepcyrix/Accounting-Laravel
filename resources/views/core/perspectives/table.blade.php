<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Description</th>
          <th class="dtheader">Main Categories</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($perspectives as $perspective)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $perspective->id }}">
          </td>
          <td>{{ $perspective->name }}</td>
          <td>{{ $perspective->description }}</td>
          <td>
            @foreach($perspective->categories as $category)
              <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                {{ $category->name }}
              </span>
            @endforeach
          </td>
          <td class="text-center">{{ date('M j, Y H:m A', strtotime($perspective->created_at)) }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $perspective->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('core.perspectives.destroy', $perspective->id) }}"><i class="ti ti-trash"></i>
              </a>
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-symlink me-1"></i>View PRF</a></li>
              <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-report me-1"></i>View Liquidation</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
            </ul>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center">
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
      {!! $perspectives->render() !!}
    </div>
</div>

