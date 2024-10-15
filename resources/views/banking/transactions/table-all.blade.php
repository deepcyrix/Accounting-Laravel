<div class="tab-pane active" id="tab-all-tranx">
  <div class="card mb-3">
    <div class="table-responsive">
      <table class="table table-vcenter card-table text-nowrap">
        <thead>
            <tr>
              <th id="checksort-rem" class="show-default bg-white text-primary w-1">
                <input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record">
              </th>
              <th class="show-all d-none bg-white text-primary">Bank Code</th>
              <th class="show-default bg-white text-primary">Date</th>
              <th class="show-default bg-white text-primary">Description</th>
              <th class="show-default bg-white text-primary">Reference ID</th>
              <th class="show-default text-end bg-white text-primary ">Withdrawal</th>
              <th class="show-default text-end bg-white text-primary ">Deposit</th>
              <th class="show-default text-end bg-white text-primary ">Running Balance</th>
              <th class="show-default bg-white text-primary">Remarks</th>
              <th class="show-default bg-white text-primary">Data Source</th>
              <th class="show-default bg-white text-primary">Recon Status</th>
              <th class="show-all d-none text-end bg-white text-primary ">VAT Input</th>
              <th class="show-all d-none text-end bg-white text-primary ">VAT Output</th>
              <th class="show-all d-none text-end bg-white text-primary ">Conversion Rate</th>
              <th class="show-all d-none bg-white text-primary bg-white text-primary ">Source Doc</th>
              <th class="show-all d-none bg-white text-primary ">Added At</th>
              <th class="show-all d-none bg-white text-primary ">Added By</th>
              <th class="show-all d-none bg-white text-primary " class="text-end">Action</th>
            </tr>
        </thead>
        <tbody id="entitybody">
          @forelse ($transactions as $date => $items)
            @foreach ($items as $item)
              <tr>
                {{-- Checkbox --}}
                <td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
                {{-- Bank Code --}}
                <td class="show-all d-none">
                  <a href="">
                    {{ $item->code }}
                  </a>
                </td>
                {{-- Date --}}
                <td class="show-default">
                  {{-- Sep 25, 2024 --}}
                  {{ date('M d, Y', strtotime($item->date)) }}
                </td>
                {{-- Description --}}
                <td class="show-default">
                  <a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">
                    {{ $item->desc }}
                  </a>
                </td>
                {{-- Reference ID --}}
                <td class="show-default">
                  {{ $item->remarks }}
                </td>
                {{-- Withdrawal --}}
                <td class="show-default text-end">
                  {{ $item->withdrawal !== null ? format2Dec($item->withdrawal) : '' }}
                </td>
                {{-- Deposit --}}
                <td class="show-default">
                  {{ $item->deposit !== null ? format2Dec($item->deposit) : '' }}
                </td>
                {{-- Running Balance --}}
                <td class="show-default text-end">
                  {{ $item->balance !== null ? format2Dec($item->balance) : '0.00' }}
                </td>
                {{-- Remarks --}}
                <td class="show-default">
                  {{ $item->remarks }}
                </td>
                {{-- Data Source --}}
                <td class="show-default">
                  Manual Input
                </td>
                {{-- Recon Status --}}
                <td class="show-default">
                  <a href="#" class="unrecon-entry-link text-yellow fw-500">
                    Unreconciled
                  </a>
                </td>
                {{-- VAT Input --}}
                <td class="show-all d-none text-end">
                  {{ $item->vat_input !== null ? format2Dec($item->vat_input) : '' }}
                </td>
                {{-- VAT Output --}}
                <td class="show-all d-none  text-end">
                  {{ $item->vat_output !== null ? format2Dec($item->vat_output) : '' }}
                </td>
                {{-- Conversion Rate --}}
                <td class="show-all d-none  text-end">
                  {{-- USD 62.09 --}}
                </td>
                {{-- Source Doc --}}
                <td class="show-all d-none ">
                  <a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
                    <i class="ti ti-paperclip"></i> 1
                  </a>
                </td>
                {{-- Added At --}}
                <td class="show-all d-none ">
                  {{-- Mar 2, 2024 02:13 AM --}}
                  {{ date('M d, Y h:i A', strtotime($item->created_at)) }}
                </td>
                {{-- Added By --}}
                <td class="show-all d-none ">
                  {{ $item->creator->full_name }}
                </td>
                {{-- Actions --}}
                <td class="show-all d-none ">
                  <span class="text-nowrap">
                    <a class="me-1 edit-record ">
                      <i class="ti ti-edit"></i>
                    </a>
                    <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                    {{-- <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                      <i class="ti ti-dots-vertical"></i>
                    </a> --}}
                  </span>
                </td>
              </tr>
            @endforeach
          @empty
          @endforelse
          <tr>
            <td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
            <td class="show-all d-none"><a href="">QCRB3901USD0000007</a></td>
            <td class="show-default">Sep 25, 2024</td>
            <td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Woodworks Repair</a></td>
            <td class="show-default">PC110002302-123211</td>
            <td class="show-default text-end">10,000.00</td>
            <td class="show-default"></td>
            <td class="show-default text-end">108,000,000.00</td>
            <td class="show-default">Partial payment for WOODPAL</td>
            <td class="show-default">Manual Input</td>
            <td class="show-default"><a href="#" class="unrecon-entry-link text-yellow fw-500">Unreconciled</a></td>
            <td class="show-all d-none text-end">1,000.00</td>
            <td class="show-all d-none  text-end"></td>
            <td class="show-all d-none  text-end">USD 62.09</td>
            <td class="show-all d-none ">
              <a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
                <i class="ti ti-paperclip"></i> 1
              </a>
            </td>
            <td class="show-all d-none ">Mar 2, 2024 02:13 AM</td>
            <td class="show-all d-none ">Cyrix Joshua Corpuz</td>
            <td class="show-all d-none ">
              <span class="text-nowrap">
                <a class="me-1 edit-record ">
                  <i class="ti ti-edit"></i>
                </a>
                <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
              </span>
            </td>
          </tr>
          <tr>
            <td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
            <td class="show-all d-none"><a href="">QCRB3901USD0000006</a></td>
            <td class="show-default">Sep 25, 2024</td>
            <td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Ridgeway Bank</a></td>
            <td class="show-default"></td>
            <td class="show-default text-end">2,000,000.00</td>
            <td class="show-default"></td>
            <td class="show-default text-end">8,000,000.00</td>
            <td class="show-default">Partial Payment Only</td>
            <td class="show-default">Imported</td>
            <td class="show-default"><a href="#" class="{{-- unrecon-entry-link --}} text-yellow fw-500" data-bs-toggle="modal" data-bs-target="#mdl-recon">Unreconciled</a></td>
            <td class="show-all d-none text-end">10,000.00</td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
            <td class="show-all d-none text-end">Pamela Reichelle Dignadice</td>
            <td class="show-all d-none">
              <span class="text-nowrap">
                <a class="me-1 edit-record ">
                  <i class="ti ti-edit"></i>
                </a>
                <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
              </span>
            </td>
          </tr>
          <tr>
            <td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
            <td class="show-all d-none"><a href="">QCRB3901USD0000005</a></td>
            <td class="show-default">Sep 24, 2024</td>
            <td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">7-Eleven</a></td>
            <td class="show-default"></td>
            <td class="show-default text-end">1,045.00</td>
            <td class="show-default"></td>
            <td class="show-default text-end">8,000,000.00</td>
            <td class="show-default"></td>
            <td class="show-default">Imported</td>
            <td class="show-default"><a href="#" class="unrecon-entry-link text-yellow fw-500">Unreconciled</a></td>
            <td class="show-all d-none text-end">10,000.00</td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none">
              <a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
                <i class="ti ti-paperclip"></i> 1
              </a>
            </td>
            <td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
            <td class="show-all d-none">Axllan Benedick Nuevo</td>
            <td class="show-all d-none">
              <span class="text-nowrap">
                <a class="me-1 edit-record ">
                  <i class="ti ti-edit"></i>
                </a>
                <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
              </span>
            </td>
          </tr>
          <tr>
            <td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
            <td class="show-all d-none"><a href="">QCRB3901USD0000004</a></td>
            <td class="show-default">Sep 24, 2024</td>
            <td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Payment: Truxton Property Management</a></td>
            <td class="show-default"></td>
            <td class="show-default text-end"></td>
            <td class="show-default text-end">1,509,000.00</td>
            <td class="show-default text-end">8,000,000.00</td>
            <td class="show-default" class="show-default"></td>
            <td class="show-default">Imported</td>
            <td class="show-default"><a href="#" class="unrecon-entry-link text-yellow fw-500">Unreconciled</a></td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none text-end">10,509.00</td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none">
              <a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
                <i class="ti ti-paperclip"></i> 1
              </a></td>
            <td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
            <td class="show-all d-none">Bethy Mae Badiola</td>
            <td class="show-all d-none">
              <span class="text-nowrap">
                <a class="me-1 edit-record ">
                  <i class="ti ti-edit"></i>
                </a>
                <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
              </span>
            </td>
          </tr>
          <tr>
            <td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
            <td class="show-all d-none"><a href="">QCRB3901USD0000003</a></td>
            <td class="show-default">Sep 24, 2024</td>
            <td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Payment: Hamilton Smith Ltd</a></td>
            <td class="show-default"></td>
            <td class="text-end"></td>
            <td class="text-end">509,000.00</td>
            <td class="show-default text-end">8,000,000.00</td>
            <td class="show-default"></td>
            <td class="show-default">Imported</td>
            <td class="show-default"><a href="#" class="recon-entry-link text-green fw-500">Reconciled</a></td>
            <td class="show-all d-none text-end">10,000.00</td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
            <td class="show-all d-none">Harley Tecson</td>
            <td class="show-all d-none">
              <span class="text-nowrap">
                <a class="me-1 edit-record ">
                  <i class="ti ti-edit"></i>
                </a>
                <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
              </span>
            </td>
          </tr>
          <tr>
            <td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
            <td class="show-all d-none"><a href="">QCRB3901USD0000002</a></td>
            <td class="show-default">Sep 23, 2024</td>
            <td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Withdraw amount</a></td>
            <td class="show-default"></td>
            <td class="text-end">2,000,000.00</td>
            <td class="show-default"></td>
            <td class="show-default text-end">8,000,000.00</td>
            <td class="show-default"></td>
            <td class="show-default">Imported</td>
            <td class="show-default"><a href="#" class="recon-entry-link text-green fw-500">Reconciled</a></td>
            <td class="show-all d-none text-end">10,000.00</td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
            <td class="show-all d-none">Mira Jhontana Reyes</td>
            <td class="show-all d-none">
              <span class="text-nowrap">
                <a class="me-1 edit-record ">
                  <i class="ti ti-edit"></i>
                </a>
                <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
              </span>
            </td>
          </tr>
          <tr>
            <td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
            <td class="show-all d-none"><a href="">QCRB3901USD0000001</a></td>
            <td class="show-default">Sep 23, 2024</td>
            <td class="show-default">Opening Balance:</td>
            <td class="show-default"></td>
            <td class="show-default"></td>
            <td class="show-default"></td>
            <td class="show-default text-end">10,000,000.00</td>
            <td class="show-default"></td>
            <td class="show-default"></td>
            <td class="show-default"></td>
            <td class="show-all d-none text-end">10,000.00</td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none text-end"></td>
            <td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
            <td class="show-all d-none">Pamela-Ruth Esquivel</td>
            <td class="show-all d-none">
              <span class="text-nowrap">
                <a class="me-1 edit-record ">
                  <i class="ti ti-edit"></i>
                </a>
                <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="card-footer d-flex align-items-center py-1 bg-transparent">
      <p class="m-0 text-muted fs-5">Showing <span>1</span> to <span>8</span> of <span>16</span> entries</p>
      <ul class="pagination m-0 ms-auto">
        <li class="page-item disabled">
          <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
            <i class="ti ti-chevron-left icon"></i>
          </a>
        </li>
        <li class="page-item"><a class="page-link" href="#">1</a></li>
        <li class="page-item active"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item"><a class="page-link" href="#">4</a></li>
        <li class="page-item"><a class="page-link" href="#">5</a></li>
        <li class="page-item">
          <a class="page-link" href="#">
            <i class="ti ti-chevron-right icon"></i>
          </a>
        </li>
      </ul>
    </div>
  </div>

  {{-- Empty Table with Record Opening Balance Start --}}
  <!--div class="card mb-3">
    <div class="table-responsive">
      <table class="table table-vcenter card-table text-nowrap">
        <thead>
          <tr>
            <th id="checksort-rem" class="show-default bg-white text-primary w-1">
              <input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record">
            </th>
            <th class="show-all d-none bg-white text-primary">Bank Code</th>
            <th class="show-default bg-white text-primary">Date</th>
            <th class="show-default bg-white text-primary">Description</th>
            <th class="show-default bg-white text-primary">Reference ID</th>
            <th class="show-default text-end bg-white text-primary ">Withdrawal</th>
            <th class="show-default text-end bg-white text-primary ">Deposit</th>
            <th class="show-default text-end bg-white text-primary ">Running Balance</th>
            <th class="show-default bg-white text-primary">Remarks</th>
            <th class="show-default bg-white text-primary">Data Source</th>
            <th class="show-default bg-white text-primary">Recon Status</th>
            <th class="show-all d-none text-end bg-white text-primary ">VAT Input</th>
            <th class="show-all d-none text-end bg-white text-primary ">VAT Output</th>
            <th class="show-all d-none text-end bg-white text-primary ">Conversion Rate</th>
            <th class="show-all d-none bg-white text-primary bg-white text-primary ">Source Doc</th>
            <th class="show-all d-none bg-white text-primary ">Added At</th>
            <th class="show-all d-none bg-white text-primary ">Added By</th>
            <th class="show-all d-none bg-white text-primary " class="text-end">Action</th>
          </tr>
        </thead>
        <tbody id="entitybody">
          <tr>
            <td colspan="10" class="text-center">
              <div class="empty">
                <div class="mb-4">
                  <img src="{{ asset('doi/assets/illustrations/No data-amico.svg') }}" height="128" alt="">
                </div>
                <p class="empty-title text-muted fs-3">No entries found</p>
                <p class="empty-subtitle text-muted">
                  Set-up an Opening Balance first before adding bank transactions.
                </p>
                <div class="empty-action">
                  <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mdl-openbal">
                    Record Opening Balance
                  </a>
                </div>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div-->
  {{-- Empty Table with Record Opening Balance End --}}
</div>