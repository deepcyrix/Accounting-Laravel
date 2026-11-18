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
        @forelse ($receipts as $item)
        <tr>
          <td class="text-primary">
            <a class="show-record" href="{{ route('portal.backoffice.acknowledgement-receipts.alter', encrypt($item->code)) }}">{{ $item->code }}</a>
          </td>
          <td class="text-start">
            @switch($item->currentStatus()?->name)
              @case('Draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('Pending')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Pending</span>
                @break
              @case('Received')
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Received</span>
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
                  <a class="dropdown-item text-decoration-none" href="{{ route('portal.backoffice.acknowledgement-receipts.alter', encrypt($item->code)) }}">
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
    {!! $receipts->render() !!}
  </div>
</div>
