<div>
  <ul class="nav nav-tabs-primary tabs-line px-2" data-bs-toggle="tabs">
    <li class="nav-item ">
      <a href="#tab-tranx" 
        class="nav-link 
          {{ $activeTab == 'transaction_details_form_tab' ? 'active' : '' }}
        " 
        data-bs-toggle="tab"
        >
        Transaction Details
      </a>
    </li>
    <li class="nav-item">
      <a href="#tab-recon" 
        class="nav-link
        {{ $activeTab == 'transaction_recon_details_tab' ? 'active' : '' }}
        " 
        data-bs-toggle="tab"
        
        >
        Recon Details
      </a>
    </li>
    <li class="nav-item">
      <a href="#tab-logs" 
        class="nav-link" 
        data-bs-toggle="tab"
        >
        Activity Logs
      </a>
    </li>
  </ul>
  <div class="card-body p-0">
    <div class="tab-content">
      <div class="tab-pane {{ $activeTab == 'transaction_details_form_tab' ? 'active' : '' }} p-3 bg-white" id="tab-tranx">
        @livewire('banking.transaction-details-form', ['bankAcct' => $bankAcct])
      </div>
      <div class="tab-pane {{ $activeTab == 'transaction_recon_details_tab' ? 'active' : '' }}" id="tab-recon">
        @livewire('banking.transaction-recon-details', ['bankAcct' => $bankAcct])
      </div>
      <div class="tab-pane p-3 {{ $activeTab == 'transaction_activity_log_tab' ? 'active' : '' }}" id="tab-logs">
        @livewire('banking.transaction-activity-log', ['bankAcct' => $bankAcct])
      </div>
    </div>
  </div>
</div>
