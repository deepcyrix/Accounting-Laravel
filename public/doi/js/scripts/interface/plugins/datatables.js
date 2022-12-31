//  Datatables with Image

  $('.simple-table').DataTable( {
    dom: '<"row"<"col-12 col-md-4 d-flex justify-content-start"f><"col-12 col-md-4"l><"col-12 col-md-4 d-flex justify-content-end"<"toolbar">>>t<"row"<"col-12 col-md-6"i><"col-12 col-md-6"p>>',
    // dom: '<"top"<"row"<"col-6"<"row d-flex justify-content-between"<"col-6"f><"col-6"l>>><"col-6 d-flex justify-content-end"<"toolbar mb-0">>>>t<"bottom"ip><"clear">',
    "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]]
    } );
    var tool = `
    <ul class="list-inline mb-0">
      <li class="list-inline-item">
        <a href="#" class="btn btn-outline-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
            <path d="M16 11h6m-3 -3v6"></path>
          </svg>Onboard Client
        </a>
      </li>
      <li class="list-inline-item">
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#entity-import">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-bar-up" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <line x1="12" y1="4" x2="12" y2="14"></line>
            <line x1="12" y1="4" x2="16" y2="8"></line>
            <line x1="12" y1="4" x2="8" y2="8"></line>
            <line x1="4" y1="20" x2="20" y2="20"></line>
          </svg>Import
        </button>
      </li>
      <li class="list-inline-item">
        <span class="dropdown">
          <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-command" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
              <path d="M7 9a2 2 0 1 1 2 -2v10a2 2 0 1 1 -2 -2h10a2 2 0 1 1 -2 2v-10a2 2 0 1 1 2 2h-10"></path>
            </svg>Bulk Actions
          </button>
          <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="#">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <line x1="4" y1="7" x2="20" y2="7"></line>
                <line x1="10" y1="11" x2="10" y2="17"></line>
                <line x1="14" y1="11" x2="14" y2="17"></line>
                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
              </svg>Delete Selected
            </a>
          </div>
        </span>
      </li>
    </ul>`;
    $("div.toolbar").html(tool);
    $('div.dataTables_filter input').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-select-sm');
    $('div.dataTables_filter').addClass('dtables-length');

//  Datatables with ButtonTools 

  $('.zero-configuration').DataTable( {
    dom: '<"row"<"col-12 col-md-4 d-flex justify-content-start"f><"col-12 col-md-4"l><"col-12 col-md-4 d-flex justify-content-end"<"toolbar">>>t<"row"<"col-12 col-md-6"i><"col-12 col-md-6"p>>',
    // dom: '<"top"<"row"<"col-6"<"row d-flex justify-content-between"<"col-6"f><"col-6"l>>><"col-6 d-flex justify-content-end"<"toolbar mb-0">>>>t<"bottom"ip><"clear">',
    "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]]
    } );
    var tool = `
    <ul class="list-inline mb-0">
      <li class="list-inline-item">
        <a href="#" class="btn btn-outline-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
            <path d="M16 11h6m-3 -3v6"></path>
          </svg>Onboard Client
        </a>
      </li>
      <li class="list-inline-item">
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#entity-import">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-bar-up" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <line x1="12" y1="4" x2="12" y2="14"></line>
            <line x1="12" y1="4" x2="16" y2="8"></line>
            <line x1="12" y1="4" x2="8" y2="8"></line>
            <line x1="4" y1="20" x2="20" y2="20"></line>
          </svg>Import
        </button>
      </li>
      <li class="list-inline-item">
        <span class="dropdown">
          <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-command" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
              <path d="M7 9a2 2 0 1 1 2 -2v10a2 2 0 1 1 -2 -2h10a2 2 0 1 1 -2 2v-10a2 2 0 1 1 2 2h-10"></path>
            </svg>Bulk Actions
          </button>
          <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="#">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <line x1="4" y1="7" x2="20" y2="7"></line>
                <line x1="10" y1="11" x2="10" y2="17"></line>
                <line x1="14" y1="11" x2="14" y2="17"></line>
                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
              </svg>Delete Selected
            </a>
          </div>
        </span>
      </li>
    </ul>`;
    $("div.toolbar").html(tool);
    $('div.dataTables_filter input').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-select-sm');
    $('div.dataTables_filter').addClass('dtables-length');

    

