<div>
  <div class="card mt-3 mb-3">
    <div class="card-header">
      <h3 class="card-title">My Journal Entries</h3>
    </div>

    <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
      <table class="table card-table table-vcenter text-nowrap">
        <thead>
          <tr>
            <th class="dtheader">JEID</th>
            <th class="dtheader">Date</th>
            <th class="dtheader">Status</th>
            <th class="dtheader">Review Status</th>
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

    <div class="mt-3 mx-3">
      {!! $journalEntries->links(data: ['scrollTo' => false]) !!} 
    </div>
  </div>
</div>
