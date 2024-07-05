<h3>Collection History</h3>
<div class="card mb-3">
  <div class="card-body">
    @if($histories->count() < 1)
      No histories found..
    @endif
    {{-- {{ dd($histories) }} --}}
    @foreach($histories as $history)
      @php
        $ptd = $invoice->histories->where('id','!=',$history->id)->sum('pivot.amount');
      @endphp
      @if($loop->first)
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1"></div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
          </div>
          <div class="col mb-1">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  <a data-bs-toggle="modal" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="{{ encrypt($history->id) }}"
                  href="#" class="heading edit-record" id="collection-edit"
                  data-ptd="{{ $ptd }}">
                    {{ $history->reference }} {{ $history->type ? '(' . parseCollectibleType($history->type) .')' : ''}}
                  </a>
                  <div class="text-alternate">{{ date('M j, Y', strtotime($history->date)) }}</div>
                  <div class="text-muted mt-1">
                    <small>Recorded {{ $history->created_at?->diffForHumans() }}</small>
                    <p class="text-muted mt-1">
                      {{ monefy($history->pivot?->amount, getDocSymbol($history->pivot)) }} : {{ $history->remarks ?? 'No remarks..' }}
                    </p>
                    @if ($history->credit != 0)
                      <p class="text-muted">
                        <b>Overpayment:</b>
                        {{ monefy($history->credit, getDocSymbol($history)) }}
                      </p>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @elseif($loop->last)
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1 position-relative justify-content-center">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-green sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
          </div>
          <div class="col">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  {{-- <a href="#" class="heading stretched-link pt-0">{{ $history->reference }}</a> --}}
                  <a data-bs-toggle="modal" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="{{ encrypt($history->id) }}"
                    href="#" class="heading edit-record" id="collection-edit"
                    data-ptd="{{ $ptd }}">
                      {{ $history->reference }} {{ $history->type ? '(' . parseCollectibleType($history->type) .')' : ''}}
                  </a>
                  <div class="text-alternate">{{ date('M j, Y', strtotime($history->date)) }}</div>
                  <div class="text-muted mt-1">
                    <small>Recorded {{ $history->created_at?->diffForHumans() }}</small>
                    <p class="text-muted mt-1">
                      {{ monefy($history->pivot?->amount, getDocSymbol($history->pivot)) }} : {{ $history->remarks ?? 'No remarks..' }}
                    </p>
                    @if ($history->credit != 0)
                      <p class="text-muted">
                        <b>Overpayment:</b>
                        {{ monefy($history->credit, getDocSymbol($history)) }}
                      </p>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @else
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1 position-relative justify-content-center">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-red sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
          </div>
          <div class="col">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  {{-- <a href="#" class="heading stretched-link">{{ $history->reference }}</a> --}}
                  <a data-bs-toggle="modal" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="{{ encrypt($history->id) }}"
                    href="#" class="heading edit-record" id="collection-edit"
                    data-ptd="{{ $ptd }}">
                      {{ $history->reference }} {{ $history->type ? '(' . parseCollectibleType($history->type) .')' : ''}}
                  </a>
                  <div class="text-alternate">{{ date('M j, Y', strtotime($history->date)) }}</div>
                  <div class="text-muted mt-1">
                    <small>Recorded {{ $history->created_at?->diffForHumans() }}</small>
                    <p class="text-muted mt-1">
                      {{ monefy($history->pivot?->amount, getDocSymbol($history->pivot)) }} : {{ $history->remarks ?? 'No remarks..' }}
                    </p>
                    @if ($history->credit != 0)
                      <p class="text-muted">
                        <b>Overpayment:</b>
                        {{ monefy($history->credit, getDocSymbol($history)) }}
                      </p>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    @endforeach
  </div>
</div>

@push('scripts')
<script>
  $(document).on('click', '.edit-record', function () {
    var id = $(this).data('id');
    var url = route('portal.collection-histories.update',id);
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Edit Collection History');

    offcanvas.attr('action', url);
    offcanvas.find('input[id=ptd]').val($(this).data('ptd'));
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('portal.collection-histories.edit', id), function (data) {
      $('input[name="date"]').val(data.date);
      $('.maskedInput').val(data.amount).trigger('input');
      $('select[name="type"]').val(data.type);
      $('input[name="reference"]').val(data.reference);
      $('textarea[name="remarks"]').val(data.remarks);
    });
  });
</script>
@endpush
