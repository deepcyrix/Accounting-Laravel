<div class="card border-0 mb-3">
    <div class="card-header border-0">
        <h6 class="mb-0">
            <i class="ti ti-check-circle icon"></i>
            Mark as Received
        </h6>
    </div>
    <div class="card-body">
        <form action="{{ route('portal.acknowledgement-receipts.received', encrypt($receipt->code)) }}" method="POST">
          @csrf
            <!-- User Select Component -->
            <div class="mb-3">
                <label for="selectedUserId" class="form-label">Select Receiving User</label>
                @livewire('task-select', [
                    'name' => 'selectedUserId',
                    'label' => 'Receiving User',
                    'options' => $userOptions,
                    'placeholder' => 'Choose user who received the document...',
                    'searchable' => true,
                    'clearable' => true,
                    'required' => true,
                ])
                @error('selectedUserId')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Received Date & Time Field -->
            <div class="mb-3">
                <label for="receivedDate" class="form-label">Received Date & Time (Optional)</label>
                <input
                    type="datetime-local"
                    class="form-control @error('receivedDate') is-invalid @enderror"
                    id="receivedDate"
                    name="receivedDate"
                    placeholder="Select received date and time..."
                >
                @error('receivedDate')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror
                <small class="form-text text-muted d-block mt-1">If left empty, current date and time will be used</small>
            </div>

            <!-- Submit Button -->
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="ti ti-check icon"></i>
                    <span>Confirm as Received</span>
                </button>
            </div>

            <!-- Loading Indicator -->
            <div wire:loading.delay class="mt-2">
                <div class="spinner-border spinner-border-sm text-success" role="status">
                    <span class="visually-hidden">Processing...</span>
                </div>
                <span class="ms-2">Processing...</span>
            </div>
        </form>
    </div>
</div>
