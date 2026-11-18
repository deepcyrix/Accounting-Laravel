<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader">Code</th>
          <th class="dtheader">Status</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($advances as $item)
        <tr>
          <td class="text-primary">
            <a class="show-record" href="{{ route('portal.backoffice.project-cash-advances.alter', encrypt($item->code)) }}">{{ $item->code }}</a>
          </td>
          <td class="text-start">
            @switch($item->latestStatus?->name)
              @case('draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('review')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                @break
              @case('submitted')
                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">For Approval</span>
                @break
              @case('uploaded')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Approved</span>
                @break
              @case('post-liquidated')
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Post-Liquidated</span>
                @break
              @case('liquidated')
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Liquidated</span>
                @break
              @case('approved')
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Closed</span>
                @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          <td class="text-end">
            @if(!$item->deleted_at)
            <span class="d-inline-block dropdown">
              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item text-decoration-none" href="{{ route('portal.backoffice.project-cash-advances.alter', encrypt($item->code)) }}">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
              </ul>
            </span>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="3" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-3">
    {!! $advances->render() !!}
  </div>
</div>
