<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Date</th>
          <th class="dtheader">Conversion Amount</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader">Created At</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($conversionRates as $rate)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $rate->id }}">
          </td>
          <td>{{ date('M j, Y', strtotime($rate->date)) }}</td>
          <td>
            1 {{ $rate->targetCurrency->iso_code }} = {{ $rate->baseCurrency->iso_code }} {{ accting_format($rate->amount) }}
          </td>
          <td>{{ $rate->remarks }}</td>
          <td>{{ $rate->created_at? date('M j, Y h:i A', strtotime($rate->created_at)):'-' }}</td>
          <td class="text-end">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $rate->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.conversion-rates.destroy', $rate->id) }}"><i class="ti ti-trash"></i>
              </a>
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $conversionRates->render() !!}
    </div>
</div>

