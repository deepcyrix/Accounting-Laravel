<script type="text/javascript">
function decimaly(value) {
  return value.toFixed(2);
}
function formatCurrency(value) {
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    return formatter.format(value);
}
</script>
