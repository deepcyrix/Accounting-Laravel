
<style>
  #notif-main-dropdown { width: 533px}
  #notif-list { max-height: 320px }
  .list-group-item {
    background-color: #f7fafce;
  }
  .list-group-item.read {
    background: transparent;
  }
  .list-group-item:hover{
    background-color: #e4ebf5 !important;
  }
  a.notif-dropdown { padding: 3px 1px;}
  a.notif-dropdown:hover {
    background: #fff;
    padding: 4px 0px 2px;
    border: 1px solid #aec6e2;
    border-radius: 5rem;
  }
  .notif-icon { font-size: 1.17em; }
  .notif-date { font-size: 0.865em; }
</style>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Notifications</h3>
    <div class="ms-auto lh-1">
      <a href="#" class="fs-5 mark-all-read" id="mark-all-read">
        Mark all as read
      </a>
    </div>
  </div>
  <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable">
    <a href="#" target="_blank" class="list-group-item unread cursor-pointer">
      <div class="row align-items-center">
        <div class="col-auto"><span class="status-dot status-dot-animated bg-red d-block"></span></div>
        <div class="col">
          <a class="text-body text-primary fw-bold d-block text-decoration-none">Friendly Reminder: Month Ending Today - Review Transactions for Monthly Reports</a>
          <div class="d-block text-truncate mt-n1">
            Please review all transactions and ensure they are accurately recorded in preparation for the monthly reports. The month is ending today. Thank you.
          </div>
          <div class="text-muted-sub notif-date mt-2">
            Mar 19, 2024 at 03:03 PM
          </div>
        </div>
        <div class="col-auto px-0">
          <div class="dropdown">
            <a href="#" class="notif-dropdown text-decoration-none" data-bs-toggle="dropdown" tabindex="-1" aria-expanded="false">
              <i class="ti ti-dots-vertical notif-icon"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item">Mark as read</a>
            </div>
          </div>
        </div>
      </div>
    </a>
    <div class="list-group-item read cursor-pointer">
      <div class="row align-items-center">
        <div class="col-auto"><span class="ms-2"></span></div>
        <div class="col text-truncate">
          <a class="text-muted d-block fw-500 text-decoration-none">Example 2</a>
          <div class="d-block text-muted text-truncate mt-n1">
            justify-content-tblr:between ⇒ justify-content-tblr:space-between (#29734)
          </div>
          <div class="text-muted-sub notif-date mt-2">
            Mar 19, 2024 at 03:03 PM
          </div>
        </div>
        <div class="col-auto px-0">
          <div class="dropdown">
            <a href="#" class="notif-dropdown text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ti ti-dots-vertical notif-icon"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item">Mark as unread</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="list-group-item read cursor-pointer">
      <div class="row align-items-center">
        <div class="col-auto"><span class="ms-2"></span></div>
        <div class="col text-truncate">
          <a class="text-muted d-block fw-500 text-decoration-none">Import Completed</a>
          <div class="d-block text-muted text-truncate mt-n1">
            Your Import Process has been completed and 1 row im hehe
          </div>
          <div class="mt-2">
            <a href="#" target="_blank">
              Download for more information about failed rows.
            </a>
          </div>
          <div class="text-muted-sub notif-date mt-2">
            Mar 19, 2024 at 03:03 PM
          </div>
        </div>
        <div class="col-auto px-0">
          <div class="dropdown">
            <a href="#" class="notif-dropdown text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ti ti-dots-vertical notif-icon"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item">Mark as unread</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="list-group-item read cursor-pointer">
      <div class="row align-items-center">
        <div class="col-auto"><span class="ms-2"></span></div>
        <div class="col text-truncate">
          <a class="text-muted d-block fw-500 text-decoration-none">Import Completed</a>
          <div class="d-block text-muted text-truncate mt-n1">
            Your Import Process has been completed and 1 row im hehe
          </div>
          <div class="mt-2">
            <a href="#" target="_blank">
              Download for more information about failed rows.
            </a>
          </div>
          <div class="text-muted-sub notif-date mt-2">
            Mar 19, 2024 at 03:03 PM
          </div>
        </div>
        <div class="col-auto px-0">
          <div class="dropdown">
            <a href="#" class="notif-dropdown text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ti ti-dots-vertical notif-icon"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item">Mark as unread</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="list-group-item read cursor-pointer">
      <div class="row align-items-center">
        <div class="col-auto"><span class="ms-2"></span></div>
        <div class="col text-truncate">
          <a class="text-muted d-block fw-500 text-decoration-none">Import Completed</a>
          <div class="d-block text-muted text-truncate mt-n1">
            Your Import Process has been completed and 1 row im hehe
          </div>
          <div class="mt-2">
            <a href="#" target="_blank">
              Download for more information about failed rows.
            </a>
          </div>
          <div class="text-muted-sub notif-date mt-2">
            Mar 19, 2024 at 03:03 PM
          </div>
        </div>
        <div class="col-auto px-0">
          <div class="dropdown">
            <a href="#" class="notif-dropdown text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ti ti-dots-vertical notif-icon"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item">Mark as unread</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="list-group-item read cursor-pointer">
      <div class="row align-items-center">
        <div class="col-auto"><span class="ms-2"></span></div>
        <div class="col text-truncate">
          <a class="text-muted d-block fw-500 text-decoration-none">Import Completed</a>
          <div class="d-block text-muted text-truncate mt-n1">
            Your Import Process has been completed and 1 row im hehe
          </div>
          <div class="mt-2">
            <a href="#" target="_blank">
              Download for more information about failed rows.
            </a>
          </div>
          <div class="text-muted-sub notif-date mt-2">
            Mar 19, 2024 at 03:03 PM
          </div>
        </div>
        <div class="col-auto px-0">
          <div class="dropdown">
            <a href="#" class="notif-dropdown text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ti ti-dots-vertical notif-icon"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item">Mark as unread</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="card-footer d-flex justify-content-center">
    <a href="<?php echo e(route('notification')); ?>">View All Received Notification</a>
  </div>
</div><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/revamped-notif-ui.blade.php ENDPATH**/ ?>