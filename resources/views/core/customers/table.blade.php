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
          <th class="dtheader">Organization</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($entries as $entry)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $entry->id }}">
          </td>
          <td>{{ $entry->code }}</td>
          <td>{{ $entry->company_name }}</td>
          <td>{{ $entry->first_name }}</td>
          <td>{{ $entry->middle_name }}</td>
          <td>{{ $entry->last_name }}</td>
          <td>{{ $entry->email }}</td>
          <td>{{ $entry->tin }}</td>
          <td>{{ $entry->contact_num }}</td>
          <td>
            @if($entry->activeAddress())
              <span class="badge badge-pill bg-blue text-capitalize">
                {{ $entry->activeAddress()->type ?? '' }}
              </span>
              <br>
            @endif

            {!! $entry->activeAddress()->entry ?? '-' !!}
            <a href="{{ route(userSide().'.addresses.book' , [ 'model'=> class_basename($entry) ,'id'=> encrypt($entry->code), 'storeurl' => true]) }}">
              <i class="ti ti-address-book"></i>
            </a>
          </td>
          <td>{{ $entry->organization?->name }}</td>
          <td class="text-center">{{ date('M j, Y h:i A', strtotime($entry->created_at)) }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $entry->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userSide().'.customers.destroy', $entry->id) }}"><i class="ti ti-trash"></i>
              </a>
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
      {!! $entries->render() !!}
    </div>
</div>

