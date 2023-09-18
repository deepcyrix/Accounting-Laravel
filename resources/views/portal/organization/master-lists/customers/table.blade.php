<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Code</th>
          <th class="dtheader">Company</th>
          <th class="dtheader">First Name</th>
          <th class="dtheader">Middle Name</th>
          <th class="dtheader">Last Name</th>
          <th class="dtheader">Email</th>
          <th class="dtheader">TIN</th>
          <th class="dtheader">Contact</th>
          <th class="dtheader">Address</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($customers as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td>
            <a href="{{ route('portal.customers.show', vaultin($record->code)) }}">
              {{ $record->code }}
            </a>
          </td>
          <td>{{ $record->company_name }}</td>
          <td>{{ $record->first_name }}</td>
          <td>{{ $record->middle_name }}</td>
          <td>{{ $record->last_name }}</td>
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
            <a href="{{ route('core.addresses.book' , [ 'model'=> class_basename($record) ,'id'=> vaultin($record->code)]) }}">
              <i class="ti ti-address-book"></i>
            </a>
          </td>
          <td class="text-center">{{ $record->created_at->diffForHumans() }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record update-customer" data-id="{{ $record->id }}" data-bs-toggle="modal" data-bs-target="#modal-create"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.customers.destroy', $record->id) }}"><i class="ti ti-trash"></i>
              </a>
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center">
            <div class="empty">
              <div class="mb-3">
                <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
              </div>
              <p class="empty-title">No results found</p>
              <p class="empty-subtitle text-muted">
                Try adjusting your search or filter to find what you're looking for.
              </p>
            </div>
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

