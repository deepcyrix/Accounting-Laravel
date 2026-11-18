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
        @forelse ($orders as $item)
        <tr>
          <td class="text-primary">
            <a class="show-record" href="{{ route('portal.backoffice.sales-orders.alter', encrypt($item->code)) }}">{{ $item->code }}</a>
          </td>
          <td class="text-start">
            @switch($item->currentStatus()?->name)
              @case('Draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('Sent to client')
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Sent to client</span>
                @break
              @case('Approved by client')
                <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">Approved by client</span>
                @break
              @case('With invoice')
                <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">With invoice</span>
                @break
              @case('Fulfilled')
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Fulfilled</span>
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
                  <a class="dropdown-item text-decoration-none" href="{{ route('portal.backoffice.sales-orders.alter', encrypt($item->code)) }}">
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
    {!! $orders->render() !!}
  </div>
</div>
