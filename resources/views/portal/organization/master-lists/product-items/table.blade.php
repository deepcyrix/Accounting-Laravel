<style>
  .table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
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
  <div class="table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all productItems">@sortablelink('code')</th>
          <th class="dtheader">@sortablelink('name')</th>
          {{-- <th class="dtheader">Category</th> --}}
          <th class="dtheader text-end">@sortablelink('currency')</th>
          <th class="dtheader text-end">@sortablelink('amount')</th>
          <th class="dtheader">@sortablelink('unit')</th>
          <th class="dtheader">@sortablelink('quantity')</th>
          <th class="dtheader">@sortablelink('kind')</th>
          <th class="dtheader">@sortablelink('vat_type', 'VAT Type')</th>
          {{-- <th class="dtheader">Availability</th> --}}
          <th class="dtheader">@sortablelink('description')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($productItems as $item)
        <tr>
          <td>
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
            <a href="#">
              {{ $item->code }}
            </a>
          </td>
          <td>{{ $item->name }}</td>
          <td style="max-width: 50px;" class="text-end">
            {{ $item->moneyable?->iso_code ?? 'PHP' }}
          </td>
          <td class="text-end">{{ accting_format($item->amount, getDocSymbol($item)) }}</td>
          <td>{{ strtoupper($item->unit) }}</td>
          <td class="text-end">{{ remDec($item->duration) }}</td>
          <td>{{ $item->kind == 'exvat'? 'Ex VAT': 'Inc VAT' }}</td>
          <td>{{ $item->vat_type == 'VATable'? 'VAT Sales': $item->vat_type }}</td>
          <td class="text-wrap">{{ $item->description }}</td>
          <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
          <td class="text-end">
            <span class="text-nowrap">
              @can('update product-items')
                <a class="me-1 update-product text-decoration-none" id="item-edit" data-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#modal-edit-product"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @cannot('update product-items')
                <a style="cursor:not-allowed;"  class="me-1 update-product text-muted" id="item-edit"><i class="ti ti-edit"></i>
                </a>
              @endcannot
              @can('delete product-items')
                <a href="javascript:void(0);" class="text-decoration-none text-hover" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.product-items.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                </a>
              @endcan
              @cannot('delete product-items')
                <a style="cursor:not-allowed;" class="text-muted"><i class="ti ti-trash"></i>
                </a>
              @endcannot
            </span>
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
      {!! $productItems->render() !!}
    </div>
</div>

