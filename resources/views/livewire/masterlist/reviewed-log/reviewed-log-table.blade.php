<div>
    <!-- Filter Section -->
    <form wire:submit.prevent="filter" class="row align-items-end mb-4">
        <div class="col-md-4">
            <label class="form-label">Select Module</label>
            <select class="form-select" wire:model="selectedModule">
                <option value="">All Modules</option>
                @foreach ($modules as $module)
                    <option value="{{ $module['model'] }}">
                        {{ $module['label'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">From Date</label>
            <input type="date" class="form-control" wire:model.live="startDate" wire:change="resetEndDate">
        </div>

        <div class="col-md-3">
            <label class="form-label">To Date</label>
            <input
                type="date"
                class="form-control"
                wire:model.live="endDate"
                min="{{ $startDate }}"
            >
        </div>

        <div class="col-md-2 text-end">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    {{-- Loading Indicator --}}
    <div class="d-flex justify-content-center align-items-center">
        <div class="text-center" wire:loading>
            <div class="spinner-grow text-blue" role="status"></div><br>
            <span>Loading..</span>
        </div>
    </div>

    <!-- Review Summary Table Start -->
    <div class="table-responsive" wire:loading.remove>
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th class="dtheader">Review ID</th> <!-- Changed from Approval ID to Review ID -->
                    <th class="dtheader">Module</th>
                    <th class="dtheader">Module ID</th>
                    <th class="dtheader">Amount</th>
                    <th class="dtheader">Review Date</th> <!-- Changed from Approval Date to Review Date -->
                    <th class="dtheader">Reviewed By</th> <!-- Changed from Approved By to Reviewed By -->
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $record)
                    <tr>
                        <!-- Review ID -->
                        <td>{{ $record->code }}</td>
                        <!-- Module -->
                        <td>{{ $record->module }}</td>
                        <!-- Module ID -->
                        <td>
                            <a href="{{ $record->url }}" target="_blank">
                                {{ $record->module_code }}
                            </a>
                        </td>
                        <!-- Amount -->
                        <td>
                            {{ $record->amount }}
                        </td>
                        <!-- Review Date -->
                        <td>
                            {{ $record->review_date }}
                        </td>
                        <!-- Reviewed By -->
                        <td>
                            @if ($record->reviewed_by == "Missing User" || $record->reviewed_by == "Deleted User")
                                <span class="text-warning">
                                    <i class="ti ti-alert-triangle"></i>
                                    {{ $record->reviewed_by }}
                                </span>
                            @else
                                {{ $record->reviewed_by }}
                                @if($view_type == 'organization_based' && $record->reviewed_by_id == auser()->id)
                                    <span class="badge bg-info ms-1">You</span>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            @include('_partials.empty-state')
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $records->links(data: ['scrollTo' => false]) }}
        </div>
    </div>
    <!-- Review Summary Table End -->
</div>
