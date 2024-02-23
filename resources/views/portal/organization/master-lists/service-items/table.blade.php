<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all serviceItems"></th>
          <th class="dtheader">@sortablelink('code')<x-sorter /></th>
          <th class="dtheader">@sortablelink('name')<x-sorter /></th>
          {{-- <th class="dtheader">Category</th> --}}
          <th class="dtheader text-end">@sortablelink('amount')<x-sorter /></th>
          <th class="dtheader">@sortablelink('unit')<x-sorter /></th>
          <th class="dtheader text-end">@sortablelink('duration')<x-sorter /></th>
          <th class="dtheader">@sortablelink('kind')<x-sorter /></th>
          <th class="dtheader">@sortablelink('vat_type', 'VAT Type')<x-sorter /></th>
          {{-- <th class="dtheader">Availability</th> --}}
          <th class="dtheader">@sortablelink('description')<x-sorter /></th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')<x-sorter /></th>
          <th class="dtheader text-center">Actions</th>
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
          {{-- <td>{{ $item->category }}</td> --}}
          <td class="text-end">{{ monefy($item->amount) }}</td>
          <td>{{ $item->unit }}</td>
          <td class="text-end">{{ $item->duration }}</td>
          <td>{{ $item->kind == 'exvat'? 'Ex VAT': 'Inc VAT' }}</td>
          <td>{{ $item->vat_type }}</td>
          {{-- <td>{{ $item->availability }}</td> --}}
          <td>{{ $item->description }}</td>
          <td class="text-center">{{ $item->created_at?->diffForHumans() }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              @can('update service-items')
                <a class="me-1 update-service" id="item-edit" data-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#modal-edit-service"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @can('delete service-items')
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.service-items.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                </a>
              @endcan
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

