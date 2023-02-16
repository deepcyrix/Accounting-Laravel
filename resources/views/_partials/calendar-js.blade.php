<script type="text/javascript">
  $(function() {
    @if(emptyFlag(request()->daterange))
      momentStart = moment().startOf('month');
      momentEnd = moment().endOf('month');
    @else
      momentStart = moment('{{ session()->get('startdate') }}').format('MM/DD/YYYY hh:mm:ss');
      momentEnd = moment('{{ session()->get('enddate') }}').format('MM/DD/YYYY hh:mm:ss');
    @endif
    $('.daterange').daterangepicker({
      ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month': [moment().startOf('month'), moment().endOf('month')],
        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
      },
      alwaysShowCalendars: true,
      startDate: moment(momentStart, "MM/DD/YYYY hh:mm:ss"),
      endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss")
    },
    function(start, end, label) {
      console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
    });
  });
</script>