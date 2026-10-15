<table id="{{ $tableId }}" class="table card-table table-vcenter text-nowrap datatable">
  <thead>
    <tr>
      <th class="w-1 dtheader sticky-check"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
      <th class="dtheader sticky-code">Code</th>
      <th class="dtheader">Vendor</th>
      <th class="dtheader">Type</th>
      <th class="dtheader">ATC</th>
      <th class="dtheader">Date</th>
      <th class="dtheader text-end">Total Amount</th>
    </tr>
  </thead>
  <tbody>
    @include('bir-forms._partials.form-2307-rows', [
      'items' => $items,
      'moved' => $moved ?? false,
    ])
  </tbody>
</table>
