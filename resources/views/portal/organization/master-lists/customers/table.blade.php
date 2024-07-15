<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code', 'ID')</th>
          <th class="dtheader">Type</th>
          <th class="dtheader">Entry</th>
          <th class="dtheader">Term</th>
          <th class="dtheader">@sortablelink('email')</th>
          <th class="dtheader">@sortablelink('tin')</th>
          <th class="dtheader">@sortablelink('contact_num', 'Contact Num')</th>
          <th class="dtheader">Address</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($customers as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td>
            <a href="{{ route('portal.customers.show', encrypt($record->code)) }}">
              {{ $record->code }}
            </a>
          </td>
          <td>{{ $record->company_name? 'Corporate': 'Individual' }}</td>
          <td>{{ $record->entry }}</td>
          <td>{{ $record->paymentTerm?->name }}</td>
          <td>{{ $record->email }}</td>
          <td>{{ $record->tin }}</td>
          <td>{{ $record->contact_num }}</td>
          <td>
            @if($record->activeAddress())
              <span class="badge badge-pill bg-blue text-capitalize">
                {{ $record->activeAddress()->type ?? '' }}
              </span>
              <br>
            @endif

            {!! $record->activeAddress()->entry ?? '' !!}
            <a class="text-decoration-none" href="{{ route(userSide().'.addresses.book' , [ 'model'=> class_basename($record) ,'id'=> encrypt($record->code), 'storeurl' => true]) }}">
              <i class="ti ti-address-book"></i>
            </a>
          </td>
          <td>{{ date('M j, Y h:i A', strtotime($record->created_at)) }}</td>
          <td class="text-end">
            <span class="text-nowrap">
              @can('update customers')
                <a class="me-1 update-record update-customerx text-decoration-none cursor-progress" data-id="{{ $record->id }}" data-bs-toggle="modal" data-bs-target="#modal-create"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @cannot('update customers')
                <a class="me-1 update-record update-customerx disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
              @endcannot
              @can('delete customers')
                <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.customers.destroy', $record->id) }}"><i class="ti ti-trash"></i>
                </a>
              @endcan
              @cannot('delete customers')
                <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
              @endcannot
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="13" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $customers->render() !!}
    </div>
</div>

