<script type="text/javascript">
  function kebabToWords(kebabString) {
    // Split the kebab-case string by hyphens
    const words = kebabString.split('-');

    // Capitalize the first letter of each word
    for (let i = 0; i < words.length; i++) {
      words[i] = words[i][0].toUpperCase() + words[i].slice(1);
    }

    // Join the words back together with spaces
    return words.join(' ');
  }

  function pluralToSingular(pluralWord) {
    const rules = [
      [/(s)es$/, '$1'], // -es to -e (e.g., boxes to box)
      [/([^aeiou])ies$/, '$1y'], // -ies to -y (e.g., puppies to puppy)
      [/s$/, ''] // Remove trailing -s (e.g., cats to cat)
    ];

    for (const [pattern, replacement] of rules) {
      if (pluralWord.match(pattern)) {
        return pluralWord.replace(pattern, replacement);
      }
    }

    // If no rules matched, return the word as is
    return pluralWord;
  }
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/jshelpers/strings.blade.php ENDPATH**/ ?>