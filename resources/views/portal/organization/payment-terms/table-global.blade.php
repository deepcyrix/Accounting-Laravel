<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          {{-- <th class="dtheader">Code</th> --}}
          <th class="dtheader">Term Name</th>
          <th class="dtheader">Number in Days</th>
          <th class="dtheader">Set as Global</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($paymentTerms as $paymentTerm)
        <tr>
          {{-- Checkbox --}}
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $paymentTerm->id }}"></td>
          {{-- <td>{{ $paymentTerm->code }}</td> --}}
          {{-- Term Name --}}
          <td>{{-- {{ $paymentTerm->name }} --}}
            {{ $paymentTerm->name }}
          </td>
          {{-- Number in Days --}}
          <td>{{ $paymentTerm->number_in_days }}</td>
          {{-- Set as Global --}}
          <td>
            <label class="form-check form-switch">
              <input class="form-check-input" type="checkbox" {{-- checked --}}
              {{ $paymentTerm->is_global == true ? 'checked' : '' }}
              disabled>
              <span class="form-check-label">Yes</span>
            </label>
          </td>
          {{-- Created At --}}
          <td class="text-center">{{ date('M j, Y h:i A', strtotime($paymentTerm->created_at)) }}</td>
          {{-- Actions --}}
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $paymentTerm->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i></a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.organization.payment-terms.destroy', $paymentTerm->id) }}"><i class="ti ti-trash"></i></a>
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
    {!! $paymentTerms->render() !!}
  </div>
</div>
