<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all serviceItems"></th>
          <th class="dtheader">@sortablelink('code')</th>
          <th class="dtheader">@sortablelink('name')</th>
          {{-- <th class="dtheader">Category</th> --}}
          <th class="dtheader text-end">@sortablelink('currency')</th>
          <th class="dtheader text-end">@sortablelink('amount')</th>
          <th class="dtheader">@sortablelink('unit')</th>
          <th class="dtheader">@sortablelink('duration')</th>
          <th class="dtheader">@sortablelink('kind')</th>
          <th class="dtheader">@sortablelink('vat_type', 'VAT Type')</th>
          {{-- <th class="dtheader">Availability</th> --}}
          <th class="dtheader">@sortablelink('description')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($serviceItems as $item)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
          </td>
          <td>
            <a href="#">
              {{ $item->code }}
            </a>
          </td>
          <td>{{ $item->name }}</td>
          <td style="max-width: 50px;" class="text-end">
            {{ $item->moneyable?->iso_code ?? 'PHP' }}
          </td>
          <td class="text-end">{{ accting_format($item->amount, getDocSymbol($item)) }}</td>
          <td>{{ $item->unit }}</td>
          <td class="text-end">{{ $item->duration }}</td>
          <td>{{ $item->kind == 'exvat'? 'Ex VAT': 'Inc VAT' }}</td>
          <td>{{ $item->vat_type }}</td>
          <td>{{ $item->description }}</td>
          <td>{{ date('M j, Y h:m A', strtotime($item->created_at)) }}</td>
          <td class="text-end">
            <span class="text-nowrap">
              @can('update service-items')
                <a class="me-1 update-service" id="item-edit" data-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#modal-edit-service"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @cannot('update service-items')
                <a style="cursor:not-allowed;"  class="me-1 update-service text-muted" id="item-edit"><i class="ti ti-edit"></i>
                </a>
              @endcannot
              @can('delete service-items')
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.service-items.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                </a>
              @endcan
              @cannot('delete service-items')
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
      {!! $serviceItems->render() !!}
    </div>
</div>

