{{-- maxima/resources/views/_partials/jshelpers/currency-format-js.blade.php --}}
<script type="text/javascript">
  function decimaly(value) {
    return parseFloat(value).toFixed(2);
  }

  function formatNumberWithCommas(value) {
    if (!value && value !== 0) return '0.00';
    let numValue = parseFloat(value);
    if (isNaN(numValue)) return '0.00';

    // Format with commas and 2 decimal places
    return numValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
  }

  function getLocaleFromCurrency(currency) {
    const currencyLocaleMap = {
      'USD': 'en-US',
      'EUR': 'en-EU',
      'JPY': 'ja-JP',
      'GBP': 'en-GB',
      'AUD': 'en-AU',
      'CAD': 'en-CA',
      'CHF': 'de-CH',
      'CNY': 'zh-CN',
      'SEK': 'sv-SE',
      'NZD': 'en-NZ',
      'KRW': 'ko-KR',
      'SGD': 'en-SG',
      'HKD': 'zh-HK',
      'NOK': 'nb-NO',
      'MXN': 'es-MX',
      'INR': 'en-IN',
      'BRL': 'pt-BR',
      'RUB': 'ru-RU',
      'ZAR': 'en-ZA',
      'TRY': 'tr-TR',
      'IDR': 'id-ID',
    };
    return currencyLocaleMap[currency] || 'en-US';
  }

  function formatCurrency(value, iso_code = 'PHP') {
    var curr = '{{ getCurrencyCode() }}';
    if(curr != '' && iso_code != curr) {
      iso_code = curr;
    }

    let numValue = parseFloat(value);
    if (isNaN(numValue)) numValue = 0;

    var formatter = new Intl.NumberFormat(getLocaleFromCurrency(iso_code), {
      style: 'currency',
      currency: iso_code,
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
    return formatter.format(numValue);
  }

  // Real-time formatting helper for input fields
  window.applyRealTimeFormatting = function(inputElement) {
    if (!inputElement) return;

    let raw = inputElement.value.replace(/,/g, '');
    if (raw) {
      let parts = raw.split('.');
      parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
      inputElement.value = parts.join('.');
    }
  };

  // Parse formatted value back to number
  window.parseFormattedNumber = function(value) {
    if (!value) return 0;
    return parseFloat(value.toString().replace(/,/g, '')) || 0;
  };
</script>

<script>
  // Alpine.js money mask directive
  document.addEventListener('alpine:init', () => {
    Alpine.directive('money', (el, { expression }, { evaluate }) => {
      el.addEventListener('input', (e) => {
        let value = e.target.value;

        // Remove non-numeric characters except decimal point
        value = value.replace(/[^\d.]/g, '');

        // Ensure only one decimal point
        const parts = value.split('.');
        if (parts.length > 2) {
          value = parts[0] + '.' + parts.slice(1).join('');
        }

        // Limit to 2 decimal places
        if (parts.length === 2 && parts[1].length > 2) {
          value = parts[0] + '.' + parts[1].substring(0, 2);
        }

        e.target.value = value;
      });
    });

    // Enhanced currency directive with real-time comma formatting
    Alpine.directive('currency', (el, { expression }, { evaluate }) => {
      const index = expression;
      const wireId = el.closest('[wire:id]')?.getAttribute('wire:id');

      if (!wireId) return;

      el.addEventListener('input', (e) => {
        // Add commas in real-time
        let raw = e.target.value.replace(/,/g, '');
        raw = raw.replace(/[^\d.]/g, '');

        // Format with commas as user types
        if (raw) {
          let parts = raw.split('.');
          parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
          e.target.value = parts.join('.');
        }

        // Call Livewire method with raw value
        if (window.Livewire) {
          Livewire.find(wireId).updateUnitCostFromInput(index, raw);
        }
      });

      el.addEventListener('blur', (e) => {
        // Ensure proper formatting on blur
        let raw = e.target.value.replace(/,/g, '');
        if (raw) {
          let numValue = parseFloat(raw) || 0;
          e.target.value = formatNumberWithCommas(numValue);
        }
      });

      // Initial formatting
      setTimeout(() => {
        if (el.value) {
          let raw = el.value.replace(/,/g, '');
          let numValue = parseFloat(raw) || 0;
          el.value = formatNumberWithCommas(numValue);
        }
      }, 100);
    });
  });

  // Global helper functions
  window.formatSimpleCurrency = function(value) {
    if (!value && value !== 0) return '0.00';
    return parseFloat(value).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
  };

  window.parseCurrency = function(value) {
    if (!value) return 0;
    return parseFloat(value.toString().replace(/[^\d.-]/g, '')) || 0;
  };
</script>