<script type="text/javascript">
  $(function() {
    <?php if(emptyFlag(request()->daterange)): ?>
      momentStart = moment().startOf('month');
      momentEnd = moment().endOf('month');
    <?php else: ?>
      momentStart = moment('<?php echo e(session()->get('startdate')); ?>').format('MM/DD/YYYY hh:mm:ss');
      momentEnd = moment('<?php echo e(session()->get('enddate')); ?>').format('MM/DD/YYYY hh:mm:ss');
    <?php endif; ?>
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
      // add functions here to retrieve start and end dates
    });
  });
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/calendar-js.blade.php ENDPATH**/ ?>