// Datatables with RowGrouping

  let groupColumn = 2;
  let table = $('.table-group').DataTable({
    "columnDefs": [
      { "visible": false, "targets": groupColumn }
      ],
    "order": [[ groupColumn, 'asc' ]],
    "displayLength": 10,
    "drawCallback": function ( settings ) {
        var api = this.api();
        var rows = api.rows( {page:'current'} ).nodes();
        var last=null;
        console.log(  api.rows( {page:'current'} ).nodes() );
        api.column(groupColumn, {page:'current'} ).data().each( function ( group, i ) {
          if ( last !== group ) {
              $(rows).eq( i ).before(
                  '<tr class="group"><td colspan="8">'+group+'</td></tr>'
              );

              last = group;
          }
        });
    },

    dom: '<"row"<"col-12 col-md-4 d-flex justify-content-start"f><"col-12 col-md-4"l><"col-12 col-md-4 d-flex justify-content-end"<"toolbar">>>t<"row"<"col-12 col-md-6"i><"col-12 col-md-6"p>>',
      // dom: '<"top"<"row"<"col-6"<"row d-flex justify-content-between"<"col-6"f><"col-6"l>>><"col-6 d-flex justify-content-end"<"toolbar mb-0">>>>t<"bottom"ip><"clear">',
    "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]]
  });
  
  var tool = `
    <ul class="list-inline mb-0">
      <li class="list-inline-item">
        <a href="#" class="btn btn-outline-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
            <path d="M16 11h6m-3 -3v6"></path>
          </svg>Onboard Client
        </a>
      </li>
      <li class="list-inline-item">
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#entity-import">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-bar-up" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <line x1="12" y1="4" x2="12" y2="14"></line>
            <line x1="12" y1="4" x2="16" y2="8"></line>
            <line x1="12" y1="4" x2="8" y2="8"></line>
            <line x1="4" y1="20" x2="20" y2="20"></line>
          </svg>Import
        </button>
      </li>
      <li class="list-inline-item">
        <span class="dropdown">
          <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-command" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
              <path d="M7 9a2 2 0 1 1 2 -2v10a2 2 0 1 1 -2 -2h10a2 2 0 1 1 -2 2v-10a2 2 0 1 1 2 2h-10"></path>
            </svg>Bulk Actions
          </button>
          <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="#">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <line x1="4" y1="7" x2="20" y2="7"></line>
                <line x1="10" y1="11" x2="10" y2="17"></line>
                <line x1="14" y1="11" x2="14" y2="17"></line>
                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
              </svg>Delete Selected
            </a>
          </div>
        </span>
      </li>
    </ul>`;
    $("div.toolbar").html(tool);
    $('div.dataTables_filter input').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-select-sm');
    $('div.dataTables_filter').addClass('dtables-length');
  
  // Order by the grouping
  $('.table-group tbody').on( 'click', 'tr.group', function () {
      var currentOrder = table.order()[0];
      if ( currentOrder[0] === groupColumn && currentOrder[1] === 'asc' ) {
          table.order( [ groupColumn, 'desc' ] ).draw();
      }
      else {
          table.order( [ groupColumn, 'asc' ] ).draw();
      }
    } );

// Datatables with RowGroupingCollapse

    var collapsedGroups = {};
    var table2 = $('#example').DataTable({
    order: [[2, 'asc']],
    startClassName: 'group-start',
    rowGroup: {
        // Uses the 'row group' plugin
        dataSrc: 2,
        startRender: function (rows, group) {
            var collapsed = !!collapsedGroups[group];

            rows.nodes().each(function (r) {
                r.style.display = collapsed ? 'none' : '';
            });    

            // Add category name to the <tr>. NOTE: Hardcoded colspan
            return $('<tr/>')
                .append('<td colspan="9">' + group + ' (' + rows.count() + ')</td>')
                .attr('data-name', group)
                .toggleClass('collapsed', collapsed);
        }
    },
    dom: '<"row"<"col-12 col-md-4 d-flex justify-content-start"f><"col-12 col-md-4"l><"col-12 col-md-4 d-flex justify-content-end"<"toolbar">>>t<"row"<"col-12 col-md-6"i><"col-12 col-md-6"p>>',
      // dom: '<"top"<"row"<"col-6"<"row d-flex justify-content-between"<"col-6"f><"col-6"l>>><"col-6 d-flex justify-content-end"<"toolbar mb-0">>>>t<"bottom"ip><"clear">',
    "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]]
    });

    var tool = `
    <ul class="list-inline mb-0">
      <li class="list-inline-item">
        <a href="#" class="btn btn-outline-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
            <path d="M16 11h6m-3 -3v6"></path>
          </svg>Onboard Client
        </a>
      </li>
      <li class="list-inline-item">
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#entity-import">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-bar-up" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <line x1="12" y1="4" x2="12" y2="14"></line>
            <line x1="12" y1="4" x2="16" y2="8"></line>
            <line x1="12" y1="4" x2="8" y2="8"></line>
            <line x1="4" y1="20" x2="20" y2="20"></line>
          </svg>Import
        </button>
      </li>
      <li class="list-inline-item">
        <span class="dropdown">
          <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-command" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
              <path d="M7 9a2 2 0 1 1 2 -2v10a2 2 0 1 1 -2 -2h10a2 2 0 1 1 -2 2v-10a2 2 0 1 1 2 2h-10"></path>
            </svg>Bulk Actions
          </button>
          <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="#">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <line x1="4" y1="7" x2="20" y2="7"></line>
                <line x1="10" y1="11" x2="10" y2="17"></line>
                <line x1="14" y1="11" x2="14" y2="17"></line>
                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
              </svg>Delete Selected
            </a>
          </div>
        </span>
      </li>
    </ul>`;
    $("div.toolbar").html(tool);
    $('div.dataTables_filter input').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-select-sm');
    $('div.dataTables_filter').addClass('dtables-length');
    $('#example tbody').on('click', 'tr.group-start', function () {
        var name = $(this).data('name');
        collapsedGroups[name] = !collapsedGroups[name];
        table2.draw(false);
    });   


  $("td.form-check-input").click(function () {
    $('.selected').removeClass('selected');
    $(this).find("td").addClass("selected");
  });
  $('.checkAll').change(function(e){
    $(".form-check-input").prop("checked", this.checked);
  });
