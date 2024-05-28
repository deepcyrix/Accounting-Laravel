<style>
  .fixed-col table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
  }
  th:nth-child(1),
  td:nth-child(1) {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 10;
    border-right: 0px solid #ccd6e6;
    color: #2487c8;
    font-weight: normal;
    background: white;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
</style>
<div class="card">
  <div class="fixed-col table-responsive">
    <table class="table table-vcenter card-table">
      <thead>
        <tr>
          <th class="dtheader" style="width: 160px"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all serviceItems">@sortablelink('code')</th>
          <th class="dtheader" style="width: 160px">@sortablelink('name')</th>
          {{-- <th class="dtheader">Category</th> --}}
          <th class="dtheader text-end">@sortablelink('currency')</th>
          <th class="dtheader text-end " style="width: auto">@sortablelink('amount')</th>
          <th class="dtheader" style="width: 100px">@sortablelink('unit')</th>
          <th class="dtheader">@sortablelink('duration')</th>
          <th class="dtheader">@sortablelink('kind')</th>
          <th class="dtheader">@sortablelink('vat_type', 'VAT Type')</th>
          {{-- <th class="dtheader">Availability</th> --}}
          <th class="dtheader" style="width:260px">@sortablelink('description')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($serviceItems as $item)
        <tr>
          <td class="text-nowrap">
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
            <a href="#">
              {{ $item->code }}
            </a>
          </td>
          <td>{{ $item->name }}</td>
          <td {{-- style="max-width: 50px;" --}} class="text-end">
            {{ $item->moneyable?->iso_code ?? 'PHP' }}
          </td>
          <td class="text-end text-nowrap">{{ accting_format($item->amount, getDocSymbol($item)) }}</td>
          <td>{{ $item->unit }}</td>
          <td class="text-end">{{ $item->duration }}</td>
          <td>{{ $item->kind == 'exvat'? 'Ex VAT': 'Inc VAT' }}</td>
          <td>{{ $item->vat_type }}</td>
          <td class="text-wrap" style="width:500px !important">{{ $item->description }}</td>
          <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
          <td class="text-end">
            @can('update service-items')
              <a class="me-1 update-service text-decoration-none cursor-pointer" id="item-edit" data-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#modal-edit-service"><i class="ti ti-edit"></i>
              </a>
            @endcan
            @cannot('update service-items')
              <a class="me-1 update-service text-muted cursor-not-allowed" id="item-edit"><i class="ti ti-edit"></i>
              </a>
            @endcannot
            @can('delete service-items')
              <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.service-items.destroy', $item->id) }}"><i class="ti ti-trash"></i>
              </a>
            @endcan
            @cannot('delete service-items')
              <a class="text-muted cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
            @endcannot
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="14" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $serviceItems->render() !!}
    </div>
</div>

