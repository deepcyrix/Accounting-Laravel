<div class="card border-0 mb-3">
    <div class="card-header border-0">
        <h6 class="mb-0">
            <i class="ti ti-edit-circle icon"></i>
            Correction Form
        </h6>
    </div>
    <div class="card-body">
        <form action="{{ route('portal.acknowledgement-receipts.received', encrypt($receipt->code)) }}" method="POST">
          @csrf
            <!-- User Select Component -->
            <div class="mb-3">
                <label for="correctionUserId" class="form-label">Select User for Correction</label>
                @livewire('task-select', [
                    'name' => 'selectedUserId',
                    'label' => 'Receiving User',
                    'options' => $userOptions,
                    'placeholder' => 'Choose user to correct the record...',
                    'searchable' => true,
                    'clearable' => true,
                    'required' => true,
                ])
                @error('correctionUserId')
                    <div class="invalid-feedback d-block text-danger">
                        <i class="ti ti-alert-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Correction Date & Time Field -->
            <div class="mb-3">
                <label for="receivedDate" class="form-label">Correction Date & Time</label>
                <input
                    type="datetime-local"
                    class="form-control @error('receivedDate') is-invalid @enderror"
                    id="receivedDate"
                    name="receivedDate"
                    placeholder="Select date and time..."
                >
                @error('receivedDate')
                    <div class="invalid-feedback d-block">
                        <i class="ti ti-alert-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
                <small class="form-text text-muted d-block mt-1">Enter the corrected date and time for this record</small>
            </div>

            <!-- Action Buttons -->
            <div class="d-grid gap-2 d-md-flex gap-md-2">
                <button
                    type="submit"
                    class="btn btn-primary flex-grow-1"
                    wire:loading.attr="disabled"
                >
                    <i class="ti ti-check icon"></i>
                    <span>Apply Correction</span>
                </button>
            </div>

            <!-- Loading Indicator -->
            <div wire:loading.delay class="mt-3">
                <div class="alert alert-info d-flex align-items-center" role="alert">
                    <div class="spinner-border spinner-border-sm text-info me-2" role="status">
                        <span class="visually-hidden">Processing...</span>
                    </div>
                    <span>Processing correction...</span>
                </div>
            </div>

            <!-- Success Message -->
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <i class="ti ti-check-circle icon"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </form>
    </div>
</div>

@push('page-scripts')

@endpush
