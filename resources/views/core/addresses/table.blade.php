<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Module</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Type</th>
          <th class="dtheader">Line 1</th>
          <th class="dtheader">Line 2</th>
          <th class="dtheader">City</th>
          <th class="dtheader">Region</th>
          <th class="dtheader">Country</th>
          <th class="dtheader">Zip/Postal Code</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($addresses as $address)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $address->id }}">
          </td>
          <td>
            {{ class_basename($address->addressable->getMorphClass()) }}
          </td>
          <td>
            @if($address->addressable instanceof App\Models\User)
              {{ $address->addressable->full_name }}
            @elseif($address->addressable instanceof App\Models\Organization)
              {{ $address->addressable->name }}
            @else
              {{ $address->addressable?->entry }}
            @endif
          </td>
          <td>{{ ucfirst($address->type) }}</td>
          <td>{{ $address->line }}</td>
          <td>{{ $address->line2 }}</td>
          <td>{{ $address->city }}</td>
          <td>{{ $address->region }}</td>
          <td>{{ $address->country }}</td>
          <td>{{ $address->zip }}</td>
          <td class="text-center">{{ date('M j, Y h:i A', strtotime($address->created_at)) }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $address->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userSide().'.addresses.destroy', $address->id) }}"><i class="ti ti-trash"></i>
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
      {!! $addresses->render() !!}
    </div>
</div>

