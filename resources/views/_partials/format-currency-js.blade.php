<script type="text/javascript">
function decimaly(value) {
  return value.toFixed(2);
}
function formatCurrency(value, iso_code = 'PHP') {
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: iso_code,
    });
    return formatter.format(value);
}
</script>
