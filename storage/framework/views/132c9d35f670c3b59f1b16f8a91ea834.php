<script type="text/javascript">
function decimaly(value) {
  return value.toFixed(2);
}

function getLocaleFromCurrency(currency) {
  const currencyLocaleMap = {
    'USD': 'en-US',   // United States Dollar
    'EUR': 'en-EU',   // Euro
    'JPY': 'ja-JP',   // Japanese Yen
    'GBP': 'en-GB',   // British Pound Sterling
    'AUD': 'en-AU',   // Australian Dollar
    'CAD': 'en-CA',   // Canadian Dollar
    'CHF': 'de-CH',   // Swiss Franc
    'CNY': 'zh-CN',   // Chinese Yuan
    'SEK': 'sv-SE',   // Swedish Krona
    'NZD': 'en-NZ',   // New Zealand Dollar
    'KRW': 'ko-KR',   // South Korean Won
    'SGD': 'en-SG',   // Singapore Dollar
    'HKD': 'zh-HK',   // Hong Kong Dollar
    'NOK': 'nb-NO',   // Norwegian Krone
    'MXN': 'es-MX',   // Mexican Peso
    'INR': 'en-IN',   // Indian Rupee
    'BRL': 'pt-BR',   // Brazilian Real
    'RUB': 'ru-RU',   // Russian Ruble
    'ZAR': 'en-ZA',   // South African Rand
    'TRY': 'tr-TR',   // Turkish Lira
    'IDR': 'id-ID',   // Indonesian Rupiah
  };
  return currencyLocaleMap[currency] || 'en-US';
}

function formatCurrency(value, iso_code = 'PHP') {
    var curr ='<?php echo e(getCurrencyCode()); ?>';
    if(curr != '' && iso_code != curr) {
      iso_code = curr;
    }
    var formatter = new Intl.NumberFormat(getLocaleFromCurrency(iso_code), {
      style: 'currency',
      currency: iso_code,
    });
    return formatter.format(value);
}
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/jshelpers/currency-format-js.blade.php ENDPATH**/ ?>