<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code', 'ID')<x-sorter /></th>
          <th class="dtheader">@sortablelink('name')<x-sorter /></th>
          <th class="dtheader">@sortablelink('position')<x-sorter /></th>
          <th class="dtheader">@sortablelink('email')<x-sorter /></th>
          <th class="dtheader">@sortablelink('contact_num', 'Contact Number')<x-sorter /></th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At') <x-sorter/></th>
          <th class="dtheader text-center">Actions</th>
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
          <td class="text-center">{{ $custodian->created_at?->diffForHumans() }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              @can('update custodians')
              <a class="me-1 update-record" data-id="{{ $custodian->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              @endcan
              @can('delete custodians')
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.custodians.destroy', $custodian->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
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
          <td colspan="8" class="text-center">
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
