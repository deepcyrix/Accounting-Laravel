<div>
  <!-- Filter Section -->
  <form wire:submit.prevent="filter('{{ $table_type }}')" class="row align-items-end mb-4">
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
      <input type="date" class="form-control" wire:model="startDate" wire:change="resetEndDate">
    </div>
  
    <div class="col-md-3">
      <label class="form-label">To Date</label>
      <input 
        type="date" 
        class="form-control" 
        wire:model="endDate" 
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
  <!-- Approval Summary Table Start -->
  <div class="table-responsive" wire:loading.remove>
    <table class="table table-hover table-bordered">
      <thead>
        <tr>
          <th class="dtheader">Approval ID</th>
          <th class="dtheader">Module</th>
          <th class="dtheader">Module ID</th>
          <th class="dtheader">Amount</th>
          <th class="dtheader">Approval Date</th>
          <th class="dtheader">Approved By</th>
          <th class="dtheader">Remarks</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($records as $record)
          <tr>
            <!-- Approval ID -->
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
            <!-- Approval Date -->
            <td>
              {{ $record->approved_date }}
            </td>
            <!-- Approved By -->
            <td>
              @if ($record->approved_by == "Missing User")
                <span class="text-warning">
                  <i class="ti ti-alert-triangle"></i>
                  {{ $record->approved_by }}
                </span>
              @else
                {{ $record->approved_by }}
              @endif
            </td>
            <!-- Remarks -->
            <td class="text-wrap" style="max-width: 300px;">
              {{ $record->remarks }}
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="12">
              @include('_partials.empty-state')
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
    {!! $records->links(data: ['scrollTo' => false]) !!}            
  </div>
  <!-- Approval Summary Table End -->
</div>
