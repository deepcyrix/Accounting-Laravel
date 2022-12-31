<div class="card-header border-0">
  <h3 class="card-title"> Users Availability Status</h3>
  <div class="ms-auto lh-1">
    <div class="input-icon">
      <span class="input-icon-addon">
        <i class="ti ti-search"></i>
      </span>
      <input type="text" id="searchBar" class="form-control fs-6" placeholder="Search...">
    </div>
  </div>
</div>
<div class="px-2 pb-2">
  <div class="d-flex justify-content-between">
    <div>
      <button class="btn btn-outline-primary btn-sm" id="deepend_btn" >Deep</button>
      <button class="btn btn-outline-primary btn-sm" id="clientend_btn" >Client</button>
    </div>
  <div class="">
    <a href="#" class="me-3 link-dark fw-bold">
      <span class="badge bg-green text-center mb-1 me-2"></span>
      <span>Active</span>
    </a>
    <a href="#" class="me-3 link-dark fw-bold">
      <span class="badge bg-gray text-center mb-1 me-2"></span>
      <span>Idle</span>
    </a>
    <a href="#" class="me-3 link-dark fw-bold">
      <span class="badge bg-yellow text-center mb-1 me-2"></span>
      <span>Away</span>
    </a>
    <a href="#" class="link-dark fw-bold">
      <span class="badge bg-red text-center mb-1 me-2"></span>
      <span>Offline</span>
    </a>
  </div>
  </div>
</div>
<div class="table-responsive card-body-scrollable" style="max-height: 210px;">
  <table id="list" class="table table-vcenter card-table">
    <tbody id="deepend">
        @foreach ($deepend as $account)
          <tr>
            <td class="fw-bold">{{ $account->Fullname }}</td>
            <td class="text-muted">
              {{ $account->roles->first()->name }}
            </td>
            <td class="text-center">
              @if ($account->isOnline() == "online")
                <span class="badge bg-green align-middle"></span>
              @else
                <span class="badge bg-red align-middle"></span>
              @endif
            </td>
          </tr>
        @endforeach
    </tbody>
    <tbody id="clientend" style="display:none;">
      @foreach ($clientend as $account)
        <tr>
          <td class="fw-bold">{{ $account->Fullname }}</td>
          <td class="text-muted">
            {{ $account->roles->first()->name }}
          </td>
          <td class="text-center">
            @if ($account->isOnline() == "online")
              <span class="badge bg-green align-middle"></span>
            @else
              <span class="badge bg-red align-middle"></span>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

<script>
  $(document).ready(function(){
    $("#searchBar").on("keyup", function() {
      var value = $(this).val().toLowerCase();
      $("#list tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
      });
    });
  });
  </script>