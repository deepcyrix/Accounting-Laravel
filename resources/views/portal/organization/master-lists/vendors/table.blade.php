<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code')</th>
          <th class="dtheader">@sortablelink('type')</th>
          <th class="dtheader">Entry</th>
          {{-- <th class="dtheader">Company</th>
          <th class="dtheader">First Name</th>
          <th class="dtheader">Middle Name</th>
          <th class="dtheader">Last Name</th> --}}
          <th class="dtheader">@sortablelink('email')</th>
          <th class="dtheader">@sortablelink('tin')</th>
          <th class="dtheader">@sortablelink('contact_num', 'Contact')</th>
          <th class="dtheader">Address</th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($vendors as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td>
            <a href="{{ route('portal.vendors.show', encrypt($record->code)) }}">
              {{ $record->code }}
            </a>
          </td>
          <td>{{ $record->company_name? 'Corporate': 'Individual' }}</td>
          <td>{{ $record->entry }}</td>
          {{-- <td>{{ $record->company_name }}</td>
          <td>{{ $record->first_name }}</td>
          <td>{{ $record->middle_name }}</td>
          <td>{{ $record->last_name }}</td> --}}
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

            {!! $record->activeAddress()->entry ?? '-' !!}
            <a href="{{ route('core.addresses.book' , [ 'model'=> class_basename($record) ,'id'=> encrypt($record->code), 'storeurl' => true]) }}">
              <i class="ti ti-address-book"></i>
            </a>
          </td>
          <td class="text-center">{{ date('M j, Y h:m A', strtotime($record->created_at)) }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              @can('update vendors')
                <a class="me-1 update-record update-vendorx" data-id="{{ $record->id }}" data-bs-toggle="modal" data-bs-target="#modal-vendor-create"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @can('delete vendors')
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.vendors.destroy-vendor', $record->id) }}"><i class="ti ti-trash"></i>
                </a>
              @endcan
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
      {!! $vendors->render() !!}
    </div>
</div>

