<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code', 'ID')</th>
          <th class="dtheader">@sortablelink('name')</th>
          <th class="dtheader">@sortablelink('position')</th>
          <th class="dtheader">@sortablelink('email')</th>
          <th class="dtheader">@sortablelink('contact_num', 'Contact Number')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At') </th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($custodians as $custodian)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $custodian->id }}">
          </td>
          <td>{{ $custodian->code }}</td>
          <td>{{ $custodian->name }}</td>
          <td>{{ $custodian->position }}</td>
          <td>{{ $custodian->email }}</td>
          <td>{{ $custodian->contact_num }}</td>
          <td>{{ date('M j, Y h:i A', strtotime($custodian->created_at)) }}
          <td>{{ $custodian->creator?->full_name }}</td>
          <td class="text-end">
            <span class="text-nowrap">
              @can('update custodians')
              <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="{{ $custodian->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              @endcan
              @cannot('update custodians')
              <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
              </a>
              @endcannot
              @can('delete custodians')
              <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.custodians.destroy', $custodian->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
              @cannot('delete custodians')
              <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              @endcannot
              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  @php
                    $modelClass = addslashes(get_class($custodian->getModel()));
                  @endphp
                  <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#entity-activity-logs"
                  onclick='handleActivityLog("{{ $modelClass }}", {{ $custodian->id }})'>
                    <i class="ti ti-notebook me-1"></i>
                    View Activity Log
                  </a>
                </li>
              </ul>
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $custodians->render() !!}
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
