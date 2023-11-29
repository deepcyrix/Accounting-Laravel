$('.regexInput').on('input', onlyDigits)
function onlyDigits(e) {  
    e = e || window.event;
    // Replace regex '/[^0-9]/g'
    var value = $(e.target).val().replace(/[^\d]/g, '');
    $(e.target).val(value);
}