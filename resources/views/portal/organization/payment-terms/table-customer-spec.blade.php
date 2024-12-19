<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          {{-- <th class="dtheader">Code</th> --}}
          <th class="dtheader">Customer</th>
          <th class="dtheader">Term Name</th>
          <th class="dtheader">Number in Days</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($customers as $customer)
        <tr>
          {{-- Checkbox --}}
          <td>
            <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $customer->id }}">
          </td>
          {{-- Customer Name --}}
          <td>{{ $customer->entry }}</td>
          {{-- Term Name --}}
          <td>
            {{-- NET60 --}}
            {{ $customer->paymentTerm->name }}
          </td>
          {{-- Number in Days --}}
          <td>
            {{ $customer->paymentTerm->number_in_days }}
          </td>
          {{-- Created At --}}
          <td class="text-center">
            {{ date('M j, Y h:i A', strtotime($customer->created_at)) }}
          </td>
          {{-- Actions --}}
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-assign-record" data-id="{{ $customer->id }}" data-bs-toggle="offcanvas" href="#add-custTerm" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i></a>
              {{-- <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.organization.payment-terms.destroy', $customer->id) }}"><i class="ti ti-trash"></i></a> --}}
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
              <p class="empty-subtitle text-muted">Try adjusting your search or filter to find what you're looking for.</p>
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
