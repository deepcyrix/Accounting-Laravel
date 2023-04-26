<div class="card p-0">
  <div class="card-body">
    <div id="input-tax-chart"></div>
  </div>
</div>

@push('scripts')
<script>
  var inputTaxChart = new ApexCharts(document.querySelector("#input-tax-chart"), {
      chart: {
          type: 'bar',
          stacked: false,
          height: 180
      },
      series: [{
          name: 'Capital Goods Not Exceeding 1M',
          data: [{{ $totals->cgne_total }}]
      }, {
          name: 'CGE',
          data: [{{ $totals->cge_total }}]
      }, {
          name: 'DPG',
          data: [{{ $totals->dpg_total }}]
      }, {
          name: 'IG',
          data: [{{ $totals->ig_total }}]
      }, {
          name: 'DPS',
          data: [{{ $totals->dps_total }}]
      }, {
          name: 'SRN',
          data: [{{ $totals->srn_total }}]
      }, {
          name: 'OTH',
          data: [{{ $totals->oth_total }}]
      }],
      xaxis: {
          categories: ['Total']
      },
      yaxis: {
          title: {
              text: 'Amount'
          }
      },
      title: {
          text: 'Input Tax Summary',
          align: 'left',
          style: {
              fontSize: '16px',
              fontWeight: 'bold',
              fontFamily: undefined,
              color: '#263238'
          },
      },
      colors: ['#1d60b0', '#6DAEDB', '#8FB8DE', '#A2C3DB', '#C6DEE7', '#CCE6FF', '#6C757D'],
      tooltip: {
          y: {
              formatter: function(value, { series, seriesIndex, dataPointIndex, w }) {
                  return value.toLocaleString('en-US', { style: 'currency', currency: 'PHP' });
              }
          }
      }
  });
  
  inputTaxChart.render();
</script>
@endpush