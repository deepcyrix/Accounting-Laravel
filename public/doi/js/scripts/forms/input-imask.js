    var phoneMask = IMask(
    document.getElementById('phone-mask'), {
        mask: '+{63}(000)000-00-00'
    });

    var numberMask = IMask(
    document.getElementById('number-mask'),
    {
        mask: Number,
        min: -10000,
        max: 10000,
        thousandsSeparator: ','
    });

    var dateMask = IMask(
    document.getElementById('date-mask'),
    {
        mask: Date,
        min: new Date(1990, 0, 1),
        max: new Date(2022, 0, 1),
        lazy: false
    });

    var regExpMask = IMask(
    document.getElementById('regexp-mask'),
    {
        mask: /^[1-4]\d{0,3}$/
    });

    var dateCharMask = IMask(
    document.getElementById('dateCharMask'),
    {
        mask: Date,
        lazy: false,
        autofix: true,
        blocks: {
          d: {mask: IMask.MaskedRange, placeholderChar: 'm', from: 1, to: 12, maxLength: 2},
          m: {mask: IMask.MaskedRange, placeholderChar: 'd', from: 1, to: 31, maxLength: 2},
          Y: {mask: IMask.MaskedRange, placeholderChar: 'y', from: 1900, to: new Date().getFullYear(), maxLength: 4},
        },
      });
    
    var hourMask = IMask(
    document.getElementById('hourMask'),
    {
        overwrite: true,
        autofix: true,
        mask: 'HH:MM',
        lazy: false,
        blocks: {
          HH: {
            mask: IMask.MaskedRange,
            placeholderChar: '_',
            from: 0,
            to: 23,
            maxLength: 2,
          },
          MM: {
            mask: IMask.MaskedRange,
            placeholderChar: '_',
            from: 0,
            to: 59,
            maxLength: 2,
          },
        },
      });

    var hourMaskAMPM = IMask(
    document.getElementById('hourMaskAMPM'),
    {
        overwrite: true,
        autofix: true,
        mask: 'HH:MM XX',
        lazy: false,
        blocks: {
          HH: {
            mask: IMask.MaskedRange,
            placeholderChar: '_',
            from: 1,
            to: 12,
            maxLength: 2,
          },
          MM: {
            mask: IMask.MaskedRange,
            placeholderChar: '_',
            from: 0,
            to: 59,
            maxLength: 2,
          },
          XX: {
            mask: IMask.MaskedEnum,
            placeholderChar: '_',
            enum: ['AM', 'PM', 'am', 'pm', 'Am', 'Pm'],
          },
        },
      });

      if (document.querySelector('#phoneInternationalMask') !== null) {
        IMask(document.querySelector('#phoneInternationalMask'), {
          mask: '+{46}(000) 000-00-00',
          lazy: false,
        });
      }

      if (document.querySelector('#phoneDomesticMask') !== null) {
        IMask(document.querySelector('#phoneDomesticMask'), {
          mask: '(000) 000-00-00',
          lazy: false,
        });
      }

    // Small number mask
    if (document.querySelector('#maskNumberSmall') !== null) {
      IMask(document.querySelector('#maskNumberSmall'), {
        mask: Number,
        min: 0,
        max: 9,
      });
    }
    
    // Number and currency masks
    if (document.querySelector('#maskCurrency') !== null) {
      IMask(document.querySelector('#maskCurrency'), {
        mask: '$ num',
        blocks: {
          num: {
            mask: Number,
            thousandsSeparator: '.',
          },
        },
      });
    }

    // 16 digits credit card mask
    if (document.querySelector('#maskCreditCard') !== null) {
      IMask(document.querySelector('#maskCreditCard'), {
        mask: '0000-0000-0000-0000',
        lazy: false,
      });
    }
    // 16 digits credit card without underline mask
    IMask(document.getElementById('maskCreditCardwu'),{
    mask: '0000-0000-0000[-0000]'
    });

    //fill in the blanks
    if (document.querySelector('#maskComplex') !== null) {
      IMask(document.querySelector('#maskComplex'), {
        mask: 'Ple\\ase fill ye\\ar 19YY, month MM \\and v\\alue VL',
        lazy: false,
        blocks: {
          YY: {
            mask: '00',
          },
          MM: {
            mask: IMask.MaskedRange,
            from: 1,
            to: 12,
          },
          VL: {
            mask: IMask.MaskedEnum,
            enum: ['TV', 'HD', 'VR'],
          },
        },
      });
    }

    //mask function
    if (document.querySelector('#maskFunction') !== null) {
      IMask(document.querySelector('#maskFunction'), {
        mask: function (value) {
          return (
            /^\d*$/.test(value) &&
            value.split('').every(function (ch, i) {
              var prevCh = value[i - 1];
              return !prevCh || prevCh < ch;
            })
          );
        },
      });
    }
     
  // Filled input mask
  if (document.querySelector('#maskFilled') !== null) {
      IMask(document.querySelector('#maskFilled'), {
        mask: Date,
        min: new Date(1900, 0, 1),
        max: new Date(2020, 0, 1),
        lazy: false,
      });
    }