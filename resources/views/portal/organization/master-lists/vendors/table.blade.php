<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code')</th>
          <th class="dtheader">@sortablelink('type')</th>
          <th class="dtheader">Entry</th>
          <th class="dtheader">@sortablelink('email')</th>
          <th class="dtheader">@sortablelink('tin')</th>
          <th class="dtheader">@sortablelink('contact_num', 'Contact')</th>
          <th class="dtheader">Address</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-end">Actions</th>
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
          <td>
            <div class="text-center">
              <span class="badge badge-outline text-nowrap text-{{ $record->is_active? 'green':'muted' }} text-capitalize fw-normal fs-6">
                {{ $record->is_active? 'Active':'Deactivated' }}
              </span>
            </div>
          </td>
          <td>{{ date('M j, Y h:i A', strtotime($record->created_at)) }}</td>
          <td class="text-end">
            <span class="text-nowrap">
              @can('update vendors')
                <a class="me-1 update-record update-vendorx text-decoration-none cursor-pointer" data-id="{{ $record->id }}" data-bs-toggle="modal" data-bs-target="#modal-vendor-create"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @cannot('update vendors')
                <a class="me-1 update-record update-vendorx text-muted cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
              @endcannot
              @can('delete vendors')
                @if($record->paymentRequests->count() > 0 || $record->projects->count() > 0)
                  @if($record->is_active)
                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Deactivate this record.">
                      <a class="text-decoration-none text-hover cursor-pointer text-danger" 
                          data-bs-toggle="modal" 
                          data-bs-target="#entity-deactivate"
                          data-url="{{ route('portal.vendors.deactivate', encrypt($record->id)) }}"
                          >
                          <i class="ti ti-plug-off"></i>
                      </a>
                    </span>
                  @else
                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Activate this record.">
                      <a class="text-decoration-none text-hover cursor-pointer text-success" 
                          data-bs-toggle="modal" 
                          data-bs-target="#entity-activate"
                          data-url="{{ route('portal.vendors.activate', encrypt($record->id)) }}"
                          >
                          <i class="ti ti-plug"></i>
                      </a>
                    </span>
                  @endif
                @else
                  <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.vendors.destroy', $record->id) }}"><i class="ti ti-trash"></i>
                  </a>
                @endif
              @endcan
              @cannot('delete vendors')
                <a class="text-muted cursor-not-allowed"><i class="ti ti-trash"></i>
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
      {!! $vendors->render() !!}
    </div>
</div>

