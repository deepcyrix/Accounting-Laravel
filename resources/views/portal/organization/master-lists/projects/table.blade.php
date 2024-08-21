<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code')</th>
          <th class="dtheader">@sortablelink('name', 'Project Name')</th>
          <th class="dtheader text-end">@sortablelink('currency')</th>
          <th class="dtheader text-end">@sortablelink('amount', 'Contract Price')</th>
          <th class="dtheader">Customer</th>
          <th class="dtheader">Vendors</th>
          <th class="dtheader">@sortablelink('status')</th>
          <th class="dtheader">@sortablelink('remarks')</th>
          <th class="dtheader">Active Status</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($projects as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td>
            <a href="{{ route('portal.projects.show', encrypt($record->code)) }}">
              {{ $record->code }}
            </a>
          </td>
          <td>{{ $record->name }}</td>
          <td style="max-width: 50px;" class="text-end">
            {{ $item->moneyable?->iso_code ?? 'PHP' }}
          </td>
          <td class="text-end">{{ decimy($record->amount) }}</td>
          <td>{{ $record->customer?->entry }}</td>
          <td>
            @foreach($record->vendors as $vendor)
              <div class="badge bg-primary">{{ $vendor->entry }}</div>
              {{-- @if(!$loop->last),@endif --}}
            @endforeach
          </td>
          <td>{{ kebabToWords($record->status) }}</td>
          <td>{{ $record->remarks }}</td>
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
              @can('update projects')
                <a class="me-1 project-edit text-decoration-none cursor-pointer" id="project-edit" data-id="{{ $record->id }}" data-cipher="{{ encrypt($record->code) }}" data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @cannot('update projects')
                <a class="me-1 project-edit disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
              @endcannot
              @can('delete projects')
              @if(
                    ($record->salesOrders && $record->salesOrders->isNotEmpty()) ||
                    ($record->invoices && $record->invoices->isNotEmpty()) ||
                    ($record->projects && $record->projects->isNotEmpty()) ||
                    ($record->vendors && $record->vendors->isNotEmpty()) ||
                    ($record->serviceItems && $record->serviceItems->isNotEmpty()) ||
                    ($record->terms && $record->terms->isNotEmpty()) ||
                    ($record->files && $record->files->isNotEmpty()) ||
                    ($record->paymentRequests && $record->paymentRequests->isNotEmpty()) ||
                    ($record->otherInflows && $record->otherInflows->isNotEmpty()) ||
                    ($record->budgetAllocations && $record->budgetAllocations->isNotEmpty()) ||
                    $record->arc !== null || 
                    $record->hasFormFile()
                )
                  @if($record->is_active)
                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Deactivate this record.">
                      <a class="text-decoration-none text-hover cursor-pointer text-danger" 
                          data-bs-toggle="modal" 
                          data-bs-target="#entity-deactivate"
                          data-url="{{ route('portal.projects.deactivate', encrypt($record->id)) }}"
                          >
                          <i class="ti ti-plug-off"></i>
                      </a>
                    </span>
                  @else
                  <span data-bs-toggle="tooltip" data-bs-placement="top" title="Activate this record.">
                    <a class="text-decoration-none text-hover cursor-pointer text-success" 
                        data-bs-toggle="modal" 
                        data-bs-target="#entity-activate"
                        data-url="{{ route('portal.projects.activate', encrypt($record->id)) }}"
                        >
                        <i class="ti ti-plug"></i>
                    </a>
                  </span>
                  @endif
                @else
                  <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.projects.destroy', $record->id) }}"><i class="ti ti-trash"></i>
                  </a>
                @endif
              @endcan
              @cannot('delete projects')
                <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
              @endcannot
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="11" class="text-center">
            @include('_partials.empty-with-add')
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

