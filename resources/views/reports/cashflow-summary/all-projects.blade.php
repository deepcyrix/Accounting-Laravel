<form>
  <div class="d-flex my-3">
    <div class="col-auto">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="singular-date" class="form-control" value="03/18/2024"/>
      </div>
    </div>
  </div>
</form>
<h3 class="fw-normal mt-3 mb-3">Cash Flow Summary (All Projects - As of Date)</h3>
<div class="card mt-3 mb-4">
  <div class="table-responsive">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap table-bordered">
      <thead style="background-color: white">
        <tr class="text-end">
          {{-- !!!NOTE!!!: Please make every columns sortable :))) Thankies so much! --}}
          <th class="dtheader text-start">Projects</th>
          <th class="dtheader">Actual Invoice Collections</th>
          <th class="dtheader">Actual Other Inflows</th>
          <th class="dtheader">Actual Cash Inflows </th>
          <th class="dtheader">Actual Disbursements </th>
          <th id="grand-total" class="dtheader">Net Cash Flow <br><span class="text-green">Positive</span>/<span class="text-pink">(Negative)</span> </th>
      </thead>
      <tbody class="text-end">
        <tr>
          <th class="text-primary text-start fw-normal">ABC Beach Resort and Waterpark</th>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>8,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>13,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">6,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.60%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Cavite-Makati Skyway</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(1,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">4,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.40%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Cedar Ridge Estates</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(3,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">2,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.20%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Equipment Deployment Program</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(5,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-yellow">0</div>
            <div class="text-primary fs-6 fw-bold">0.00%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Harmony Hills</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(4,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">1,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.10%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Pinecrest Meadows</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(4,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">1,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.10%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Resource Management and Distribution</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-pink">(2,000,000)</div>
            <div class="text-primary fs-6 fw-bold">-2.00%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Skyline Heights</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(3,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">2,000,000</div>
            <div class="text-primary fs-6 fw-bold fw-bold">0.20%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Sunrise Meadows</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(4,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">1,000,000</div>
            <div class="text-primary fs-6 fw-bold fw-bold">0.10%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Steel Supply Replenishments</th>
          <td>8,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>10,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>18,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(20,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-pink">(2,000,000)</div>
            <div class="text-primary fs-6 fw-bold">-2.00%</div>
          </td>
        </tr>
      </tbody>
      <tfoot class="ar-totals-footer text-end">
        <tr>
          <th class="subheader fs-5">
           TOTAL <span class="text-green">Positive </span>/<span class="text-pink"> (Negative)</span>
          </th>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-green">40,000,000</div>
            <div class="text-primary fs-6">
              100.00%
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-green">34,000,000</div>
            <div class="text-primary fs-6">
              100.00%
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-green">74,000,000</div>
            <div class="text-primary fs-6">
              100.00%
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-green">62,000,000</div>
            <div class="text-primary fs-6">
              100.00%
            </div>
          </td>
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-green">10,000,000</div>
            <div class="text-primary fs-6">
              100.00%
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
