<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Code</th>
          <th class="dtheader">Project Name</th>
          <th class="dtheader">Customer</th>
          <th class="dtheader">Contract Date</th>
          <th class="dtheader text-end">Contract Price</th>
          <th class="dtheader">Project Location</th>
          <th class="dtheader">Project Type</th>
          <th class="dtheader">Project Lead</th>
          {{-- <th class="dtheader">Start</th>
          <th class="dtheader">Due</th>
          <th class="dtheader">Organization</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Remarks</th> --}}
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
          </td>
          <td>
            <a href="">PRJ2023000001</a>
          </td>
          <td>Project SNRG</td>
          <td>Citihomes Builder & Development Inc.</td>
          <td>Jul 30, 2023</td>
          <td class="text-end">₱71,523,200.00</td>        
          <td>Brgy. Malainen Bago, Naic, Cavite</td>
          <td>Industrial</td>
          <td>Cyrix Joshua Corpuz</td>
          <td>Nov 29, 2023</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 project-edit" id="project-edit" data-id="{{-- {{ $record->id }} --}}" data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{-- {{ route('portal.projects.destroy', $record->id) }} --}}"><i class="ti ti-trash"></i>
              </a>
            </span>
          </td>
        </tr>
        {{-- @empty
        <tr>
          <td colspan="10" class="text-center">
            @include('_partials.empty-table')
          </td>
        </tr>
        @endforelse --}}
      </tbody>
      {{-- <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Code</th>
          <th class="dtheader">Name</th>
          <th class="dtheader text-end">Amount</th>
          <th class="dtheader">Start</th>
          <th class="dtheader">Due</th>
          <th class="dtheader">Organization</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead> --}}
      <tbody id="entitybody">
        @forelse ($projects as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td>
            <a href="{{ route('portal.projects.show', vaultin($record->code)) }}">
              {{ $record->code }}
            </a>
          </td>
          <td>{{ $record->name }}</td>
          <td class="text-end">{{ monefy($record->amount) }}</td>
          <td>{{ date('d-M-y', strtotime($record->start)) ?? '' }}</td>
          <td>{{ date('d-M-y', strtotime($record->due)) ?? '' }}</td>
          <td>{{ $record->organization?->name }}</td>
          <td>{{ $record->status }}</td>
          <td>{{ $record->remarks }}</td>
          <td class="text-center">{{ $record->created_at->diffForHumans() }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 project-edit" id="project-edit" data-id="{{ $record->id }}" data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.projects.destroy', $record->id) }}"><i class="ti ti-trash"></i>
              </a>
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" class="text-center">
            @include('_partials.empty-table')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $projects->render() !!}
    </div>
</div>

