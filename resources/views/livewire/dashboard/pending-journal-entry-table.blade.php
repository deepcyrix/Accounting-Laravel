<div>
  
  <div class="col-12 mt-3">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Pending Journal Entries</h3>
      </div>

      <div class="table-responsive">
        <table class="table card-table table-hover table-vcenter text-nowrap datatable">
          <thead>
            <tr>
              <th class="dtheader">JEID</th>
              <th class="dtheader">Transaction Date</th>
              <th class="dtheader">Description</th>
              <th class="dtheader">Status</th>
              <th class="dtheader">Review Status</th>
              <th class="dtheader">Debit</th>
              <th class="dtheader">Credit</th>
              {{-- <th class="dtheader">Action</th> --}}
            </tr>
          </thead>
          <tbody>
            @forelse ($journalEntries as $entry)
              <tr>
                <!-- JEID -->
                <td>
                  <a 
                    href="{{ $entry->route_jeid_link }}"
                  >
                  {{ $entry->code }}
                  </a>
                </td>
                <!-- Transaction Date -->
                <td>
                  {{ date('F d, Y', strtotime($entry->journal_date)) }}
                </td>
                <!-- Description -->
                <td>
                  {!!  nl2br($entry->description) !!}
                </td>
                <!-- Status -->
                <td>
                  @switch($entry->latestStatus->name)
                    @case('Draft')
                      <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                      @break
                    @case('For Review')
                      <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                      @break
                    @case('For Posting')
                      <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Posting</span>
                      @break
                    @case('Posted')
                      <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Posted</span>
                      @break
                    @break
                    @default
                      <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                  @endswitch
                </td>
                <!-- Review Status -->
                <td>
                  @if ($entry->allReviewersApproved() == true)
                    <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Approved</span>
                  @elseif ($entry->allReviewersApproved() == false && $entry->getReviewers()->count() > 0)
                    <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Request Revision</span>
                  @else
                    <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">No reviews yet</span>
                  @endif
                </td>
                <!-- Debit -->
                <td>
                  {{ moneyFormat(value: $entry->debit_amount, isDecimal:true) }}
                </td>
                <!-- Credit -->
                <td>
                  {{ moneyFormat(value: $entry->credit_amount, isDecimal:true) }}
                </td>
                <!-- Action -->
                {{-- <td></td> --}}
              </tr>
            @empty
              <tr>
                <td colspan="10">
                  @include('_partials.empty-state')
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Pagination Links --}}
      <div class="mt-3 mx-3">
        {!! $journalEntries->links(data: ['scrollTo' => false]) !!} 
      </div>
      {{-- <div class="card-footer text-end">
        <a href="#" class="btn btn-light">View All</a>
      </div> --}}
    </div>
  </div>

</div>
