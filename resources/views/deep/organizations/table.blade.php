<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Code</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Type</th>
          <th class="dtheader">industry</th>
          <th class="dtheader">Status</th>
          <th class="dtheader text-center">Icon Logo</th>
          <th class="dtheader">Platforms</th>
          <th class="dtheader text-center">Users</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($organizations as $organization)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $organization->id }}">
          </td>
          <td>{{ $organization->code }}</td>
          <td class="text-primary">
            <a href="{{ route('deep.organizations.show', encrypt($organization->code)) }}">{{ $organization->name }}</a>
          </td>
          <td>
            {{ ucfirst($organization->type) }}
          </td>
          <td>
            {{ ucfirst($organization->industry->name ?? '') }}
          </td>
          <td>
            {{ ucfirst($organization->status) }}
          </td>
          <td class="text-center">
            @if($organization->uuid && $organization->icon_logo)
              <span class="avatar avatar" style="background-image: url(
                {{ getSftpStaticFile($organization->icon_logo) }})">
              </span>
            @else
              <span class="avatar avatar" style="background-image: url({{ asset('/doi/assets/branding/maxima-icon.png') }})">
              </span>
            @endif
          </td>
          <td>
            @foreach($organization->platforms as $platform)
              <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                {{ $platform->name }}
              </span>
            @endforeach
          </td>
          <td class="text-center">{{ $organization->users()->count() }}</td>
          <td class="text-center">{{ date('M j, Y h:i A', strtotime($organization->created_at)) }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $organization->id }}" data-bs-toggle="offcanvas" href="#add-org" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit text-decoration-none"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('deep.organizations.destroy', $organization->id) }}"><i class="ti ti-trash text-decoration-none"></i>
              </a>
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical text-decoration-none"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" {{ route('deep.organizations.show', $organization->code) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
              <li class="mt-0 mb-0">
                <hr class="dropdown-divider">
              </li>
              <li>
                @if(!$organization->profile)
                <a class="dropdown-item profile-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-profile" data-id="{{ encrypt($organization->code) }}">
                  Org Profile
                </a>
                @else
                <a class="dropdown-item profile-update-record" href="javascript:void(0);" data-bs-toggle="modal"
                data-bs-target="#entity-profile"
                data-cipher="{{ encrypt($organization->code) }}"
                data-id="{{ $organization->profile->id }}">
                  Org Profile
                </a>
                @endif
              </li>
              <li class="mt-0 mb-0">
                <hr class="dropdown-divider">
              </li>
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
          <td colspan="10" class="text-center">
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
      {!! $organizations->render() !!}
    </div>
</div>

