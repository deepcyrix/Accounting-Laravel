<style>
  /* Basic style for the document */
  body {
      font-family: Arial, sans-serif;
  }

  .card {
      border: 1px solid #ddd;
      margin-bottom: 20px;
  }

  .table {
      width: 100%;
      border-collapse: collapse;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 8px;
      /* text-align: left; */
  }

  .table th {
      /* background-color: #f4f4f4; */
  }

  .text-center {
      text-align: center;
  }

  .text-end {
      text-align: right;
  }

  .fixed-table {
    table-layout: fixed;
    width: 100%;
  }

  .fixed-table th,
  .fixed-table td {
      vertical-align: middle;
      white-space: normal;
      word-wrap: break-word;
      overflow-wrap: break-word;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }
  .page-break {
        page-break-after: auto;
        /* page-break-before: always; */
    }
</style>

@include('reports.aging-report.ar-layout')

@foreach ($customers as $rangeIndex => $customer)
  <div class="page-break">
    {{-- <h2>{{ $requestCustomer->entry }}</h2> --}}

    @livewire('reports.collection-summary.per-customer.table', [
      'customer_id' => $customer->id,
      'organization_id' => $organization->id,
      'isPaginated' => false,
      'startDate' => $startDate,
      'endDate' => $endDate,
      'allCategoryIds' => $allCategoryIds,
      'sortBy' => request()->get('sort', 'collection_date'),
      'sortDirection' => request()->get('direction', 'asc'),
    ])
  </div>
@endforeach
