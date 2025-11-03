<div class="card">
  <div class="card-body">
    <!-- Accordion trigger and details -->
    <div class="d-flex justify-content-between">

      <div class="d-flex justify-content-center p-1">
        <div class="pe-3">
          @if ($childrens->isNotEmpty())
            <button class="accordion-button d-flex align-items-center p-0 border-0 bg-transparent shadow-none collapsed"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#collapse-{{ $chart_account->code }}"
              aria-expanded="true"
              style="box-shadow: none !important;">
            </button>
          @endif
        </div>

        <div>
          <span class="badge badge-outline text-capitalize fw-normal fs-5 text-primary">
            {{ $chart_account->label_name }}
          </span>
        </div>
      </div>
      

      <div>
        <span class="text-muted small flex-grow-1 text-center">
          {!! nl2br($chart_account->description) !!}
        </span>
      </div>

      <div>
        <!-- Dropdown inside the accordion button -->
        <div class="dropdown ms-2">
          <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="ti ti-dots-vertical icon"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-end">
            <a 
              href="#" 
              class="dropdown-item update-record"
              data-id="{{ encrypt($chart_account->id) }}"
              data-url="{{ route('portal.chart-accounts.update', encrypt($chart_account->id)) }}"
              data-bs-toggle="modal" 
              data-bs-target="#modal-coa-form"
              >
              <i class="ti ti-pencil"></i> Edit
            </a>
            <a href="#" 
              class="dropdown-item text-danger delete-btn"
              data-url="{{ route('portal.chart-accounts.destroy', encrypt($chart_account->id)) }}"
              data-bs-toggle="modal" 
              data-bs-target="#entity-delete"
              >
              <i class="ti ti-trash"></i> Delete
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>

  <div id="collapse-{{ $chart_account->code }}" class="accordion-collapse collapse">
    <div class="accordion-body pt-0">
      @if ($childrens->isNotEmpty())
        @foreach ($childrens as $child)
          @livewire('core.chart-account.masterlist.row-tree', [
            'chart_account' =>  $child,
            'level' =>  $level + 1 ,
            'key' => $child->id,
          ])
        @endforeach
      @endif
    </div>
  </div>

</div>

@push('scripts')
@endpush
